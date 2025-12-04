# 📊 Library Management System - Database Queries Documentation

## Complex JOIN Queries (Minimum 5)

### 1. Loan Details dengan Semua Relasi (4-way JOIN)
```sql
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
    c.category_name,
    u.full_name AS processed_by,
    DATEDIFF(IFNULL(l.return_date, CURDATE()), l.due_date) AS days_overdue
FROM loans l
INNER JOIN members m ON l.member_id = m.member_id
INNER JOIN books b ON l.book_id = b.book_id
INNER JOIN categories c ON b.category_id = c.category_id
INNER JOIN users u ON l.user_id = u.user_id
ORDER BY l.loan_date DESC;
```

**Keterangan:**
- JOIN 4 tabel: loans, members, books, categories, users
- Menampilkan detail lengkap peminjaman
- Menghitung jumlah hari keterlambatan
- Digunakan di: `loans.php`, `loan_view.php`

---

### 2. Books dengan Category dan Loan Statistics
```sql
SELECT 
    b.book_id,
    b.isbn,
    b.title,
    b.author,
    b.publisher,
    c.category_name,
    b.quantity,
    b.available_quantity,
    COUNT(l.loan_id) AS total_loans,
    SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) AS currently_borrowed
FROM books b
INNER JOIN categories c ON b.category_id = c.category_id
LEFT JOIN loans l ON b.book_id = l.book_id
GROUP BY b.book_id
ORDER BY total_loans DESC;
```

**Keterangan:**
- JOIN books, categories, dan loans
- Aggregate function: COUNT, SUM
- Group by book_id
- Menampilkan statistik peminjaman per buku

---

### 3. Member dengan Loan Statistics dan Total Fines
```sql
SELECT 
    m.member_id,
    m.member_code,
    m.full_name,
    m.email,
    m.status,
    COUNT(l.loan_id) AS total_loans,
    SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) AS active_loans,
    SUM(CASE WHEN l.status = 'returned' THEN 1 ELSE 0 END) AS returned_loans,
    SUM(CASE WHEN l.status = 'overdue' THEN 1 ELSE 0 END) AS overdue_loans,
    SUM(l.fine_amount) AS total_fines
FROM members m
LEFT JOIN loans l ON m.member_id = l.member_id
GROUP BY m.member_id
HAVING total_loans > 0
ORDER BY total_loans DESC;
```

**Keterangan:**
- LEFT JOIN untuk include members tanpa loans
- Multiple aggregate functions
- CASE WHEN untuk conditional counting
- HAVING clause untuk filter hasil group
- Digunakan di: `member_view.php`, reporting

---

### 4. Categories dengan Book Count dan Loan Statistics
```sql
SELECT 
    c.category_id,
    c.category_name,
    c.description,
    COUNT(DISTINCT b.book_id) AS total_books,
    SUM(b.quantity) AS total_copies,
    SUM(b.available_quantity) AS available_copies,
    COUNT(l.loan_id) AS total_loans
FROM categories c
LEFT JOIN books b ON c.category_id = b.category_id
LEFT JOIN loans l ON b.book_id = l.book_id
GROUP BY c.category_id
ORDER BY total_books DESC;
```

**Keterangan:**
- Multiple LEFT JOINs
- COUNT DISTINCT untuk menghitung unique books
- SUM untuk total copies
- Digunakan di: `dashboard.php` untuk chart

---

### 5. Most Popular Books (Top Borrowed)
```sql
SELECT 
    b.book_id,
    b.title,
    b.author,
    c.category_name,
    COUNT(l.loan_id) AS times_borrowed,
    SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) AS currently_on_loan,
    MAX(l.loan_date) AS last_borrowed_date
FROM books b
INNER JOIN categories c ON b.category_id = c.category_id
INNER JOIN loans l ON b.book_id = l.book_id
GROUP BY b.book_id
HAVING times_borrowed > 0
ORDER BY times_borrowed DESC
LIMIT 10;
```

**Keterangan:**
- JOIN books, categories, loans
- Multiple aggregates: COUNT, SUM, MAX
- HAVING untuk filter
- LIMIT untuk top 10
- Digunakan di: `dashboard.php`

---

### 6. Overdue Loans Report dengan Calculation
```sql
SELECT 
    l.loan_id,
    m.member_code,
    m.full_name AS member_name,
    m.phone AS member_phone,
    b.title AS book_title,
    b.isbn,
    l.loan_date,
    l.due_date,
    DATEDIFF(CURDATE(), l.due_date) AS days_overdue,
    (DATEDIFF(CURDATE(), l.due_date) * 5000) AS calculated_fine,
    u.full_name AS processed_by
FROM loans l
INNER JOIN members m ON l.member_id = m.member_id
INNER JOIN books b ON l.book_id = b.book_id
INNER JOIN users u ON l.user_id = u.user_id
WHERE l.status = 'overdue'
ORDER BY days_overdue DESC;
```

**Keterangan:**
- 4-way JOIN dengan WHERE filter
- DATEDIFF untuk menghitung hari
- Arithmetic operation untuk calculate fine
- Digunakan untuk overdue report

---

## Aggregate Queries

