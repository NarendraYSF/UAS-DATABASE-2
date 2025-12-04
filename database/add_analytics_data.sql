-- ================================================================
-- ADD MORE DATA FOR ANALYTICS & REPORTS
-- This script adds extensive loan history, fine payments, and reservations
-- to make the library look very busy and active
-- Run this after library_db.sql and add_more_books.sql
-- ================================================================

-- ================================================================
-- ADDITIONAL ACTIVE MEMBERS (MUST BE FIRST - before loans)
-- ================================================================

-- Add more active members to show more activity
-- Using INSERT IGNORE to skip if members already exist
INSERT IGNORE INTO members (member_code, full_name, email, phone, address, date_of_birth, gender, join_date, expiry_date, status) VALUES
('MEM016', 'Peter Chen', 'peter.chen@email.com', '081234567805', 'Jl. Kelapa Gading No. 111, Jakarta', '1994-02-10', 'Male', '2025-01-05', '2026-01-05', 'active'),
('MEM017', 'Sarah Lee', 'sarah.lee@email.com', '081234567806', 'Jl. Pluit No. 222, Jakarta', '1996-08-15', 'Female', '2025-01-10', '2026-01-10', 'active'),
('MEM018', 'David Kim', 'david.kim@email.com', '081234567807', 'Jl. Pantai Indah No. 333, Jakarta', '1991-12-20', 'Male', '2025-01-15', '2026-01-15', 'active'),
('MEM019', 'Lisa Wong', 'lisa.wong@email.com', '081234567808', 'Jl. Alam Sutera No. 444, Jakarta', '1993-04-25', 'Female', '2025-02-01', '2026-02-01', 'active'),
('MEM020', 'Robert Tan', 'robert.tan@email.com', '081234567809', 'Jl. BSD No. 555, Jakarta', '1989-07-30', 'Male', '2025-02-05', '2026-02-05', 'active'),
('MEM021', 'Emily Zhang', 'emily.zhang@email.com', '081234567810', 'Jl. Serpong No. 666, Jakarta', '1997-11-05', 'Female', '2025-02-10', '2026-02-10', 'active'),
('MEM022', 'James Liu', 'james.liu@email.com', '081234567811', 'Jl. Tangerang No. 777, Jakarta', '1992-03-12', 'Male', '2025-02-15', '2026-02-15', 'active'),
('MEM023', 'Anna Park', 'anna.park@email.com', '081234567812', 'Jl. Bintaro No. 888, Jakarta', '1995-09-18', 'Female', '2025-03-01', '2026-03-01', 'active'),
('MEM024', 'Michael Chang', 'michael.chang@email.com', '081234567813', 'Jl. Cikarang No. 999, Jakarta', '1990-05-22', 'Male', '2025-03-05', '2026-03-05', 'active'),
('MEM025', 'Sophie Lim', 'sophie.lim@email.com', '081234567814', 'Jl. Bekasi No. 1000, Jakarta', '1998-01-28', 'Female', '2025-03-10', '2026-03-10', 'active'),
-- Additional members 26-50
('MEM026', 'William Wang', 'william.wang@email.com', '081234567815', 'Jl. Karawaci No. 1111, Jakarta', '1993-06-15', 'Male', '2025-03-15', '2026-03-15', 'active'),
('MEM027', 'Grace Lin', 'grace.lin@email.com', '081234567816', 'Jl. Gading Serpong No. 1212, Jakarta', '1996-09-20', 'Female', '2025-03-20', '2026-03-20', 'active'),
('MEM028', 'Daniel Wu', 'daniel.wu@email.com', '081234567817', 'Jl. Lippo Village No. 1313, Jakarta', '1991-12-25', 'Male', '2025-04-01', '2026-04-01', 'active'),
('MEM029', 'Olivia Huang', 'olivia.huang@email.com', '081234567818', 'Jl. Puri Indah No. 1414, Jakarta', '1994-03-30', 'Female', '2025-04-05', '2026-04-05', 'active'),
('MEM030', 'Ryan Zhou', 'ryan.zhou@email.com', '081234567819', 'Jl. Kemang No. 1515, Jakarta', '1988-07-05', 'Male', '2025-04-10', '2026-04-10', 'active'),
('MEM031', 'Emma Zhao', 'emma.zhao@email.com', '081234567820', 'Jl. Senopati No. 1616, Jakarta', '1997-10-10', 'Female', '2025-04-15', '2026-04-15', 'active'),
('MEM032', 'Lucas Xu', 'lucas.xu@email.com', '081234567821', 'Jl. Menteng No. 1717, Jakarta', '1992-01-15', 'Male', '2025-04-20', '2026-04-20', 'active'),
('MEM033', 'Mia Sun', 'mia.sun@email.com', '081234567822', 'Jl. Kebayoran No. 1818, Jakarta', '1995-04-20', 'Female', '2025-05-01', '2026-05-01', 'active'),
('MEM034', 'Noah Ma', 'noah.ma@email.com', '081234567823', 'Jl. Pondok Indah No. 1919, Jakarta', '1990-08-25', 'Male', '2025-05-05', '2026-05-05', 'active'),
('MEM035', 'Ava Lu', 'ava.lu@email.com', '081234567824', 'Jl. Permata Hijau No. 2020, Jakarta', '1998-11-30', 'Female', '2025-05-10', '2026-05-10', 'active'),
('MEM036', 'Ethan Guo', 'ethan.guo@email.com', '081234567825', 'Jl. Blok M No. 2121, Jakarta', '1993-02-05', 'Male', '2025-05-15', '2026-05-15', 'active'),
('MEM037', 'Isabella Feng', 'isabella.feng@email.com', '081234567826', 'Jl. Fatmawati No. 2222, Jakarta', '1996-05-10', 'Female', '2025-05-20', '2026-05-20', 'active'),
('MEM038', 'Mason Jiang', 'mason.jiang@email.com', '081234567827', 'Jl. Cipete No. 2323, Jakarta', '1991-08-15', 'Male', '2025-06-01', '2026-06-01', 'active'),
('MEM039', 'Sophia Cai', 'sophia.cai@email.com', '081234567828', 'Jl. Senayan No. 2424, Jakarta', '1994-11-20', 'Female', '2025-06-05', '2026-06-05', 'active'),
('MEM040', 'Alexander Deng', 'alexander.deng@email.com', '081234567829', 'Jl. Kuningan No. 2525, Jakarta', '1989-02-25', 'Male', '2025-06-10', '2026-06-10', 'active'),
('MEM041', 'Charlotte Zeng', 'charlotte.zeng@email.com', '081234567830', 'Jl. Sudirman No. 2626, Jakarta', '1997-06-30', 'Female', '2025-06-15', '2026-06-15', 'active'),
('MEM042', 'Benjamin Pan', 'benjamin.pan@email.com', '081234567831', 'Jl. Thamrin No. 2727, Jakarta', '1992-09-05', 'Male', '2025-06-20', '2026-06-20', 'active'),
('MEM043', 'Amelia Qian', 'amelia.qian@email.com', '081234567832', 'Jl. Gatot Subroto No. 2828, Jakarta', '1995-12-10', 'Female', '2025-07-01', '2026-07-01', 'active'),
('MEM044', 'Henry Xie', 'henry.xie@email.com', '081234567833', 'Jl. Rasuna Said No. 2929, Jakarta', '1990-03-15', 'Male', '2025-07-05', '2026-07-05', 'active'),
('MEM045', 'Harper Yan', 'harper.yan@email.com', '081234567834', 'Jl. HR Rasuna Said No. 3030, Jakarta', '1998-06-20', 'Female', '2025-07-10', '2026-07-10', 'active'),
('MEM046', 'Jackie Zhu', 'jackie.zhu@email.com', '081234567835', 'Jl. Casablanca No. 3131, Jakarta', '1993-09-25', 'Male', '2025-07-15', '2026-07-15', 'active'),
('MEM047', 'Lily Wei', 'lily.wei@email.com', '081234567836', 'Jl. Cikini No. 3232, Jakarta', '1996-12-30', 'Female', '2025-07-20', '2026-07-20', 'active'),
('MEM048', 'Owen Dong', 'owen.dong@email.com', '081234567837', 'Jl. Cikajang No. 3333, Jakarta', '1991-04-05', 'Male', '2025-08-01', '2026-08-01', 'active'),
('MEM049', 'Zoe Bao', 'zoe.bao@email.com', '081234567838', 'Jl. Cipete Raya No. 3434, Jakarta', '1994-07-10', 'Female', '2025-08-05', '2026-08-05', 'active'),
('MEM050', 'Carter Fu', 'carter.fu@email.com', '081234567839', 'Jl. Lebak Bulus No. 3535, Jakarta', '1989-10-15', 'Male', '2025-08-10', '2026-08-10', 'active');

