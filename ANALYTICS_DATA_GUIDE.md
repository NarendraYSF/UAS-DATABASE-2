# Add Analytics Data Guide

## Overview
This guide helps you add extensive historical data to make your Analytics & Reports page look very busy and active, showing a thriving library with lots of activity.

## What Data is Added

The `database/add_analytics_data.sql` file adds:

### 1. **Historical Loan Records** (100+ loans)
   - **January - August 2025**: 10-12 returned loans per month
   - **November 2025**: 10 additional currently borrowed books
   - **October 2025**: 5 overdue books with fines
   - **Total**: ~100+ loan records spanning 8 months

### 2. **Fine Payments** (30+ payments)
   - Payments from January - November 2025
   - Various payment methods (cash, bank_transfer)
   - Different amounts (5,000 - 75,000 IDR)
   - Shows realistic payment patterns

### 3. **Reservations** (25 reservations)
   - 10 pending reservations (current)
   - 5 fulfilled reservations (completed)
   - 10 cancelled reservations (historical)

### 4. **Additional Active Members** (10 new members)
   - Members 16-25 with realistic data
   - All set to 'active' status
   - Join dates from January - March 2025

### 5. **Additional Loans for New Members**
   - 10 currently borrowed books
   - 10 historical returned loans

## Prerequisites

Before running this script, make sure you have:

1. ✅ **Imported `library_db.sql`** - Core database structure
2. ✅ **Imported `add_more_books.sql`** (optional but recommended) - More books = more realistic
3. ✅ **Imported `advanced_features.sql`** (optional) - For fine_payments and reservations tables

## How to Import

### Step 1: Check Table Existence

If you want to use fine_payments and reservations, first check if these tables exist:

```sql
SHOW TABLES LIKE 'fine_payments';
SHOW TABLES LIKE 'reservations';
```

### Step 2: Import the Data

1. Open **phpMyAdmin**
2. Select your `library_db` database
3. Click on the **SQL** tab
4. Copy and paste the entire contents of `database/add_analytics_data.sql`
5. Click **Go** to execute

### Step 3: Handle Errors (if any)

If you get errors about missing tables (`fine_payments` or `reservations`):

**Option A**: Import `advanced_features.sql` first, then re-run `add_analytics_data.sql`

**Option B**: Comment out the sections for fine_payments and reservations in the SQL file:
- Find `-- FINE PAYMENTS` section and comment it out
- Find `-- RESERVATIONS` section and comment it out

If you get errors about missing book_ids:
- Make sure you've imported `add_more_books.sql` first
- Or adjust the book_id references in the SQL file to match your existing books (1-20)

## What You'll See After Import

### Analytics Dashboard Will Show:

✅ **Monthly Loan Trends**: 
   - Data for 8+ months (January - November 2025)
   - Clear trend lines showing library activity
   - Peak months and slow months

✅ **Category Performance**:
   - All categories with loan statistics
   - Shows which categories are most popular

✅ **Top 10 Most Active Members**:
   - Members with 5-10+ loans each
   - Shows borrowing patterns

✅ **Top 10 Most Popular Books**:
   - Books borrowed multiple times
   - Shows reader preferences

✅ **Financial Data** (if fine_payments table exists):
   - Monthly revenue from fines
   - Payment trends
   - Total collected fines

✅ **Reservation Statistics** (if reservations table exists):
   - Pending reservations count
   - Reservation trends

## Statistics After Import

- **Total Loans**: ~150+ loan records
- **Active Borrowers**: 25+ members
- **Currently Borrowed**: 20+ books
- **Overdue Books**: 8+ books
- **Fine Payments**: 30+ payment records
- **Reservations**: 25+ reservation records
- **Monthly Activity**: 10-15 loans per month

## Verification Queries

After importing, verify the data:

```sql
-- Check total loans
SELECT COUNT(*) as total_loans FROM loans;

-- Check loans by month
SELECT DATE_FORMAT(loan_date, '%Y-%m') as month, COUNT(*) as count
FROM loans
GROUP BY DATE_FORMAT(loan_date, '%Y-%m')
ORDER BY month;

-- Check active borrowers
SELECT COUNT(DISTINCT member_id) as active_borrowers
FROM loans
WHERE status = 'borrowed';

-- Check fine payments (if table exists)
SELECT COUNT(*) as total_payments, SUM(amount) as total_revenue
FROM fine_payments;

-- Check reservations (if table exists)
SELECT status, COUNT(*) as count
FROM reservations
GROUP BY status;
```

## Notes

- All dates are set to 2025 to match your current date (November 29, 2025)
- Loan dates are distributed across months to show trends
- Fine amounts are realistic (5,000 - 75,000 IDR)
- Member data is diverse and realistic
- Book IDs reference books 1-70 (adjust if needed)

## Troubleshooting

**Error: "Table 'fine_payments' doesn't exist"**
- Solution: Import `advanced_features.sql` first, or comment out the fine_payments section

**Error: "Table 'reservations' doesn't exist"**
- Solution: Import `advanced_features.sql` first, or comment out the reservations section

**Error: "Foreign key constraint fails"**
- Solution: Make sure you've imported `library_db.sql` first to create the base tables

**Error: "Book ID doesn't exist"**
- Solution: Import `add_more_books.sql` first to add more books, or adjust book_id references

Enjoy your busy, active library! 📚📊

