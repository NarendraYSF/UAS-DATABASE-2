<?php
/**
 * Test script to verify analytics data availability
 * This script checks if there's data in the database for analytics queries
 */

require_once 'config/database.php';

try {
    $conn = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET", $DB_USER, $DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Analytics Data Verification</h2>";
    echo "<style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .success { color: green; }
        .warning { color: orange; }
        .error { color: red; }
    </style>";
    
    // Check loans table
    echo "<h3>1. Loans Table</h3>";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM loans");
    $loanCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p class='" . ($loanCount > 0 ? 'success' : 'warning') . "'>Total Loans: <strong>$loanCount</strong></p>";
    
    if ($loanCount > 0) {
        $stmt = $conn->query("SELECT * FROM loans LIMIT 5");
        $loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<table><tr><th>Loan ID</th><th>Member ID</th><th>Book ID</th><th>Loan Date</th><th>Status</th></tr>";
        foreach ($loans as $loan) {
            echo "<tr>";
            echo "<td>" . $loan['loan_id'] . "</td>";
            echo "<td>" . $loan['member_id'] . "</td>";
            echo "<td>" . $loan['book_id'] . "</td>";
            echo "<td>" . $loan['loan_date'] . "</td>";
            echo "<td>" . $loan['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check monthly trends query
    echo "<h3>2. Monthly Loan Trends Query</h3>";
    $stmt = $conn->query("
        SELECT 
            DATE_FORMAT(loan_date, '%Y-%m') as month,
            DATE_FORMAT(loan_date, '%b %Y') as month_name,
            COUNT(*) as total_loans
        FROM loans
        GROUP BY DATE_FORMAT(loan_date, '%Y-%m')
        ORDER BY month
        LIMIT 12
    ");
    $monthlyTrends = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p class='" . (!empty($monthlyTrends) ? 'success' : 'warning') . "'>Monthly Trends Records: <strong>" . count($monthlyTrends) . "</strong></p>";
    if (!empty($monthlyTrends)) {
        echo "<table><tr><th>Month</th><th>Total Loans</th></tr>";
        foreach ($monthlyTrends as $trend) {
            echo "<tr><td>" . $trend['month_name'] . "</td><td>" . $trend['total_loans'] . "</td></tr>";
        }
        echo "</table>";
    }
    
    // Check category performance query
    echo "<h3>3. Category Performance Query</h3>";
    $stmt = $conn->query("
        SELECT 
            c.category_name,
            COUNT(DISTINCT b.book_id) as total_books,
            COUNT(l.loan_id) as total_loans
        FROM categories c
        LEFT JOIN books b ON c.category_id = b.category_id
        LEFT JOIN loans l ON b.book_id = l.book_id
        GROUP BY c.category_id, c.category_name
        ORDER BY total_loans DESC
    ");
    $categoryPerformance = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p class='" . (!empty($categoryPerformance) ? 'success' : 'warning') . "'>Category Performance Records: <strong>" . count($categoryPerformance) . "</strong></p>";
    if (!empty($categoryPerformance)) {
        echo "<table><tr><th>Category</th><th>Total Books</th><th>Total Loans</th></tr>";
        foreach ($categoryPerformance as $cat) {
            echo "<tr>";
            echo "<td>" . $cat['category_name'] . "</td>";
            echo "<td>" . $cat['total_books'] . "</td>";
            echo "<td>" . $cat['total_loans'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check top members query
    echo "<h3>4. Top Members Query</h3>";
    $stmt = $conn->query("
        SELECT 
            m.member_code,
            m.full_name,
            COUNT(l.loan_id) as total_loans
        FROM members m
        LEFT JOIN loans l ON m.member_id = l.member_id
        GROUP BY m.member_id, m.member_code, m.full_name
        HAVING total_loans > 0
        ORDER BY total_loans DESC
        LIMIT 10
    ");
    $topMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p class='" . (!empty($topMembers) ? 'success' : 'warning') . "'>Top Members Records: <strong>" . count($topMembers) . "</strong></p>";
    if (!empty($topMembers)) {
        echo "<table><tr><th>Member Code</th><th>Full Name</th><th>Total Loans</th></tr>";
        foreach ($topMembers as $member) {
            echo "<tr>";
            echo "<td>" . $member['member_code'] . "</td>";
            echo "<td>" . $member['full_name'] . "</td>";
            echo "<td>" . $member['total_loans'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check popular books query
    echo "<h3>5. Popular Books Query</h3>";
    $stmt = $conn->query("
        SELECT 
            b.title,
            b.author,
            COUNT(l.loan_id) as times_borrowed
        FROM books b
        INNER JOIN categories c ON b.category_id = c.category_id
        LEFT JOIN loans l ON b.book_id = l.book_id
        GROUP BY b.book_id, b.title, b.author
        HAVING times_borrowed > 0
        ORDER BY times_borrowed DESC
        LIMIT 10
    ");
    $popularBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p class='" . (!empty($popularBooks) ? 'success' : 'warning') . "'>Popular Books Records: <strong>" . count($popularBooks) . "</strong></p>";
    if (!empty($popularBooks)) {
        echo "<table><tr><th>Title</th><th>Author</th><th>Times Borrowed</th></tr>";
        foreach ($popularBooks as $book) {
            echo "<tr>";
            echo "<td>" . $book['title'] . "</td>";
            echo "<td>" . $book['author'] . "</td>";
            echo "<td>" . $book['times_borrowed'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Summary
    echo "<h3>Summary</h3>";
    echo "<p>";
    if ($loanCount == 0) {
        echo "<span class='error'><strong>⚠️ No loans found in database!</strong></span><br>";
        echo "To fix this, you need to create some loan records. Go to the Loans page and create a new loan.";
    } else {
        echo "<span class='success'>✓ Loans data exists</span><br>";
    }
    if (empty($monthlyTrends)) {
        echo "<span class='warning'>⚠️ No monthly trends data</span><br>";
    } else {
        echo "<span class='success'>✓ Monthly trends data exists</span><br>";
    }
    if (empty($topMembers)) {
        echo "<span class='warning'>⚠️ No active members found</span><br>";
    } else {
        echo "<span class='success'>✓ Top members data exists</span><br>";
    }
    if (empty($popularBooks)) {
        echo "<span class='warning'>⚠️ No popular books found</span><br>";
    } else {
        echo "<span class='success'>✓ Popular books data exists</span><br>";
    }
    echo "</p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>Database Error: " . $e->getMessage() . "</p>";
}
?>

