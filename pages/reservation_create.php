<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservations.php');
    exit();
}

$memberId = $_POST['member_id'];
$bookId = $_POST['book_id'];
$reservationDate = $_POST['reservation_date'];
$expiryDate = $_POST['expiry_date'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check member status
    $stmt = $conn->prepare("SELECT status FROM members WHERE member_id = :id");
    $stmt->bindParam(':id', $memberId);
    $stmt->execute();
    $member = $stmt->fetch();
    
    if (!$member || $member['status'] !== 'active') {
        setFlashMessage('danger', 'Member is not active.');
        header('Location: reservations.php');
        exit();
    }
    
    // Check if book exists
    $stmt = $conn->prepare("SELECT book_id FROM books WHERE book_id = :id");
    $stmt->bindParam(':id', $bookId);
    $stmt->execute();
    if (!$stmt->fetch()) {
        setFlashMessage('danger', 'Book not found.');
        header('Location: reservations.php');
        exit();
    }
    
    // Create reservation
    $stmt = $conn->prepare("
        INSERT INTO reservations (member_id, book_id, reservation_date, expiry_date, status)
        VALUES (:member_id, :book_id, :reservation_date, :expiry_date, 'pending')
    ");
    $stmt->bindParam(':member_id', $memberId);
    $stmt->bindParam(':book_id', $bookId);
    $stmt->bindParam(':reservation_date', $reservationDate);
    $stmt->bindParam(':expiry_date', $expiryDate);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Reservation created successfully!');
    } else {
        setFlashMessage('danger', 'Failed to create reservation.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: reservations.php');
exit();
?>

