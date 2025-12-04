<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$reservationId = $_GET['id'] ?? null;

if (!$reservationId) {
    setFlashMessage('danger', 'Reservation ID is required.');
    header('Location: reservations.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get reservation details
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE reservation_id = :id AND status = 'pending'");
    $stmt->bindParam(':id', $reservationId);
    $stmt->execute();
    $reservation = $stmt->fetch();
    
    if (!$reservation) {
        setFlashMessage('danger', 'Reservation not found or already processed.');
        header('Location: reservations.php');
        exit();
    }
    
    // Check book availability
    $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE book_id = :id");
    $stmt->bindParam(':id', $reservation['book_id']);
    $stmt->execute();
    $book = $stmt->fetch();
    
    if (!$book || $book['available_quantity'] <= 0) {
        setFlashMessage('warning', 'Book is not available. Reservation cannot be confirmed.');
        header('Location: reservations.php');
        exit();
    }
    
    // Update reservation status
    $stmt = $conn->prepare("UPDATE reservations SET status = 'confirmed' WHERE reservation_id = :id");
    $stmt->bindParam(':id', $reservationId);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Reservation confirmed successfully!');
    } else {
        setFlashMessage('danger', 'Failed to confirm reservation.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: reservations.php');
exit();
?>

