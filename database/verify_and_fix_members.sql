-- ================================================================
-- VERIFY AND FIX MEMBERS 26-50
-- Run this to check and fix member issues
-- ================================================================

-- Step 1: Check if members with codes MEM016-MEM050 exist
SELECT member_id, member_code, full_name 
FROM members 
WHERE member_code BETWEEN 'MEM016' AND 'MEM050' 
ORDER BY member_code;

-- Step 2: Check current max member_id
SELECT MAX(member_id) as max_member_id, COUNT(*) as total_members
FROM members;

-- Step 3: Check what member_ids exist
SELECT member_id, member_code, full_name 
FROM members 
ORDER BY member_id;

-- ================================================================
-- IF MEMBERS 26-50 DON'T EXIST, RUN THIS:
-- ================================================================

-- Insert members 16-50 (will create member_id automatically)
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

-- Step 4: After inserting, check the actual member_ids that were created
SELECT member_id, member_code, full_name 
FROM members 
WHERE member_code BETWEEN 'MEM016' AND 'MEM050' 
ORDER BY member_id;