-- ================================================================
-- ADDITIONAL LOAN RECORDS (Historical Data)
-- Adding loans across multiple months to show trends
-- ================================================================

-- January 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 5, 2, '2025-01-05', '2025-01-19', '2025-01-18', 'returned', 0.00, 'Returned on time'),
(2, 8, 2, '2025-01-08', '2025-01-22', '2025-01-21', 'returned', 0.00, NULL),
(3, 11, 3, '2025-01-10', '2025-01-24', '2025-01-25', 'returned', 5000.00, 'Late 1 day'),
(4, 14, 2, '2025-01-12', '2025-01-26', '2025-01-26', 'returned', 0.00, NULL),
(5, 18, 3, '2025-01-15', '2025-01-29', '2025-01-28', 'returned', 0.00, NULL),
(6, 2, 2, '2025-01-18', '2025-02-01', '2025-02-02', 'returned', 5000.00, 'Late 1 day'),
(7, 6, 3, '2025-01-20', '2025-02-03', '2025-02-03', 'returned', 0.00, NULL),
(8, 10, 2, '2025-01-22', '2025-02-05', '2025-02-04', 'returned', 0.00, NULL),
(9, 15, 3, '2025-01-25', '2025-02-08', '2025-02-10', 'returned', 10000.00, 'Late 2 days'),
(10, 20, 2, '2025-01-28', '2025-02-11', '2025-02-11', 'returned', 0.00, NULL);

