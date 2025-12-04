-- ================================================================
-- DATABASE: LIBRARY MANAGEMENT SYSTEM
-- ================================================================
-- Drop database if exists
DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- ================================================================
-- TABLE 1: USERS (Admin/Staff)
-- ================================================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE 2: CATEGORIES (Kategori Buku)
-- ================================================================
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category_name (category_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE 3: BOOKS (Buku)
-- ================================================================
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    publication_year INT,
    category_id INT NOT NULL,
    quantity INT DEFAULT 1,
    available_quantity INT DEFAULT 1,
    location VARCHAR(50),
    description TEXT,
    cover_image VARCHAR(255) DEFAULT 'default-book.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_isbn (isbn),
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE 4: MEMBERS (Anggota Perpustakaan)
-- ================================================================
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other') DEFAULT 'Other',
    join_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_member_code (member_code),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABLE 5: LOANS (Peminjaman Buku)
-- ================================================================
CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_member (member_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_loan_date (loan_date),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- INSERT SAMPLE DATA
-- ================================================================

-- Users (password: admin123 dan staff123 - hashed dengan password_hash)
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@library.com', 'admin'),
('staff1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'john@library.com', 'staff'),
('staff2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'jane@library.com', 'staff'),
('staff3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Michael Brown', 'michael@library.com', 'staff');

-- Categories
INSERT INTO categories (category_name, description) VALUES
('Fiction', 'Novels, short stories, and other fictional works'),
('Non-Fiction', 'Biographies, essays, and factual books'),
('Science & Technology', 'Books about science, technology, and innovation'),
('History', 'Historical books and documentaries'),
('Business & Economics', 'Books about business, finance, and economics'),
('Self-Help', 'Personal development and motivational books'),
('Children & Youth', 'Books for children and young adults'),
('Arts & Culture', 'Books about art, music, and cultural studies'),
('Religion & Philosophy', 'Religious texts and philosophical works'),
('Education', 'Educational textbooks and academic materials');

-- Books
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-545-01022-1', 'Harry Potter and the Philosopher Stone', 'J.K. Rowling', 'Bloomsbury', 2001, 1, 5, 3, 'A-101', 'First book in the Harry Potter series'),
('978-0-06-112008-4', 'To Kill a Mockingbird', 'Harper Lee', 'J.B. Lippincott & Co.', 1960, 1, 4, 4, 'A-102', 'Classic American novel'),
('978-0-7432-7356-5', '1984', 'George Orwell', 'Secker & Warburg', 1949, 1, 6, 4, 'A-103', 'Dystopian social science fiction'),
('978-0-316-76948-0', 'The Catcher in the Rye', 'J.D. Salinger', 'Little, Brown and Company', 1951, 1, 3, 3, 'A-104', 'Coming-of-age novel'),
('978-0-7432-4722-5', 'Steve Jobs', 'Walter Isaacson', 'Simon & Schuster', 2011, 2, 5, 5, 'B-201', 'Biography of Steve Jobs'),
('978-0-06-231500-7', 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2015, 4, 8, 6, 'D-401', 'History of human species'),
('978-0-385-49081-8', 'A Brief History of Time', 'Stephen Hawking', 'Bantam Dell', 1988, 3, 4, 2, 'C-301', 'Cosmology and physics'),
('978-1-59184-280-3', 'The Lean Startup', 'Eric Ries', 'Crown Business', 2011, 5, 6, 6, 'E-501', 'Entrepreneurship and innovation'),
('978-1-5011-2425-8', 'Atomic Habits', 'James Clear', 'Avery', 2018, 6, 10, 7, 'F-601', 'Self-improvement and habits'),
('978-0-06-112241-5', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, 6, 5, 5, 'F-602', 'Psychology and decision making'),
('978-0-679-76489-8', 'The Power of Now', 'Eckhart Tolle', 'New World Library', 1997, 9, 4, 4, 'I-901', 'Spiritual enlightenment'),
('978-0-439-13959-5', 'The Hunger Games', 'Suzanne Collins', 'Scholastic Press', 2008, 7, 7, 5, 'G-701', 'Young adult dystopian novel'),
('978-0-06-085052-4', 'Freakonomics', 'Steven Levitt & Stephen Dubner', 'William Morrow', 2005, 5, 5, 5, 'E-502', 'Economics and behavioral science'),
('978-0-14-027526-3', 'A Short History of Nearly Everything', 'Bill Bryson', 'Broadway Books', 2003, 3, 4, 4, 'C-302', 'Popular science'),
('978-0-452-28423-4', 'The Art of War', 'Sun Tzu', 'Various', -500, 9, 6, 6, 'I-902', 'Ancient Chinese military treatise'),
('978-0-590-35340-3', 'Harry Potter and the Chamber of Secrets', 'J.K. Rowling', 'Bloomsbury', 2002, 1, 5, 5, 'A-105', 'Second book in the Harry Potter series'),
('978-0-316-01792-2', 'The Da Vinci Code', 'Dan Brown', 'Doubleday', 2003, 1, 4, 2, 'A-106', 'Mystery thriller novel'),
('978-0-06-256654-8', 'Educated', 'Tara Westover', 'Random House', 2018, 2, 5, 5, 'B-202', 'Memoir about education'),
('978-1-4767-5876-4', 'The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'HarperOne', 2016, 6, 8, 8, 'F-603', 'Self-help and philosophy'),
('978-0-06-440055-8', 'Where the Sidewalk Ends', 'Shel Silverstein', 'Harper and Row', 1974, 7, 6, 6, 'G-702', 'Children poetry collection');

-- Members
INSERT INTO members (member_code, full_name, email, phone, address, date_of_birth, gender, join_date, expiry_date, status) VALUES
('MEM001', 'Alice Johnson', 'alice.johnson@email.com', '081234567890', 'Jl. Merdeka No. 123, Jakarta', '1995-03-15', 'Female', '2024-01-10', '2025-01-10', 'active'),
('MEM002', 'Bob Williams', 'bob.williams@email.com', '081234567891', 'Jl. Sudirman No. 456, Jakarta', '1988-07-22', 'Male', '2024-01-15', '2025-01-15', 'active'),
('MEM003', 'Charlie Davis', 'charlie.davis@email.com', '081234567892', 'Jl. Gatot Subroto No. 789, Jakarta', '2000-11-30', 'Male', '2024-02-01', '2025-02-01', 'active'),
('MEM004', 'Diana Martinez', 'diana.martinez@email.com', '081234567893', 'Jl. Thamrin No. 321, Jakarta', '1992-05-18', 'Female', '2024-02-10', '2025-02-10', 'active'),
('MEM005', 'Edward Garcia', 'edward.garcia@email.com', '081234567894', 'Jl. Kuningan No. 654, Jakarta', '1985-09-25', 'Male', '2024-02-20', '2025-02-20', 'active'),
('MEM006', 'Fiona Rodriguez', 'fiona.rodriguez@email.com', '081234567895', 'Jl. Senopati No. 987, Jakarta', '1998-12-08', 'Female', '2024-03-01', '2025-03-01', 'active'),
('MEM007', 'George Wilson', 'george.wilson@email.com', '081234567896', 'Jl. Menteng No. 147, Jakarta', '1990-04-14', 'Male', '2024-03-15', '2025-03-15', 'active'),
('MEM008', 'Hannah Moore', 'hannah.moore@email.com', '081234567897', 'Jl. Kemang No. 258, Jakarta', '2001-08-27', 'Female', '2024-04-01', '2025-04-01', 'active'),
('MEM009', 'Isaac Taylor', 'isaac.taylor@email.com', '081234567898', 'Jl. Pondok Indah No. 369, Jakarta', '1987-01-19', 'Male', '2024-04-10', '2025-04-10', 'inactive'),
('MEM010', 'Julia Anderson', 'julia.anderson@email.com', '081234567899', 'Jl. Kebayoran No. 741, Jakarta', '1993-06-03', 'Female', '2024-04-20', '2025-04-20', 'active'),
('MEM011', 'Kevin Thomas', 'kevin.thomas@email.com', '081234567800', 'Jl. Permata Hijau No. 852, Jakarta', '1996-10-11', 'Male', '2024-05-01', '2025-05-01', 'active'),
('MEM012', 'Laura Jackson', 'laura.jackson@email.com', '081234567801', 'Jl. Senayan No. 963, Jakarta', '1989-02-28', 'Female', '2024-05-15', '2025-05-15', 'active'),
('MEM013', 'Marcus White', 'marcus.white@email.com', '081234567802', 'Jl. Cipete No. 159, Jakarta', '1994-07-07', 'Male', '2024-06-01', '2025-06-01', 'active'),
('MEM014', 'Nina Harris', 'nina.harris@email.com', '081234567803', 'Jl. Blok M No. 357, Jakarta', '1991-11-23', 'Female', '2024-06-10', '2025-06-10', 'suspended'),
('MEM015', 'Oscar Martin', 'oscar.martin@email.com', '081234567804', 'Jl. Fatmawati No. 468, Jakarta', '1997-03-05', 'Male', '2024-06-20', '2025-06-20', 'active');

-- Loans
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
-- Returned loans (September-October 2025)
(1, 1, 2, '2025-09-01', '2025-09-15', '2025-09-14', 'returned', 0.00, 'Returned on time'),
(2, 3, 2, '2025-09-05', '2025-09-19', '2025-09-18', 'returned', 0.00, 'Good condition'),
(3, 7, 3, '2025-09-10', '2025-09-24', '2025-09-26', 'returned', 10000.00, 'Late return - 2 days'),
(4, 9, 2, '2025-09-12', '2025-09-26', '2025-09-25', 'returned', 0.00, NULL),
(5, 12, 3, '2025-09-15', '2025-09-29', '2025-09-28', 'returned', 0.00, NULL),
(1, 2, 2, '2025-10-01', '2025-10-15', '2025-10-14', 'returned', 0.00, NULL),
(2, 4, 2, '2025-10-05', '2025-10-19', '2025-10-18', 'returned', 0.00, NULL),
(3, 8, 3, '2025-10-10', '2025-10-24', '2025-10-23', 'returned', 0.00, NULL),
(4, 11, 2, '2025-10-12', '2025-10-26', '2025-10-27', 'returned', 5000.00, 'Late return - 1 day'),
(5, 13, 3, '2025-10-15', '2025-10-29', '2025-10-28', 'returned', 0.00, NULL),
-- Currently borrowed (October-November 2025)
(1, 6, 2, '2025-10-20', '2025-11-03', NULL, 'borrowed', 0.00, NULL),
(2, 9, 2, '2025-10-25', '2025-11-08', NULL, 'borrowed', 0.00, NULL),
(6, 1, 3, '2025-11-01', '2025-11-15', NULL, 'borrowed', 0.00, NULL),
(7, 3, 2, '2025-11-05', '2025-11-19', NULL, 'borrowed', 0.00, NULL),
(8, 12, 3, '2025-11-10', '2025-11-24', NULL, 'borrowed', 0.00, NULL),
(10, 17, 2, '2025-11-15', '2025-11-29', NULL, 'borrowed', 0.00, NULL),
(11, 7, 3, '2025-11-20', '2025-12-04', NULL, 'borrowed', 0.00, NULL),
-- Overdue loans (October 2025)
(12, 1, 2, '2025-10-05', '2025-10-19', NULL, 'overdue', 125000.00, 'Overdue - 41 days'),
(13, 17, 3, '2025-10-10', '2025-10-24', NULL, 'overdue', 100000.00, 'Overdue - 36 days'),
(15, 3, 2, '2025-10-15', '2025-10-29', NULL, 'overdue', 65000.00, 'Overdue - 31 days');

-- ================================================================
-- USEFUL VIEWS FOR REPORTING
-- ================================================================

-- View: Books with Category Info
CREATE VIEW v_books_with_category AS
SELECT 
    b.book_id,
    b.isbn,
    b.title,
    b.author,
    b.publisher,
    b.publication_year,
    c.category_name,
    b.quantity,
    b.available_quantity,
    b.location,
    b.created_at
FROM books b
INNER JOIN categories c ON b.category_id = c.category_id;

-- View: Loan Details with Member and Book Info
CREATE VIEW v_loan_details AS
SELECT 
    l.loan_id,
    l.loan_date,
    l.due_date,
    l.return_date,
    l.status,
    l.fine_amount,
    m.member_code,
    m.full_name AS member_name,
    m.email AS member_email,
    b.isbn,
    b.title AS book_title,
    b.author,
    u.full_name AS processed_by,
    DATEDIFF(IFNULL(l.return_date, CURDATE()), l.due_date) AS days_overdue
FROM loans l
INNER JOIN members m ON l.member_id = m.member_id
INNER JOIN books b ON l.book_id = b.book_id
INNER JOIN users u ON l.user_id = u.user_id;

-- ================================================================
-- STORED PROCEDURES
-- ================================================================

DELIMITER //

-- Procedure: Borrow Book
CREATE PROCEDURE sp_borrow_book(
    IN p_member_id INT,
    IN p_book_id INT,
    IN p_user_id INT,
    OUT p_result VARCHAR(255)
)
BEGIN
    DECLARE v_available INT;
    DECLARE v_member_status VARCHAR(20);
    
    -- Check member status
    SELECT status INTO v_member_status 
    FROM members 
    WHERE member_id = p_member_id;
    
    IF v_member_status != 'active' THEN
        SET p_result = 'ERROR: Member is not active';
    ELSE
        -- Check book availability
        SELECT available_quantity INTO v_available 
        FROM books 
        WHERE book_id = p_book_id;
        
        IF v_available > 0 THEN
            -- Create loan record
            INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, status)
            VALUES (p_member_id, p_book_id, p_user_id, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'borrowed');
            
            -- Update book availability
            UPDATE books 
            SET available_quantity = available_quantity - 1 
            WHERE book_id = p_book_id;
            
            SET p_result = 'SUCCESS: Book borrowed successfully';
        ELSE
            SET p_result = 'ERROR: Book not available';
        END IF;
    END IF;
END //

-- Procedure: Return Book
CREATE PROCEDURE sp_return_book(
    IN p_loan_id INT,
    OUT p_result VARCHAR(255)
)
BEGIN
    DECLARE v_book_id INT;
    DECLARE v_due_date DATE;
    DECLARE v_fine DECIMAL(10,2);
    DECLARE v_days_late INT;
    
    -- Get loan details
    SELECT book_id, due_date INTO v_book_id, v_due_date
    FROM loans
    WHERE loan_id = p_loan_id AND status = 'borrowed';
    
    IF v_book_id IS NOT NULL THEN
        -- Calculate fine (5000 per day)
        SET v_days_late = DATEDIFF(CURDATE(), v_due_date);
        IF v_days_late > 0 THEN
            SET v_fine = v_days_late * 5000;
        ELSE
            SET v_fine = 0;
        END IF;
        
        -- Update loan record
        UPDATE loans 
        SET return_date = CURDATE(), 
            status = 'returned',
            fine_amount = v_fine
        WHERE loan_id = p_loan_id;
        
        -- Update book availability
        UPDATE books 
        SET available_quantity = available_quantity + 1 
        WHERE book_id = v_book_id;
        
        SET p_result = CONCAT('SUCCESS: Book returned. Fine: Rp ', FORMAT(v_fine, 0));
    ELSE
        SET p_result = 'ERROR: Loan not found or already returned';
    END IF;
END //

DELIMITER ;

-- ================================================================
-- SAMPLE QUERIES FOR TESTING
-- ================================================================

-- Query 1: JOIN - Get all books with their categories
-- SELECT * FROM v_books_with_category ORDER BY title;

-- Query 2: JOIN - Get all active loans with member and book details
-- SELECT * FROM v_loan_details WHERE status = 'borrowed' ORDER BY due_date;

-- Query 3: AGGREGATE - Statistics by category
-- SELECT c.category_name, COUNT(b.book_id) as total_books, SUM(b.quantity) as total_copies
-- FROM categories c
-- LEFT JOIN books b ON c.category_id = b.category_id
-- GROUP BY c.category_id, c.category_name
-- ORDER BY total_books DESC;

-- Query 4: AGGREGATE - Member borrowing statistics
-- SELECT m.member_code, m.full_name, 
--        COUNT(l.loan_id) as total_loans,
--        SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as active_loans,
--        SUM(l.fine_amount) as total_fines
-- FROM members m
-- LEFT JOIN loans l ON m.member_id = l.member_id
-- GROUP BY m.member_id
-- ORDER BY total_loans DESC;

-- Query 5: Most popular books (most borrowed)
-- SELECT b.title, b.author, COUNT(l.loan_id) as times_borrowed
-- FROM books b
-- LEFT JOIN loans l ON b.book_id = l.book_id
-- GROUP BY b.book_id
-- ORDER BY times_borrowed DESC
-- LIMIT 10;

-- ================================================================
-- END OF SQL SCRIPT
-- ================================================================



