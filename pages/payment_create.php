<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: fine_payments.php');
    exit();
}

$loanId = $_POST['loan_id'];
$amount = $_POST['amount'];
$paymentMethod = $_POST['payment_method'];
$paymentDate = $_POST['payment_date'];
$notes = trim($_POST['notes'] ?? '');
$processedBy = $_SESSION['user_id'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get loan details
    $stmt = $conn->prepare("
        SELECT l.loan_id, l.fine_amount, l.member_id,
               COALESCE(SUM(fp.amount), 0) as paid_amount
        FROM loans l
        LEFT JOIN fine_payments fp ON l.loan_id = fp.loan_id
        WHERE l.loan_id = :id
        GROUP BY l.loan_id
    ");
    $stmt->bindParam(':id', $loanId);
    $stmt->execute();
    $loan = $stmt->fetch();
    
    if (!$loan) {
        setFlashMessage('danger', 'Loan not found.');
        header('Location: fine_payments.php');
        exit();
    }
    
    $unpaidAmount = $loan['fine_amount'] - $loan['paid_amount'];
    
    if ($amount > $unpaidAmount) {
        setFlashMessage('danger', 'Payment amount exceeds unpaid fine amount.');
        header('Location: fine_payments.php');
        exit();
    }
    
    // Generate receipt number
    $receiptNumber = 'REC-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Check if receipt number exists
    $stmt = $conn->prepare("SELECT payment_id FROM fine_payments WHERE receipt_number = :receipt");
    $stmt->bindParam(':receipt', $receiptNumber);
    $stmt->execute();
    while ($stmt->fetch()) {
        $receiptNumber = 'REC-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $stmt->execute();
    }
    
    // Insert payment
    $stmt = $conn->prepare("
        INSERT INTO fine_payments (loan_id, member_id, amount, payment_date, payment_method, receipt_number, notes, processed_by)
        VALUES (:loan_id, :member_id, :amount, :payment_date, :payment_method, :receipt_number, :notes, :processed_by)
    ");
    $stmt->bindParam(':loan_id', $loanId);
    $stmt->bindParam(':member_id', $loan['member_id']);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':payment_date', $paymentDate);
    $stmt->bindParam(':payment_method', $paymentMethod);
    $stmt->bindParam(':receipt_number', $receiptNumber);
    $stmt->bindParam(':notes', $notes);
    $stmt->bindParam(':processed_by', $processedBy);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Payment recorded successfully! Receipt: ' . $receiptNumber);
    } else {
        setFlashMessage('danger', 'Failed to record payment.');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

header('Location: fine_payments.php');
exit();
?>