### 7. Dashboard Statistics (Multi-Query)
```sql
-- Total Books
SELECT COUNT(*) AS total_books FROM books;

-- Total Active Members
SELECT COUNT(*) AS active_members 
FROM members 
WHERE status = 'active';

-- Currently Borrowed Books
SELECT COUNT(*) AS borrowed_books 
FROM loans 
WHERE status = 'borrowed';

-- Overdue Loans
SELECT COUNT(*) AS overdue_loans 
FROM loans 
WHERE status = 'overdue';

-- Total Fines Collected
SELECT SUM(fine_amount) AS total_fines 
FROM loans 
WHERE status = 'returned' AND fine_amount > 0;

-- Average Fine per Overdue Loan
SELECT AVG(fine_amount) AS avg_fine 
FROM loans 
WHERE status = 'returned' AND fine_amount > 0;
```

---

### 8. Monthly Loan Trend (Last 6 Months)
```sql
SELECT 
    DATE_FORMAT(loan_date, '%Y-%m') AS month,
    DATE_FORMAT(loan_date, '%b %Y') AS month_name,
    COUNT(*) AS total_loans,
    COUNT(DISTINCT member_id) AS unique_members,
    COUNT(DISTINCT book_id) AS unique_books
FROM loans
WHERE loan_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
GROUP BY DATE_FORMAT(loan_date, '%Y-%m')
ORDER BY month;
```

**Keterangan:**
- DATE_FORMAT untuk grouping by month
- COUNT DISTINCT untuk unique count
- DATE_SUB untuk filter 6 bulan terakhir
- Digunakan untuk chart monthly trends

---

### 9. Book Availability Summary by Category
```sql
SELECT 
    c.category_name,
    COUNT(b.book_id) AS total_books,
    SUM(b.quantity) AS total_copies,
    SUM(b.available_quantity) AS available_copies,
    SUM(b.quantity - b.available_quantity) AS borrowed_copies,
    ROUND(AVG(b.available_quantity / b.quantity * 100), 2) AS avg_availability_pct
FROM categories c
LEFT JOIN books b ON c.category_id = b.category_id
GROUP BY c.category_id
ORDER BY total_books DESC;
```

**Keterangan:**
- Multiple SUM aggregates
- AVG dengan formula untuk percentage
- ROUND untuk formatting
- Digunakan untuk inventory report

---

## Subqueries

### 10. Members with More Than Average Loans
```sql
SELECT 
    m.member_code,
    m.full_name,
    COUNT(l.loan_id) AS total_loans
FROM members m
INNER JOIN loans l ON m.member_id = l.member_id
GROUP BY m.member_id
HAVING total_loans > (
    SELECT AVG(loan_count) 
    FROM (
        SELECT COUNT(*) AS loan_count 
        FROM loans 
        GROUP BY member_id
    ) AS avg_loans
)
ORDER BY total_loans DESC;
```

**Keterangan:**
- Subquery untuk calculate average
- HAVING dengan subquery comparison

---

### 11. Books Never Borrowed
```sql
SELECT 
    b.book_id,
    b.isbn,
    b.title,
    b.author,
    c.category_name,
    b.quantity
FROM books b
INNER JOIN categories c ON b.category_id = c.category_id
WHERE b.book_id NOT IN (
    SELECT DISTINCT book_id 
    FROM loans
)
ORDER BY b.title;
```

**Keterangan:**
- Subquery dengan NOT IN
- Untuk identify unused inventory

---

## Views

### 12. View: Books with Category
```sql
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

-- Usage:
SELECT * FROM v_books_with_category WHERE category_name = 'Fiction';
```

---

### 13. View: Loan Details
```sql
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

-- Usage:
SELECT * FROM v_loan_details WHERE status = 'overdue';
```

---

## Stored Procedures

### 14. Procedure: Borrow Book
```sql
DELIMITER //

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

DELIMITER ;

-- Usage:
CALL sp_borrow_book(1, 5, 1, @result);
SELECT @result;
```

---

### 15. Procedure: Return Book with Fine Calculation
```sql
DELIMITER //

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

-- Usage:
CALL sp_return_book(1, @result);
SELECT @result;
```

---

## Performance Optimization Queries

### Check Missing Indexes
```sql
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    COUNT(*) AS row_count
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'library_db'
AND COLUMN_NAME IN ('member_id', 'book_id', 'category_id', 'user_id')
AND TABLE_NAME NOT IN (
    SELECT DISTINCT TABLE_NAME 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = 'library_db'
    AND COLUMN_NAME = COLUMNS.COLUMN_NAME
)
GROUP BY TABLE_NAME, COLUMN_NAME;
```

### Analyze Table Performance
```sql
ANALYZE TABLE members, books, categories, loans, users;
```

---

## Query Summary

**Total Complex Queries:** 15+  
**JOIN Queries:** 11  
**Aggregate Functions Used:** COUNT, SUM, AVG, MAX, DATEDIFF  
**Views Created:** 2  
**Stored Procedures:** 2  
**Subqueries:** 2  

Semua query di atas diimplementasikan dalam aplikasi untuk:
- Dashboard statistics
- Data listing with filters
- Detailed views
- Reports generation
- Data export functionality



