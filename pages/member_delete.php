<?php
/**
 * Member Delete
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$memberId = $_GET['id'] ?? null;

if (!$memberId) {
    setFlashMessage('danger', 'Member ID is required.');
    header('Location: members.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if member has active loans
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM loans WHERE member_id = :id AND status IN ('borrowed', 'overdue')");
    $stmt->bindParam(':id', $memberId);
    $stmt->execute();
    $activeLoans = $stmt->fetch()['count'];
    
    if ($activeLoans > 0) {
        setFlashMessage('danger', 'Cannot delete member with active loans. Please return all books first.');
    } else {
        // Delete member
        $stmt = $conn->prepare("DELETE FROM members WHERE member_id = :id");
        $stmt->bindParam(':id', $memberId);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Member deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete member.');
        }
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: members.php');
exit();
?>