-- February 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 3, 2, '2025-02-02', '2025-02-16', '2025-02-15', 'returned', 0.00, NULL),
(2, 7, 2, '2025-02-05', '2025-02-19', '2025-02-18', 'returned', 0.00, NULL),
(3, 12, 3, '2025-02-08', '2025-02-22', '2025-02-23', 'returned', 5000.00, 'Late 1 day'),
(4, 16, 2, '2025-02-10', '2025-02-24', '2025-02-24', 'returned', 0.00, NULL),
(5, 19, 3, '2025-02-12', '2025-02-26', '2025-02-25', 'returned', 0.00, NULL),
(6, 4, 2, '2025-02-15', '2025-03-01', '2025-03-02', 'returned', 5000.00, 'Late 1 day'),
(7, 9, 3, '2025-02-18', '2025-03-04', '2025-03-03', 'returned', 0.00, NULL),
(8, 13, 2, '2025-02-20', '2025-03-06', '2025-03-05', 'returned', 0.00, NULL),
(9, 17, 3, '2025-02-22', '2025-03-08', '2025-03-10', 'returned', 10000.00, 'Late 2 days'),
(10, 1, 2, '2025-02-25', '2025-03-11', '2025-03-11', 'returned', 0.00, NULL),
(11, 5, 2, '2025-02-28', '2025-03-14', '2025-03-13', 'returned', 0.00, NULL);

-- March 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 6, 2, '2025-03-03', '2025-03-17', '2025-03-16', 'returned', 0.00, NULL),
(2, 10, 2, '2025-03-05', '2025-03-19', '2025-03-18', 'returned', 0.00, NULL),
(3, 14, 3, '2025-03-08', '2025-03-22', '2025-03-24', 'returned', 10000.00, 'Late 2 days'),
(4, 18, 2, '2025-03-10', '2025-03-24', '2025-03-23', 'returned', 0.00, NULL),
(5, 2, 3, '2025-03-12', '2025-03-26', '2025-03-26', 'returned', 0.00, NULL),
(6, 7, 2, '2025-03-15', '2025-03-29', '2025-03-30', 'returned', 5000.00, 'Late 1 day'),
(7, 11, 3, '2025-03-18', '2025-04-01', '2025-03-31', 'returned', 0.00, NULL),
(8, 15, 2, '2025-03-20', '2025-04-03', '2025-04-02', 'returned', 0.00, NULL),
(9, 19, 3, '2025-03-22', '2025-04-05', '2025-04-07', 'returned', 10000.00, 'Late 2 days'),
(10, 3, 2, '2025-03-25', '2025-04-08', '2025-04-08', 'returned', 0.00, NULL),
(11, 8, 2, '2025-03-28', '2025-04-11', '2025-04-10', 'returned', 0.00, NULL),
(12, 12, 3, '2025-03-30', '2025-04-13', '2025-04-12', 'returned', 0.00, NULL);

-- April 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 4, 2, '2025-04-02', '2025-04-16', '2025-04-15', 'returned', 0.00, NULL),
(2, 9, 2, '2025-04-05', '2025-04-19', '2025-04-18', 'returned', 0.00, NULL),
(3, 13, 3, '2025-04-08', '2025-04-22', '2025-04-24', 'returned', 10000.00, 'Late 2 days'),
(4, 17, 2, '2025-04-10', '2025-04-24', '2025-04-23', 'returned', 0.00, NULL),
(5, 1, 3, '2025-04-12', '2025-04-26', '2025-04-25', 'returned', 0.00, NULL),
(6, 5, 2, '2025-04-15', '2025-04-29', '2025-04-30', 'returned', 5000.00, 'Late 1 day'),
(7, 10, 3, '2025-04-18', '2025-05-02', '2025-05-01', 'returned', 0.00, NULL),
(8, 14, 2, '2025-04-20', '2025-05-04', '2025-05-03', 'returned', 0.00, NULL),
(9, 18, 3, '2025-04-22', '2025-05-06', '2025-05-08', 'returned', 10000.00, 'Late 2 days'),
(10, 2, 2, '2025-04-25', '2025-05-09', '2025-05-09', 'returned', 0.00, NULL),
(11, 6, 2, '2025-04-28', '2025-05-12', '2025-05-11', 'returned', 0.00, NULL),
(12, 11, 3, '2025-04-30', '2025-05-14', '2025-05-13', 'returned', 0.00, NULL);

