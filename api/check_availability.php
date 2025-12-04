<?php
/**
 * Check Book Availability
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

header('Content-Type: application/json');

$bookId = $_POST['book_id'] ?? null;

if (!$bookId) {
    echo json_encode(['error' => 'Book ID is required']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->prepare("SELECT book_id, title, available_quantity FROM books WHERE book_id = :id");
    $stmt->bindParam(':id', $bookId);
    $stmt->execute();
    
    $book = $stmt->fetch();
    
    if ($book) {
        echo json_encode([
            'success' => true,
            'book_id' => $book['book_id'],
            'title' => $book['title'],
            'available_quantity' => $book['available_quantity']
        ]);
    } else {
        echo json_encode(['error' => 'Book not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>



