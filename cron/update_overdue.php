<?php
/**
 * Update Overdue Loans Status
 * Cron Job Script - Run daily
 * 
 * Usage: php cron/update_overdue.php
 * Crontab: 0 0 * * * php /path/to/update_overdue.php
 */

require_once __DIR__ . '/../config/database.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Update loans yang melewati due date menjadi overdue
    $stmt = $conn->prepare("
        UPDATE loans 
        SET status = 'overdue'
        WHERE status = 'borrowed' 
        AND due_date < CURDATE()
    ");
    
    $stmt->execute();
    $affected = $stmt->rowCount();
    
    echo date('Y-m-d H:i:s') . " - Updated {$affected} loan(s) to overdue status\n";
    
} catch (PDOException $e) {
    echo date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n";
}
?>