-- May 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 7, 2, '2025-05-03', '2025-05-17', '2025-05-16', 'returned', 0.00, NULL),
(2, 12, 2, '2025-05-05', '2025-05-19', '2025-05-18', 'returned', 0.00, NULL),
(3, 16, 3, '2025-05-08', '2025-05-22', '2025-05-24', 'returned', 10000.00, 'Late 2 days'),
(4, 20, 2, '2025-05-10', '2025-05-24', '2025-05-23', 'returned', 0.00, NULL),
(5, 3, 3, '2025-05-12', '2025-05-26', '2025-05-25', 'returned', 0.00, NULL),
(6, 8, 2, '2025-05-15', '2025-05-29', '2025-05-30', 'returned', 5000.00, 'Late 1 day'),
(7, 13, 3, '2025-05-18', '2025-06-01', '2025-05-31', 'returned', 0.00, NULL),
(8, 17, 2, '2025-05-20', '2025-06-03', '2025-06-02', 'returned', 0.00, NULL),
(9, 1, 3, '2025-05-22', '2025-06-05', '2025-06-07', 'returned', 10000.00, 'Late 2 days'),
(10, 4, 2, '2025-05-25', '2025-06-08', '2025-06-08', 'returned', 0.00, NULL),
(11, 9, 2, '2025-05-28', '2025-06-11', '2025-06-10', 'returned', 0.00, NULL),
(12, 15, 3, '2025-05-30', '2025-06-13', '2025-06-12', 'returned', 0.00, NULL);

-- June 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 10, 2, '2025-06-02', '2025-06-16', '2025-06-15', 'returned', 0.00, NULL),
(2, 14, 2, '2025-06-05', '2025-06-19', '2025-06-18', 'returned', 0.00, NULL),
(3, 18, 3, '2025-06-08', '2025-06-22', '2025-06-24', 'returned', 10000.00, 'Late 2 days'),
(4, 2, 2, '2025-06-10', '2025-06-24', '2025-06-23', 'returned', 0.00, NULL),
(5, 6, 3, '2025-06-12', '2025-06-26', '2025-06-25', 'returned', 0.00, NULL),
(6, 11, 2, '2025-06-15', '2025-06-29', '2025-06-30', 'returned', 5000.00, 'Late 1 day'),
(7, 16, 3, '2025-06-18', '2025-07-02', '2025-07-01', 'returned', 0.00, NULL),
(8, 20, 2, '2025-06-20', '2025-07-04', '2025-07-03', 'returned', 0.00, NULL),
(9, 3, 3, '2025-06-22', '2025-07-06', '2025-07-08', 'returned', 10000.00, 'Late 2 days'),
(10, 7, 2, '2025-06-25', '2025-07-09', '2025-07-09', 'returned', 0.00, NULL),
(11, 12, 2, '2025-06-28', '2025-07-12', '2025-07-11', 'returned', 0.00, NULL),
(12, 17, 3, '2025-06-30', '2025-07-14', '2025-07-13', 'returned', 0.00, NULL);

-- July 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 1, 2, '2025-07-03', '2025-07-17', '2025-07-16', 'returned', 0.00, NULL),
(2, 5, 2, '2025-07-05', '2025-07-19', '2025-07-18', 'returned', 0.00, NULL),
(3, 9, 3, '2025-07-08', '2025-07-22', '2025-07-24', 'returned', 10000.00, 'Late 2 days'),
(4, 13, 2, '2025-07-10', '2025-07-24', '2025-07-23', 'returned', 0.00, NULL),
(5, 17, 3, '2025-07-12', '2025-07-26', '2025-07-25', 'returned', 0.00, NULL),
(6, 2, 2, '2025-07-15', '2025-07-29', '2025-07-30', 'returned', 5000.00, 'Late 1 day'),
(7, 6, 3, '2025-07-18', '2025-08-01', '2025-07-31', 'returned', 0.00, NULL),
(8, 10, 2, '2025-07-20', '2025-08-03', '2025-08-02', 'returned', 0.00, NULL),
(9, 14, 3, '2025-07-22', '2025-08-05', '2025-08-07', 'returned', 10000.00, 'Late 2 days'),
(10, 18, 2, '2025-07-25', '2025-08-08', '2025-08-08', 'returned', 0.00, NULL),
(11, 3, 2, '2025-07-28', '2025-08-11', '2025-08-10', 'returned', 0.00, NULL),
(12, 7, 3, '2025-07-30', '2025-08-13', '2025-08-12', 'returned', 0.00, NULL);

