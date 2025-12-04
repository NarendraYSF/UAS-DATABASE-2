-- ================================================================
-- ADD LOANS FOR MEMBERS 16-50 (Using Dynamic Member IDs)
-- This script uses subqueries to get member_id from member_code
-- Run this AFTER insert_members_only.sql
-- ================================================================

-- ================================================================
-- LOANS FOR MEMBERS 16-25 (November 2025 - Currently Borrowed)
-- ================================================================
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) 
SELECT m.member_id, 1, 2, '2025-11-01', '2025-11-15', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM016'
UNION ALL SELECT m.member_id, 2, 2, '2025-11-03', '2025-11-17', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM017'
UNION ALL SELECT m.member_id, 3, 3, '2025-11-05', '2025-11-19', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM018'
UNION ALL SELECT m.member_id, 4, 2, '2025-11-07', '2025-11-21', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM019'
UNION ALL SELECT m.member_id, 5, 3, '2025-11-09', '2025-11-23', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM020'
UNION ALL SELECT m.member_id, 6, 2, '2025-11-11', '2025-11-25', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM021'
UNION ALL SELECT m.member_id, 7, 3, '2025-11-13', '2025-11-27', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM022'
UNION ALL SELECT m.member_id, 8, 2, '2025-11-15', '2025-11-29', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM023'
UNION ALL SELECT m.member_id, 9, 3, '2025-11-17', '2025-12-01', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM024'
UNION ALL SELECT m.member_id, 10, 2, '2025-11-19', '2025-12-03', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM025';

-- ================================================================
-- HISTORICAL LOANS FOR MEMBERS 16-25 (October 2025 - Returned)
-- ================================================================
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) 
SELECT m.member_id, 11, 2, '2025-10-05', '2025-10-19', '2025-10-18', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM016'
UNION ALL SELECT m.member_id, 12, 2, '2025-10-08', '2025-10-22', '2025-10-21', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM017'
UNION ALL SELECT m.member_id, 13, 3, '2025-10-10', '2025-10-24', '2025-10-23', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM018'
UNION ALL SELECT m.member_id, 14, 2, '2025-10-12', '2025-10-26', '2025-10-25', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM019'
UNION ALL SELECT m.member_id, 15, 3, '2025-10-15', '2025-10-29', '2025-10-28', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM020'
UNION ALL SELECT m.member_id, 16, 2, '2025-10-18', '2025-11-01', '2025-10-31', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM021'
UNION ALL SELECT m.member_id, 17, 3, '2025-10-20', '2025-11-03', '2025-11-02', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM022'
UNION ALL SELECT m.member_id, 18, 2, '2025-10-22', '2025-11-05', '2025-11-04', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM023'
UNION ALL SELECT m.member_id, 19, 3, '2025-10-25', '2025-11-08', '2025-11-07', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM024'
UNION ALL SELECT m.member_id, 20, 2, '2025-10-28', '2025-11-11', '2025-11-10', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM025';

-- ================================================================
-- LOANS FOR MEMBERS 26-50 (November 2025 - Currently Borrowed)
-- ================================================================
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) 
SELECT m.member_id, 1, 2, '2025-11-02', '2025-11-16', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM026'
UNION ALL SELECT m.member_id, 2, 2, '2025-11-04', '2025-11-18', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM027'
UNION ALL SELECT m.member_id, 3, 3, '2025-11-06', '2025-11-20', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM028'
UNION ALL SELECT m.member_id, 4, 2, '2025-11-08', '2025-11-22', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM029'
UNION ALL SELECT m.member_id, 5, 3, '2025-11-10', '2025-11-24', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM030'
UNION ALL SELECT m.member_id, 6, 2, '2025-11-12', '2025-11-26', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM031'
UNION ALL SELECT m.member_id, 7, 3, '2025-11-14', '2025-11-28', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM032'
UNION ALL SELECT m.member_id, 8, 2, '2025-11-16', '2025-11-30', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM033'
UNION ALL SELECT m.member_id, 9, 3, '2025-11-18', '2025-12-02', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM034'
UNION ALL SELECT m.member_id, 10, 2, '2025-11-20', '2025-12-04', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM035'
UNION ALL SELECT m.member_id, 1, 2, '2025-11-22', '2025-12-06', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM036'
UNION ALL SELECT m.member_id, 2, 3, '2025-11-24', '2025-12-08', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM037'
UNION ALL SELECT m.member_id, 3, 2, '2025-11-26', '2025-12-10', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM038'
UNION ALL SELECT m.member_id, 4, 3, '2025-11-28', '2025-12-12', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM039'
UNION ALL SELECT m.member_id, 5, 2, '2025-11-29', '2025-12-13', NULL, 'borrowed', 0.00, NULL FROM members m WHERE m.member_code = 'MEM040';

