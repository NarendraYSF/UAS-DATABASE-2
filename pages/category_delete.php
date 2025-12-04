<?php
/**
 * Category Delete
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$categoryId = $_GET['id'] ?? null;

if (!$categoryId) {
    setFlashMessage('danger', 'Category ID is required.');
    header('Location: categories.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if category has books
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM books WHERE category_id = :id");
    $stmt->bindParam(':id', $categoryId);
    $stmt->execute();
    $bookCount = $stmt->fetch()['count'];
    
    if ($bookCount > 0) {
        setFlashMessage('warning', 'Category has ' . $bookCount . ' books. Please reassign or delete books first.');
    } else {
        // Delete category
        $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = :id");
        $stmt->bindParam(':id', $categoryId);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Category deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete category.');
        }
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: categories.php');
exit();
?>



