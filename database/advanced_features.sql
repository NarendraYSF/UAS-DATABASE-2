-- ================================================================
-- ADVANCED DATABASE FEATURES
-- Library Management System - Enhanced Version
-- ================================================================

USE library_db;

-- ================================================================
-- TABLE: AUDIT LOG (Track semua perubahan)
-- ================================================================
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(50) NOT NULL,
    record_id INT NOT NULL,
    action ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    old_values JSON,
    new_values JSON,
    user_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_table_record (table_name, record_id),
    INDEX idx_user (user_id),
    INDEX idx_created (created_at),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE: BOOK RESERVATIONS (Sistem reservasi buku)
-- ================================================================
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'expired') DEFAULT 'pending',
    notification_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    INDEX idx_member (member_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_expiry (expiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE: FINE PAYMENTS (Tracking pembayaran denda)
-- ================================================================
CREATE TABLE IF NOT EXISTS fine_payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    member_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'transfer', 'card', 'other') DEFAULT 'cash',
    receipt_number VARCHAR(50) UNIQUE,
    notes TEXT,
    processed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(loan_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_loan (loan_id),
    INDEX idx_member (member_id),
    INDEX idx_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE: NOTIFICATIONS (Sistem notifikasi)
-- ================================================================
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    member_id INT,
    type ENUM('overdue', 'reservation', 'reminder', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_member (member_id),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TRIGGERS: Auto-update book availability
-- ================================================================

DELIMITER //

-- Trigger: Update available_quantity when loan is created
CREATE TRIGGER trg_loan_insert
AFTER INSERT ON loans
FOR EACH ROW
BEGIN
    IF NEW.status = 'borrowed' THEN
        UPDATE books 
        SET available_quantity = available_quantity - 1 
        WHERE book_id = NEW.book_id;
    END IF;
END //

-- Trigger: Update available_quantity when loan is returned
CREATE TRIGGER trg_loan_update
AFTER UPDATE ON loans
FOR EACH ROW
BEGIN
    -- If status changed from borrowed to returned
    IF OLD.status = 'borrowed' AND NEW.status = 'returned' THEN
        UPDATE books 
        SET available_quantity = available_quantity + 1 
        WHERE book_id = NEW.book_id;
    END IF;
    
    -- Auto-update overdue status
    IF NEW.status = 'borrowed' AND NEW.due_date < CURDATE() THEN
        UPDATE loans 
        SET status = 'overdue' 
        WHERE loan_id = NEW.loan_id;
    END IF;
END //

-- Trigger: Audit log for books table
CREATE TRIGGER trg_books_audit_update
AFTER UPDATE ON books
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, user_id)
    VALUES (
        'books',
        NEW.book_id,
        'UPDATE',
        JSON_OBJECT(
            'title', OLD.title,
            'author', OLD.author,
            'quantity', OLD.quantity,
            'available_quantity', OLD.available_quantity
        ),
        JSON_OBJECT(
            'title', NEW.title,
            'author', NEW.author,
            'quantity', NEW.quantity,
            'available_quantity', NEW.available_quantity
        ),
        @current_user_id
    );
END //

-- Trigger: Audit log for members table
CREATE TRIGGER trg_members_audit_update
AFTER UPDATE ON members
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, user_id)
    VALUES (
        'members',
        NEW.member_id,
        'UPDATE',
        JSON_OBJECT(
            'full_name', OLD.full_name,
            'email', OLD.email,
            'status', OLD.status
        ),
        JSON_OBJECT(
            'full_name', NEW.full_name,
            'email', NEW.email,
            'status', NEW.status
        ),
        @current_user_id
    );
END //

DELIMITER ;

-- ================================================================
-- STORED PROCEDURES: Advanced Business Logic
-- ================================================================

DELIMITER //

-- Procedure: Get member statistics with detailed info
CREATE PROCEDURE sp_get_member_statistics(IN p_member_id INT)
BEGIN
    SELECT 
        m.member_id,
        m.member_code,
        m.full_name,
        m.email,
        m.status,
        COUNT(DISTINCT l.loan_id) as total_loans,
        COUNT(DISTINCT CASE WHEN l.status = 'borrowed' THEN l.loan_id END) as active_loans,
        COUNT(DISTINCT CASE WHEN l.status = 'overdue' THEN l.loan_id END) as overdue_loans,
        COUNT(DISTINCT CASE WHEN l.status = 'returned' THEN l.loan_id END) as returned_loans,
        COALESCE(SUM(l.fine_amount), 0) as total_fines,
        COALESCE(SUM(CASE WHEN fp.payment_id IS NULL THEN l.fine_amount ELSE 0 END), 0) as unpaid_fines,
        COALESCE(SUM(fp.amount), 0) as paid_fines,
        AVG(DATEDIFF(IFNULL(l.return_date, CURDATE()), l.loan_date)) as avg_loan_duration,
        MAX(l.loan_date) as last_loan_date
    FROM members m
    LEFT JOIN loans l ON m.member_id = l.member_id
    LEFT JOIN fine_payments fp ON l.loan_id = fp.loan_id
    WHERE m.member_id = p_member_id
    GROUP BY m.member_id;
END //

-- Procedure: Get book popularity analysis
CREATE PROCEDURE sp_get_book_popularity(IN p_days INT)
BEGIN
    SELECT 
        b.book_id,
        b.isbn,
        b.title,
        b.author,
        c.category_name,
        COUNT(DISTINCT l.loan_id) as total_loans,
        COUNT(DISTINCT l.member_id) as unique_borrowers,
        AVG(DATEDIFF(IFNULL(l.return_date, CURDATE()), l.loan_date)) as avg_loan_duration,
        SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
        b.quantity,
        b.available_quantity,
        ROUND((b.quantity - b.available_quantity) / b.quantity * 100, 2) as utilization_rate
    FROM books b
    INNER JOIN categories c ON b.category_id = c.category_id
    LEFT JOIN loans l ON b.book_id = l.book_id 
        AND l.loan_date >= DATE_SUB(CURDATE(), INTERVAL p_days DAY)
    GROUP BY b.book_id
    HAVING total_loans > 0
    ORDER BY total_loans DESC, utilization_rate DESC;
END //

-- Procedure: Auto-create overdue notifications
CREATE PROCEDURE sp_create_overdue_notifications()
BEGIN
    INSERT INTO notifications (member_id, type, title, message, link)
    SELECT DISTINCT
        l.member_id,
        'overdue',
        CONCAT('Buku Terlambat: ', b.title),
        CONCAT('Buku "', b.title, '" sudah terlambat ', DATEDIFF(CURDATE(), l.due_date), ' hari. Silakan kembalikan segera.'),
        CONCAT('/pages/loan_view.php?id=', l.loan_id)
    FROM loans l
    INNER JOIN books b ON l.book_id = b.book_id
    WHERE l.status = 'overdue'
    AND l.loan_id NOT IN (
        SELECT DISTINCT loan_id 
        FROM notifications 
        WHERE type = 'overdue' 
        AND DATE(created_at) = CURDATE()
    );
END //

-- Procedure: Process fine payment
CREATE PROCEDURE sp_process_fine_payment(
    IN p_loan_id INT,
    IN p_amount DECIMAL(10,2),
    IN p_payment_method VARCHAR(20),
    IN p_processed_by INT,
    OUT p_result VARCHAR(255)
)
BEGIN
    DECLARE v_loan_fine DECIMAL(10,2);
    DECLARE v_member_id INT;
    DECLARE v_receipt_number VARCHAR(50);
    
    -- Get loan info
    SELECT fine_amount, member_id INTO v_loan_fine, v_member_id
    FROM loans
    WHERE loan_id = p_loan_id;
    
    IF v_loan_fine IS NULL THEN
        SET p_result = 'ERROR: Loan not found';
    ELSEIF p_amount > v_loan_fine THEN
        SET p_result = 'ERROR: Payment amount exceeds fine amount';
    ELSE
        -- Generate receipt number
        SET v_receipt_number = CONCAT('REC-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(FLOOR(RAND() * 10000), 4, '0'));
        
        -- Insert payment record
        INSERT INTO fine_payments (loan_id, member_id, amount, payment_date, payment_method, receipt_number, processed_by)
        VALUES (p_loan_id, v_member_id, p_amount, CURDATE(), p_payment_method, v_receipt_number, p_processed_by);
        
        -- Update loan fine amount
        UPDATE loans 
        SET fine_amount = fine_amount - p_amount 
        WHERE loan_id = p_loan_id;
        
        SET p_result = CONCAT('SUCCESS: Payment processed. Receipt: ', v_receipt_number);
    END IF;
END //

DELIMITER ;

-- ================================================================
-- EVENTS: Scheduled Tasks
-- ================================================================

-- Enable event scheduler
SET GLOBAL event_scheduler = ON;

-- Event: Auto-update overdue status daily
CREATE EVENT IF NOT EXISTS evt_update_overdue_status
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 1 DAY
DO
BEGIN
    UPDATE loans 
    SET status = 'overdue'
    WHERE status = 'borrowed' 
    AND due_date < CURDATE();
    
    CALL sp_create_overdue_notifications();
END;

-- Event: Auto-expire reservations
CREATE EVENT IF NOT EXISTS evt_expire_reservations
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 1 DAY
DO
BEGIN
    UPDATE reservations 
    SET status = 'expired'
    WHERE status IN ('pending', 'confirmed')
    AND expiry_date < CURDATE();
END;

-- ================================================================
-- VIEWS: Advanced Reporting Views
-- ================================================================

-- View: Member detailed statistics
CREATE OR REPLACE VIEW v_member_statistics AS
SELECT 
    m.member_id,
    m.member_code,
    m.full_name,
    m.email,
    m.status,
    COUNT(DISTINCT l.loan_id) as total_loans,
    COUNT(DISTINCT CASE WHEN l.status = 'borrowed' THEN l.loan_id END) as active_loans,
    COUNT(DISTINCT CASE WHEN l.status = 'overdue' THEN l.loan_id END) as overdue_loans,
    COALESCE(SUM(l.fine_amount), 0) as total_fines,
    COALESCE(SUM(fp.amount), 0) as paid_fines,
    COALESCE(SUM(l.fine_amount) - COALESCE(SUM(fp.amount), 0), 0) as unpaid_fines
FROM members m
LEFT JOIN loans l ON m.member_id = l.member_id
LEFT JOIN fine_payments fp ON l.loan_id = fp.loan_id
GROUP BY m.member_id;

-- View: Book analytics
CREATE OR REPLACE VIEW v_book_analytics AS
SELECT 
    b.book_id,
    b.isbn,
    b.title,
    b.author,
    c.category_name,
    b.quantity,
    b.available_quantity,
    COUNT(DISTINCT l.loan_id) as total_loans,
    COUNT(DISTINCT l.member_id) as unique_borrowers,
    AVG(DATEDIFF(IFNULL(l.return_date, CURDATE()), l.loan_date)) as avg_loan_duration,
    SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    ROUND((b.quantity - b.available_quantity) / b.quantity * 100, 2) as utilization_rate
FROM books b
INNER JOIN categories c ON b.category_id = c.category_id
LEFT JOIN loans l ON b.book_id = l.book_id
GROUP BY b.book_id;

-- View: Financial summary
CREATE OR REPLACE VIEW v_financial_summary AS
SELECT 
    DATE_FORMAT(fp.payment_date, '%Y-%m') as month,
    COUNT(DISTINCT fp.payment_id) as total_payments,
    SUM(fp.amount) as total_revenue,
    AVG(fp.amount) as avg_payment,
    COUNT(DISTINCT fp.member_id) as paying_members,
    COUNT(DISTINCT CASE WHEN fp.payment_method = 'cash' THEN fp.payment_id END) as cash_payments,
    COUNT(DISTINCT CASE WHEN fp.payment_method = 'transfer' THEN fp.payment_id END) as transfer_payments
FROM fine_payments fp
GROUP BY DATE_FORMAT(fp.payment_date, '%Y-%m')
ORDER BY month DESC;

-- ================================================================
-- INDEXES: Performance Optimization
-- ================================================================

-- Additional indexes for better query performance
CREATE INDEX idx_loans_due_date_status ON loans(due_date, status);
CREATE INDEX idx_books_category_available ON books(category_id, available_quantity);
CREATE INDEX idx_members_status_expiry ON members(status, expiry_date);
CREATE INDEX idx_audit_table_created ON audit_logs(table_name, created_at);

-- ================================================================
-- SAMPLE DATA FOR NEW TABLES
-- ================================================================

-- Sample reservations
INSERT INTO reservations (member_id, book_id, reservation_date, expiry_date, status) VALUES
(1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'pending'),
(2, 3, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'confirmed'),
(3, 5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'expired');

-- Sample fine payments
INSERT INTO fine_payments (loan_id, member_id, amount, payment_date, payment_method, receipt_number, processed_by) VALUES
(3, 3, 10000.00, '2024-10-26', 'cash', 'REC-20241026-0001', 2),
(12, 12, 50000.00, CURDATE(), 'transfer', CONCAT('REC-', DATE_FORMAT(NOW(), '%Y%m%d'), '-0002'), 2);

-- Sample notifications
INSERT INTO notifications (member_id, type, title, message, link) VALUES
(12, 'overdue', 'Buku Terlambat', 'Buku yang Anda pinjam sudah terlambat. Silakan kembalikan segera.', '/pages/loans.php'),
(13, 'overdue', 'Buku Terlambat', 'Buku yang Anda pinjam sudah terlambat. Silakan kembalikan segera.', '/pages/loans.php');

-- ================================================================
-- END OF ADVANCED FEATURES
-- ================================================================

