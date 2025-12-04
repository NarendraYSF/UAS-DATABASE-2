<?php
/**
 * Book Delete
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$bookId = $_GET['id'] ?? null;

if (!$bookId) {
    setFlashMessage('danger', 'Book ID is required.');
    header('Location: books.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if book has active loans
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM loans WHERE book_id = :id AND status IN ('borrowed', 'overdue')");
    $stmt->bindParam(':id', $bookId);
    $stmt->execute();
    $activeLoans = $stmt->fetch()['count'];
    
    if ($activeLoans > 0) {
        setFlashMessage('danger', 'Cannot delete book with active loans. Please wait for all books to be returned.');
    } else {
        // Delete book
        $stmt = $conn->prepare("DELETE FROM books WHERE book_id = :id");
        $stmt->bindParam(':id', $bookId);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Book deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete book.');
        }
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: books.php');
exit();
?>



