<?php
/**
 * Return Book
 * Library Management System
 */

require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loans.php');
    exit();
}

$loanId = $_POST['loan_id'];
$returnDate = $_POST['return_date'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get loan details
    $stmt = $conn->prepare("
        SELECT l.*, b.book_id 
        FROM loans l
        INNER JOIN books b ON l.book_id = b.book_id
        WHERE l.loan_id = :id AND l.status IN ('borrowed', 'overdue')
    ");
    $stmt->bindParam(':id', $loanId);
    $stmt->execute();
    $loan = $stmt->fetch();
    
    if (!$loan) {
        setFlashMessage('danger', 'Loan not found or already returned.');
        header('Location: loans.php');
        exit();
    }
    
    // Calculate fine (Rp 5,000 per day)
    $dueDate = new DateTime($loan['due_date']);
    $returnDateObj = new DateTime($returnDate);
    $daysLate = max(0, $dueDate->diff($returnDateObj)->days);
    
    if ($returnDateObj > $dueDate) {
        $fineAmount = $daysLate * 5000;
    } else {
        $fineAmount = 0;
    }
    
    // Update loan record
    $stmt = $conn->prepare("
        UPDATE loans 
        SET return_date = :return_date,
            status = 'returned',
            fine_amount = :fine_amount
        WHERE loan_id = :id
    ");
    $stmt->bindParam(':return_date', $returnDate);
    $stmt->bindParam(':fine_amount', $fineAmount);
    $stmt->bindParam(':id', $loanId);
    
    if ($stmt->execute()) {
        // Update book availability
        $stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE book_id = :id");
        $stmt->bindParam(':id', $loan['book_id']);
        $stmt->execute();
        
        $message = 'Book returned successfully!';
        if ($fineAmount > 0) {
            $message .= ' Fine amount: Rp ' . number_format($fineAmount, 0, ',', '.');
        }
        setFlashMessage('success', $message);
    } else {
        setFlashMessage('danger', 'Failed to return book.');
    }
} catch (Exception $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: loans.php');
exit();
?>