-- ================================================================
-- HISTORICAL LOANS FOR MEMBERS 26-50 (September-October 2025)
-- ================================================================
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) 
SELECT m.member_id, 11, 2, '2025-09-05', '2025-09-19', '2025-09-18', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM026'
UNION ALL SELECT m.member_id, 12, 2, '2025-09-08', '2025-09-22', '2025-09-21', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM027'
UNION ALL SELECT m.member_id, 13, 3, '2025-09-10', '2025-09-24', '2025-09-23', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM028'
UNION ALL SELECT m.member_id, 14, 2, '2025-09-12', '2025-09-26', '2025-09-25', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM029'
UNION ALL SELECT m.member_id, 15, 3, '2025-09-15', '2025-09-29', '2025-09-28', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM030'
UNION ALL SELECT m.member_id, 16, 2, '2025-09-18', '2025-10-02', '2025-10-01', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM031'
UNION ALL SELECT m.member_id, 17, 3, '2025-09-20', '2025-10-04', '2025-10-03', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM032'
UNION ALL SELECT m.member_id, 18, 2, '2025-09-22', '2025-10-06', '2025-10-05', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM033'
UNION ALL SELECT m.member_id, 19, 3, '2025-09-25', '2025-10-09', '2025-10-08', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM034'
UNION ALL SELECT m.member_id, 20, 2, '2025-09-28', '2025-10-12', '2025-10-11', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM035'
UNION ALL SELECT m.member_id, 11, 2, '2025-10-01', '2025-10-15', '2025-10-14', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM036'
UNION ALL SELECT m.member_id, 12, 2, '2025-10-03', '2025-10-17', '2025-10-16', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM037'
UNION ALL SELECT m.member_id, 13, 3, '2025-10-05', '2025-10-19', '2025-10-18', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM038'
UNION ALL SELECT m.member_id, 14, 2, '2025-10-07', '2025-10-21', '2025-10-20', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM039'
UNION ALL SELECT m.member_id, 15, 3, '2025-10-09', '2025-10-23', '2025-10-22', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM040'
UNION ALL SELECT m.member_id, 16, 2, '2025-10-11', '2025-10-25', '2025-10-24', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM041'
UNION ALL SELECT m.member_id, 17, 3, '2025-10-13', '2025-10-27', '2025-10-26', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM042'
UNION ALL SELECT m.member_id, 18, 2, '2025-10-15', '2025-10-29', '2025-10-28', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM043'
UNION ALL SELECT m.member_id, 19, 3, '2025-10-17', '2025-10-31', '2025-10-30', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM044'
UNION ALL SELECT m.member_id, 20, 2, '2025-10-19', '2025-11-02', '2025-11-01', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM045'
UNION ALL SELECT m.member_id, 1, 2, '2025-10-21', '2025-11-04', '2025-11-03', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM046'
UNION ALL SELECT m.member_id, 2, 3, '2025-10-23', '2025-11-06', '2025-11-05', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM047'
UNION ALL SELECT m.member_id, 3, 2, '2025-10-25', '2025-11-08', '2025-11-07', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM048'
UNION ALL SELECT m.member_id, 4, 3, '2025-10-27', '2025-11-10', '2025-11-09', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM049'
UNION ALL SELECT m.member_id, 5, 2, '2025-10-29', '2025-11-12', '2025-11-11', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM050';

-- ================================================================
-- ADDITIONAL HISTORICAL LOANS FOR MEMBERS 26-50 (August 2025)
-- ================================================================
INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, return_date, status, fine_amount, notes) 
SELECT m.member_id, 6, 2, '2025-08-05', '2025-08-19', '2025-08-18', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM026'
UNION ALL SELECT m.member_id, 7, 2, '2025-08-08', '2025-08-22', '2025-08-21', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM027'
UNION ALL SELECT m.member_id, 8, 3, '2025-08-10', '2025-08-24', '2025-08-23', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM028'
UNION ALL SELECT m.member_id, 9, 2, '2025-08-12', '2025-08-26', '2025-08-25', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM029'
UNION ALL SELECT m.member_id, 10, 3, '2025-08-15', '2025-08-29', '2025-08-28', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM030'
UNION ALL SELECT m.member_id, 11, 2, '2025-08-18', '2025-09-01', '2025-08-31', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM031'
UNION ALL SELECT m.member_id, 12, 3, '2025-08-20', '2025-09-03', '2025-09-02', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM032'
UNION ALL SELECT m.member_id, 13, 2, '2025-08-22', '2025-09-05', '2025-09-04', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM033'
UNION ALL SELECT m.member_id, 14, 3, '2025-08-25', '2025-09-08', '2025-09-07', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM034'
UNION ALL SELECT m.member_id, 15, 2, '2025-08-28', '2025-09-11', '2025-09-10', 'returned', 0.00, NULL FROM members m WHERE m.member_code = 'MEM035';