-- August 2025 loans (returned)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 4, 2, '2025-08-02', '2025-08-16', '2025-08-15', 'returned', 0.00, NULL),
(2, 8, 2, '2025-08-05', '2025-08-19', '2025-08-18', 'returned', 0.00, NULL),
(3, 12, 3, '2025-08-08', '2025-08-22', '2025-08-24', 'returned', 10000.00, 'Late 2 days'),
(4, 16, 2, '2025-08-10', '2025-08-24', '2025-08-23', 'returned', 0.00, NULL),
(5, 20, 3, '2025-08-12', '2025-08-26', '2025-08-25', 'returned', 0.00, NULL),
(6, 1, 2, '2025-08-15', '2025-08-29', '2025-08-30', 'returned', 5000.00, 'Late 1 day'),
(7, 5, 3, '2025-08-18', '2025-09-01', '2025-08-31', 'returned', 0.00, NULL),
(8, 9, 2, '2025-08-20', '2025-09-03', '2025-09-02', 'returned', 0.00, NULL),
(9, 13, 3, '2025-08-22', '2025-09-05', '2025-09-07', 'returned', 10000.00, 'Late 2 days'),
(10, 17, 2, '2025-08-25', '2025-09-08', '2025-09-08', 'returned', 0.00, NULL),
(11, 2, 2, '2025-08-28', '2025-09-11', '2025-09-10', 'returned', 0.00, NULL),
(12, 6, 3, '2025-08-30', '2025-09-13', '2025-09-12', 'returned', 0.00, NULL);

-- Additional currently borrowed books (November 2025)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 8, 2, '2025-11-02', '2025-11-16', NULL, 'borrowed', 0.00, NULL),
(2, 13, 2, '2025-11-04', '2025-11-18', NULL, 'borrowed', 0.00, NULL),
(3, 18, 3, '2025-11-06', '2025-11-20', NULL, 'borrowed', 0.00, NULL),
(4, 2, 2, '2025-11-08', '2025-11-22', NULL, 'borrowed', 0.00, NULL),
(5, 7, 3, '2025-11-10', '2025-11-24', NULL, 'borrowed', 0.00, NULL),
(6, 14, 2, '2025-11-12', '2025-11-26', NULL, 'borrowed', 0.00, NULL),
(7, 19, 3, '2025-11-14', '2025-11-28', NULL, 'borrowed', 0.00, NULL),
(8, 4, 2, '2025-11-16', '2025-11-30', NULL, 'borrowed', 0.00, NULL),
(9, 9, 3, '2025-11-18', '2025-12-02', NULL, 'borrowed', 0.00, NULL),
(10, 15, 2, '2025-11-20', '2025-12-04', NULL, 'borrowed', 0.00, NULL);

-- Additional overdue books
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(1, 11, 2, '2025-10-01', '2025-10-15', NULL, 'overdue', 75000.00, 'Overdue - 45 days'),
(2, 16, 3, '2025-10-08', '2025-10-22', NULL, 'overdue', 70000.00, 'Overdue - 38 days'),
(3, 20, 2, '2025-10-12', '2025-10-26', NULL, 'overdue', 70000.00, 'Overdue - 34 days'),
(4, 5, 3, '2025-10-18', '2025-11-01', NULL, 'overdue', 140000.00, 'Overdue - 28 days'),
(5, 10, 2, '2025-10-22', '2025-11-05', NULL, 'overdue', 120000.00, 'Overdue - 24 days');

-- ================================================================
-- FINE PAYMENTS (if fine_payments table exists)
-- ================================================================

-- Note: Only insert if table exists. Check first in phpMyAdmin.
INSERT INTO fine_payments (loan_id, member_id, amount, payment_date, payment_method, notes) VALUES
-- January 2025 payments
(3, 3, 5000.00, '2025-01-26', 'cash', 'Late return fine'),
(6, 6, 5000.00, '2025-02-03', 'cash', 'Late return fine'),
(9, 9, 10000.00, '2025-02-11', 'cash', 'Late return fine'),
-- February 2025 payments
(13, 3, 5000.00, '2025-02-24', 'cash', 'Late return fine'),
(16, 6, 5000.00, '2025-03-03', 'cash', 'Late return fine'),
(19, 9, 10000.00, '2025-03-11', 'cash', 'Late return fine'),
-- March 2025 payments
(23, 3, 10000.00, '2025-03-25', 'cash', 'Late return fine'),
(26, 6, 5000.00, '2025-03-31', 'cash', 'Late return fine'),
(29, 9, 10000.00, '2025-04-08', 'cash', 'Late return fine'),
-- April 2025 payments
(33, 3, 10000.00, '2025-04-25', 'cash', 'Late return fine'),
(36, 6, 5000.00, '2025-05-01', 'cash', 'Late return fine'),
(39, 9, 10000.00, '2025-05-08', 'cash', 'Late return fine'),
-- May 2025 payments
(43, 3, 10000.00, '2025-05-25', 'cash', 'Late return fine'),
(46, 6, 5000.00, '2025-05-31', 'cash', 'Late return fine'),
(49, 9, 10000.00, '2025-06-08', 'cash', 'Late return fine'),
-- June 2025 payments
(53, 3, 10000.00, '2025-06-25', 'cash', 'Late return fine'),
(56, 6, 5000.00, '2025-07-01', 'cash', 'Late return fine'),
(59, 9, 10000.00, '2025-07-08', 'cash', 'Late return fine'),
-- July 2025 payments
(63, 3, 10000.00, '2025-07-25', 'cash', 'Late return fine'),
(66, 6, 5000.00, '2025-07-31', 'cash', 'Late return fine'),
(69, 9, 10000.00, '2025-08-08', 'cash', 'Late return fine'),
-- August 2025 payments
(73, 3, 10000.00, '2025-08-25', 'cash', 'Late return fine'),
(76, 6, 5000.00, '2025-08-31', 'cash', 'Late return fine'),
(79, 9, 10000.00, '2025-09-08', 'cash', 'Late return fine'),
-- September 2025 payments (from original data)
(3, 3, 10000.00, '2025-09-27', 'cash', 'Late return fine - 2 days'),
(4, 4, 5000.00, '2025-10-28', 'cash', 'Late return fine - 1 day'),
-- October 2025 payments
(12, 1, 75000.00, '2025-10-20', 'transfer', 'Overdue fine payment - partial'),
(13, 2, 70000.00, '2025-10-25', 'transfer', 'Overdue fine payment - partial'),
(15, 3, 65000.00, '2025-11-01', 'cash', 'Overdue fine payment'),
-- November 2025 payments
(12, 1, 50000.00, '2025-11-15', 'transfer', 'Overdue fine payment - remaining balance'),
(13, 2, 30000.00, '2025-11-20', 'cash', 'Overdue fine payment - remaining balance'),
(4, 4, 5000.00, '2025-11-10', 'cash', 'Late return fine'),
(3, 3, 10000.00, '2025-11-05', 'cash', 'Late return fine');


