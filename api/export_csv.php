<?php
/**
 * Export Data to CSV
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$type = $_GET['type'] ?? '';

if (empty($type)) {
    die('Export type is required');
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    $filename = '';
    $headers = [];
    $data = [];
    
    switch ($type) {
        case 'members':
            $filename = 'members_' . date('Ymd_His') . '.csv';
            $headers = ['Member Code', 'Full Name', 'Email', 'Phone', 'Join Date', 'Expiry Date', 'Status'];
            
            $stmt = $conn->query("SELECT member_code, full_name, email, phone, join_date, expiry_date, status FROM members ORDER BY member_code");
            $data = $stmt->fetchAll(PDO::FETCH_NUM);
            break;
            
        case 'books':
            $filename = 'books_' . date('Ymd_His') . '.csv';
            $headers = ['ISBN', 'Title', 'Author', 'Publisher', 'Year', 'Category', 'Quantity', 'Available', 'Location'];
            
            $stmt = $conn->query("
                SELECT b.isbn, b.title, b.author, b.publisher, b.publication_year, 
                       c.category_name, b.quantity, b.available_quantity, b.location
                FROM books b
                INNER JOIN categories c ON b.category_id = c.category_id
                ORDER BY b.title
            ");
            $data = $stmt->fetchAll(PDO::FETCH_NUM);
            break;
            
        case 'categories':
            $filename = 'categories_' . date('Ymd_His') . '.csv';
            $headers = ['Category Name', 'Description', 'Total Books'];
            
            $stmt = $conn->query("
                SELECT c.category_name, c.description, COUNT(b.book_id) as book_count
                FROM categories c
                LEFT JOIN books b ON c.category_id = b.category_id
                GROUP BY c.category_id
                ORDER BY c.category_name
            ");
            $data = $stmt->fetchAll(PDO::FETCH_NUM);
            break;
            
        case 'loans':
            $filename = 'loans_' . date('Ymd_His') . '.csv';
            $headers = ['Member Code', 'Member Name', 'Book Title', 'ISBN', 'Loan Date', 'Due Date', 'Return Date', 'Status', 'Fine Amount'];
            
            $stmt = $conn->query("
                SELECT m.member_code, m.full_name, b.title, b.isbn, 
                       l.loan_date, l.due_date, l.return_date, l.status, l.fine_amount
                FROM loans l
                INNER JOIN members m ON l.member_id = m.member_id
                INNER JOIN books b ON l.book_id = b.book_id
                ORDER BY l.loan_date DESC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_NUM);
            break;
            
        default:
            die('Invalid export type');
    }
    
    // Set headers for download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Write headers
    fputcsv($output, $headers);
    
    // Write data
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
    
} catch (PDOException $e) {
    die('Error: ' . $e->getMessage());
}
?>



