<?php
/**
 * Create New Loan
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loans.php');
    exit();
}

$memberId = $_POST['member_id'];
$bookId = $_POST['book_id'];
$userId = $_SESSION['user_id'];
$loanDate = $_POST['loan_date'];
$dueDate = $_POST['due_date'];
$notes = trim($_POST['notes'] ?? '');

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check member status
    $stmt = $conn->prepare("SELECT status FROM members WHERE member_id = :id");
    $stmt->bindParam(':id', $memberId);
    $stmt->execute();
    $member = $stmt->fetch();
    
    if (!$member || $member['status'] !== 'active') {
        setFlashMessage('danger', 'Member is not active. Cannot create loan.');
        header('Location: loans.php');
        exit();
    }
    
    // Check book availability
    $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE book_id = :id");
    $stmt->bindParam(':id', $bookId);
    $stmt->execute();
    $book = $stmt->fetch();
    
    if (!$book || $book['available_quantity'] <= 0) {
        setFlashMessage('danger', 'Book is not available for borrowing.');
        header('Location: loans.php');
        exit();
    }
    
    // Create loan
    $stmt = $conn->prepare("
        INSERT INTO loans (member_id, book_id, user_id, loan_date, due_date, status, notes)
        VALUES (:member_id, :book_id, :user_id, :loan_date, :due_date, 'borrowed', :notes)
    ");
    $stmt->bindParam(':member_id', $memberId);
    $stmt->bindParam(':book_id', $bookId);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':loan_date', $loanDate);
    $stmt->bindParam(':due_date', $dueDate);
    $stmt->bindParam(':notes', $notes);
    
    if ($stmt->execute()) {
        // Update book available quantity
        $stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE book_id = :id");
        $stmt->bindParam(':id', $bookId);
        $stmt->execute();
        
        setFlashMessage('success', 'Loan created successfully!');
    } else {
        setFlashMessage('danger', 'Failed to create loan.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: loans.php');
exit();
?>