-- ================================================================
-- ADDITIONAL LOANS FOR NEW MEMBERS
-- ================================================================

-- Loans for new members (November 2025) - Using book IDs 1-10 which are guaranteed to exist
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(16, 1, 2, '2025-11-01', '2025-11-15', NULL, 'borrowed', 0.00, NULL),
(17, 2, 2, '2025-11-03', '2025-11-17', NULL, 'borrowed', 0.00, NULL),
(18, 3, 3, '2025-11-05', '2025-11-19', NULL, 'borrowed', 0.00, NULL),
(19, 4, 2, '2025-11-07', '2025-11-21', NULL, 'borrowed', 0.00, NULL),
(20, 5, 3, '2025-11-09', '2025-11-23', NULL, 'borrowed', 0.00, NULL),
(21, 6, 2, '2025-11-11', '2025-11-25', NULL, 'borrowed', 0.00, NULL),
(22, 7, 3, '2025-11-13', '2025-11-27', NULL, 'borrowed', 0.00, NULL),
(23, 8, 2, '2025-11-15', '2025-11-29', NULL, 'borrowed', 0.00, NULL),
(24, 9, 3, '2025-11-17', '2025-12-01', NULL, 'borrowed', 0.00, NULL),
(25, 10, 2, '2025-11-19', '2025-12-03', NULL, 'borrowed', 0.00, NULL);

-- Historical loans for new members (October 2025 - returned) - Using book IDs 11-20
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(16, 11, 2, '2025-10-05', '2025-10-19', '2025-10-18', 'returned', 0.00, NULL),
(17, 12, 2, '2025-10-08', '2025-10-22', '2025-10-21', 'returned', 0.00, NULL),
(18, 13, 3, '2025-10-10', '2025-10-24', '2025-10-23', 'returned', 0.00, NULL),
(19, 14, 2, '2025-10-12', '2025-10-26', '2025-10-25', 'returned', 0.00, NULL),
(20, 15, 3, '2025-10-15', '2025-10-29', '2025-10-28', 'returned', 0.00, NULL),
(21, 16, 2, '2025-10-18', '2025-11-01', '2025-10-31', 'returned', 0.00, NULL),
(22, 17, 3, '2025-10-20', '2025-11-03', '2025-11-02', 'returned', 0.00, NULL),
(23, 18, 2, '2025-10-22', '2025-11-05', '2025-11-04', 'returned', 0.00, NULL),
(24, 19, 3, '2025-10-25', '2025-11-08', '2025-11-07', 'returned', 0.00, NULL),
(25, 20, 2, '2025-10-28', '2025-11-11', '2025-11-10', 'returned', 0.00, NULL);

-- ================================================================
-- ADDITIONAL LOANS FOR MEMBERS 26-50
-- NOTE: Members 26-50 must be inserted first (see beginning of file)
-- ================================================================

