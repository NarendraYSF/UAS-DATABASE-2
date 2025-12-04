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
    
    $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled' WHERE reservation_id = :id");
    $stmt->bindParam(':id', $reservationId);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Reservation cancelled successfully!');
    } else {
        setFlashMessage('danger', 'Failed to cancel reservation.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: reservations.php');
exit();
?>

