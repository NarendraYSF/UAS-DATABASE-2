<?php
/**
 * Category Save (Add/Edit)
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categories.php');
    exit();
}

$categoryId = $_POST['category_id'] ?? null;
$categoryName = trim($_POST['category_name']);
$description = trim($_POST['description']);

try {
    $db = new Database();
    $conn = $db->connect();
    
    if ($categoryId) {
        // Update existing category
        $stmt = $conn->prepare("
            UPDATE categories SET 
                category_name = :category_name,
                description = :description
            WHERE category_id = :id
        ");
        $stmt->bindParam(':id', $categoryId);
        $message = 'Category updated successfully!';
    } else {
        // Insert new category
        $stmt = $conn->prepare("
            INSERT INTO categories (category_name, description)
            VALUES (:category_name, :description)
        ");
        $message = 'Category added successfully!';
    }
    
    $stmt->bindParam(':category_name', $categoryName);
    $stmt->bindParam(':description', $description);
    
    if ($stmt->execute()) {
        setFlashMessage('success', $message);
    } else {
        setFlashMessage('danger', 'Failed to save category.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: categories.php');
exit();
?>



