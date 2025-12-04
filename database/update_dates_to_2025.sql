-- ================================================================
-- UPDATE DATES TO 2025
-- Run this script to update existing loan dates to 2025
-- This adjusts dates by adding 1 year (from 2024 to 2025)
-- ================================================================

-- Update returned loans (add 1 year to dates)
UPDATE loans 
SET 
    loan_date = DATE_ADD(loan_date, INTERVAL 1 YEAR),
    due_date = DATE_ADD(due_date, INTERVAL 1 YEAR),
    return_date = DATE_ADD(return_date, INTERVAL 1 YEAR)
WHERE 
    loan_date < '2025-01-01' 
    AND return_date IS NOT NULL;

-- Update currently borrowed loans (add 1 year to dates)
UPDATE loans 
SET 
    loan_date = DATE_ADD(loan_date, INTERVAL 1 YEAR),
    due_date = DATE_ADD(due_date, INTERVAL 1 YEAR)
WHERE 
    loan_date < '2025-01-01' 
    AND return_date IS NULL 
    AND status IN ('borrowed', 'overdue');

-- Update overdue loans (add 1 year to dates)
UPDATE loans 
SET 
    loan_date = DATE_ADD(loan_date, INTERVAL 1 YEAR),
    due_date = DATE_ADD(due_date, INTERVAL 1 YEAR)
WHERE 
    loan_date < '2025-01-01' 
    AND status = 'overdue';

-- Verify the updates
SELECT 
    'Returned Loans' as loan_type,
    COUNT(*) as count,
    MIN(loan_date) as earliest_date,
    MAX(loan_date) as latest_date
FROM loans 
WHERE return_date IS NOT NULL
UNION ALL
SELECT 
    'Active Loans' as loan_type,
    COUNT(*) as count,
    MIN(loan_date) as earliest_date,
    MAX(loan_date) as latest_date
FROM loans 
WHERE return_date IS NULL AND status = 'borrowed'
UNION ALL
SELECT 
    'Overdue Loans' as loan_type,
    COUNT(*) as count,
    MIN(loan_date) as earliest_date,
    MAX(loan_date) as latest_date
FROM loans 
WHERE status = 'overdue';