-- Currently borrowed books for members 26-50 (November 2025)
-- These loans reference members 26-50 which should exist from the INSERT at the beginning
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(26, 1, 2, '2025-11-02', '2025-11-16', NULL, 'borrowed', 0.00, NULL),
(27, 2, 2, '2025-11-04', '2025-11-18', NULL, 'borrowed', 0.00, NULL),
(28, 3, 3, '2025-11-06', '2025-11-20', NULL, 'borrowed', 0.00, NULL),
(29, 4, 2, '2025-11-08', '2025-11-22', NULL, 'borrowed', 0.00, NULL),
(30, 5, 3, '2025-11-10', '2025-11-24', NULL, 'borrowed', 0.00, NULL),
(31, 6, 2, '2025-11-12', '2025-11-26', NULL, 'borrowed', 0.00, NULL),
(32, 7, 3, '2025-11-14', '2025-11-28', NULL, 'borrowed', 0.00, NULL),
(33, 8, 2, '2025-11-16', '2025-11-30', NULL, 'borrowed', 0.00, NULL),
(34, 9, 3, '2025-11-18', '2025-12-02', NULL, 'borrowed', 0.00, NULL),
(35, 10, 2, '2025-11-20', '2025-12-04', NULL, 'borrowed', 0.00, NULL),
(36, 1, 2, '2025-11-22', '2025-12-06', NULL, 'borrowed', 0.00, NULL),
(37, 2, 3, '2025-11-24', '2025-12-08', NULL, 'borrowed', 0.00, NULL),
(38, 3, 2, '2025-11-26', '2025-12-10', NULL, 'borrowed', 0.00, NULL),
(39, 4, 3, '2025-11-28', '2025-12-12', NULL, 'borrowed', 0.00, NULL),
(40, 5, 2, '2025-11-29', '2025-12-13', NULL, 'borrowed', 0.00, NULL);

-- Historical returned loans for members 26-50 (September-October 2025)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(26, 11, 2, '2025-09-05', '2025-09-19', '2025-09-18', 'returned', 0.00, NULL),
(27, 12, 2, '2025-09-08', '2025-09-22', '2025-09-21', 'returned', 0.00, NULL),
(28, 13, 3, '2025-09-10', '2025-09-24', '2025-09-23', 'returned', 0.00, NULL),
(29, 14, 2, '2025-09-12', '2025-09-26', '2025-09-25', 'returned', 0.00, NULL),
(30, 15, 3, '2025-09-15', '2025-09-29', '2025-09-28', 'returned', 0.00, NULL),
(31, 16, 2, '2025-09-18', '2025-10-02', '2025-10-01', 'returned', 0.00, NULL),
(32, 17, 3, '2025-09-20', '2025-10-04', '2025-10-03', 'returned', 0.00, NULL),
(33, 18, 2, '2025-09-22', '2025-10-06', '2025-10-05', 'returned', 0.00, NULL),
(34, 19, 3, '2025-09-25', '2025-10-09', '2025-10-08', 'returned', 0.00, NULL),
(35, 20, 2, '2025-09-28', '2025-10-12', '2025-10-11', 'returned', 0.00, NULL),
(36, 11, 2, '2025-10-01', '2025-10-15', '2025-10-14', 'returned', 0.00, NULL),
(37, 12, 2, '2025-10-03', '2025-10-17', '2025-10-16', 'returned', 0.00, NULL),
(38, 13, 3, '2025-10-05', '2025-10-19', '2025-10-18', 'returned', 0.00, NULL),
(39, 14, 2, '2025-10-07', '2025-10-21', '2025-10-20', 'returned', 0.00, NULL),
(40, 15, 3, '2025-10-09', '2025-10-23', '2025-10-22', 'returned', 0.00, NULL),
(41, 16, 2, '2025-10-11', '2025-10-25', '2025-10-24', 'returned', 0.00, NULL),
(42, 17, 3, '2025-10-13', '2025-10-27', '2025-10-26', 'returned', 0.00, NULL),
(43, 18, 2, '2025-10-15', '2025-10-29', '2025-10-28', 'returned', 0.00, NULL),
(44, 19, 3, '2025-10-17', '2025-10-31', '2025-10-30', 'returned', 0.00, NULL),
(45, 20, 2, '2025-10-19', '2025-11-02', '2025-11-01', 'returned', 0.00, NULL),
(46, 1, 2, '2025-10-21', '2025-11-04', '2025-11-03', 'returned', 0.00, NULL),
(47, 2, 3, '2025-10-23', '2025-11-06', '2025-11-05', 'returned', 0.00, NULL),
(48, 3, 2, '2025-10-25', '2025-11-08', '2025-11-07', 'returned', 0.00, NULL),
(49, 4, 3, '2025-10-27', '2025-11-10', '2025-11-09', 'returned', 0.00, NULL),
(50, 5, 2, '2025-10-29', '2025-11-12', '2025-11-11', 'returned', 0.00, NULL);

