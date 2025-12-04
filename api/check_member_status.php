<?php
/**
 * Check Member Status
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

header('Content-Type: application/json');

$memberId = $_POST['member_id'] ?? null;

if (!$memberId) {
    echo json_encode(['error' => 'Member ID is required']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->prepare("SELECT member_id, member_code, full_name, status, expiry_date FROM members WHERE member_id = :id");
    $stmt->bindParam(':id', $memberId);
    $stmt->execute();
    
    $member = $stmt->fetch();
    
    if ($member) {
        echo json_encode([
            'success' => true,
            'member_id' => $member['member_id'],
            'member_code' => $member['member_code'],
            'full_name' => $member['full_name'],
            'status' => $member['status'],
            'expiry_date' => $member['expiry_date']
        ]);
    } else {
        echo json_encode(['error' => 'Member not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>