-- Additional historical loans for members 26-50 (August 2025)
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) VALUES
(26, 6, 2, '2025-08-05', '2025-08-19', '2025-08-18', 'returned', 0.00, NULL),
(27, 7, 2, '2025-08-08', '2025-08-22', '2025-08-21', 'returned', 0.00, NULL),
(28, 8, 3, '2025-08-10', '2025-08-24', '2025-08-23', 'returned', 0.00, NULL),
(29, 9, 2, '2025-08-12', '2025-08-26', '2025-08-25', 'returned', 0.00, NULL),
(30, 10, 3, '2025-08-15', '2025-08-29', '2025-08-28', 'returned', 0.00, NULL),
(31, 11, 2, '2025-08-18', '2025-09-01', '2025-08-31', 'returned', 0.00, NULL),
(32, 12, 3, '2025-08-20', '2025-09-03', '2025-09-02', 'returned', 0.00, NULL),
(33, 13, 2, '2025-08-22', '2025-09-05', '2025-09-04', 'returned', 0.00, NULL),
(34, 14, 3, '2025-08-25', '2025-09-08', '2025-09-07', 'returned', 0.00, NULL),
(35, 15, 2, '2025-08-28', '2025-09-11', '2025-09-10', 'returned', 0.00, NULL);

-- ================================================================
-- RESERVATIONS (if reservations table exists)
-- NOTE: Insert AFTER members are created to avoid foreign key errors
-- ================================================================

-- Note: Only insert if table exists. Check first in phpMyAdmin.
-- Note: reservations table does NOT have a 'notes' column, so we remove it from INSERT
-- Note: Using book_id 1-20 which are guaranteed to exist from library_db.sql
INSERT INTO reservations (member_id, book_id, reservation_date, expiry_date, status) VALUES
-- Pending reservations (using book IDs 1-10) - Members 1-10
(1, 1, '2025-11-25', '2025-12-09', 'pending'),
(2, 2, '2025-11-26', '2025-12-10', 'pending'),
(3, 3, '2025-11-27', '2025-12-11', 'pending'),
(4, 4, '2025-11-28', '2025-12-12', 'pending'),
(5, 5, '2025-11-29', '2025-12-13', 'pending'),
(6, 6, '2025-11-20', '2025-12-04', 'pending'),
(7, 7, '2025-11-21', '2025-12-05', 'pending'),
(8, 8, '2025-11-22', '2025-12-06', 'pending'),
(9, 9, '2025-11-23', '2025-12-07', 'pending'),
(10, 10, '2025-11-24', '2025-12-08', 'pending'),
-- Confirmed reservations (using book IDs 11-15) - Members 1-5
(1, 11, '2025-10-15', '2025-10-29', 'confirmed'),
(2, 12, '2025-10-18', '2025-11-01', 'confirmed'),
(3, 13, '2025-10-20', '2025-11-03', 'confirmed'),
(4, 14, '2025-10-22', '2025-11-05', 'confirmed'),
(5, 15, '2025-10-25', '2025-11-08', 'confirmed'),
-- Cancelled reservations (using book IDs 16-20) - Members 6-10
(6, 16, '2025-09-10', '2025-09-24', 'cancelled'),
(7, 17, '2025-09-15', '2025-09-29', 'cancelled'),
(8, 18, '2025-09-20', '2025-10-04', 'cancelled'),
(9, 19, '2025-09-25', '2025-10-09', 'cancelled'),
(10, 20, '2025-09-30', '2025-10-14', 'cancelled'),
-- Additional reservations for members 11-25 (pending) - Members 11-25 exist from original + new
(11, 1, '2025-11-15', '2025-11-29', 'pending'),
(12, 2, '2025-11-16', '2025-11-30', 'pending'),
(13, 3, '2025-11-17', '2025-12-01', 'pending'),
(14, 4, '2025-11-18', '2025-12-02', 'pending'),
(15, 5, '2025-11-19', '2025-12-03', 'pending'),
(16, 6, '2025-11-20', '2025-12-04', 'pending'),
(17, 7, '2025-11-21', '2025-12-05', 'pending'),
(18, 8, '2025-11-22', '2025-12-06', 'pending'),
(19, 9, '2025-11-23', '2025-12-07', 'pending'),
(20, 10, '2025-11-24', '2025-12-08', 'pending'),
(21, 11, '2025-11-25', '2025-12-09', 'pending'),
(22, 12, '2025-11-26', '2025-12-10', 'pending'),
(23, 13, '2025-11-27', '2025-12-11', 'pending'),
(24, 14, '2025-11-28', '2025-12-12', 'pending'),
(25, 15, '2025-11-29', '2025-12-13', 'pending'),
-- Additional confirmed reservations for members 26-35 - Members 26-35 exist from new members
(26, 1, '2025-10-20', '2025-11-03', 'confirmed'),
(27, 2, '2025-10-22', '2025-11-05', 'confirmed'),
(28, 3, '2025-10-24', '2025-11-07', 'confirmed'),
(29, 4, '2025-10-26', '2025-11-09', 'confirmed'),
(30, 5, '2025-10-28', '2025-11-11', 'confirmed'),
(31, 6, '2025-10-30', '2025-11-13', 'confirmed'),
(32, 7, '2025-11-01', '2025-11-15', 'confirmed'),
(33, 8, '2025-11-03', '2025-11-17', 'confirmed'),
(34, 9, '2025-11-05', '2025-11-19', 'confirmed'),
(35, 10, '2025-11-07', '2025-11-21', 'confirmed');

