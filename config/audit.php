<?php
/**
 * Audit Log Helper Functions
 * Library Management System
 */

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';

/**
 * Log database changes to audit_logs table
 */
function logAudit($tableName, $recordId, $action, $oldValues = null, $newValues = null) {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        // Set current user ID for trigger
        if (isLoggedIn()) {
            $userId = $_SESSION['user_id'];
            $conn->exec("SET @current_user_id = $userId");
        }
        
        $stmt = $conn->prepare("
            INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, user_id, ip_address, user_agent)
            VALUES (:table_name, :record_id, :action, :old_values, :new_values, :user_id, :ip_address, :user_agent)
        ");
        
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $oldJson = $oldValues ? json_encode($oldValues) : null;
        $newJson = $newValues ? json_encode($newValues) : null;
        
        $stmt->bindParam(':table_name', $tableName);
        $stmt->bindParam(':record_id', $recordId);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':old_values', $oldJson);
        $stmt->bindParam(':new_values', $newJson);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':ip_address', $ipAddress);
        $stmt->bindParam(':user_agent', $userAgent);
        
        $stmt->execute();
        
    } catch (PDOException $e) {
        // Silently fail - don't break main functionality
        error_log("Audit log error: " . $e->getMessage());
    }
}

/**
 * Get audit logs for a specific record
 */
function getAuditLogs($tableName, $recordId, $limit = 10) {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("
            SELECT al.*, u.username, u.full_name as user_name
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.user_id
            WHERE al.table_name = :table_name AND al.record_id = :record_id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindParam(':table_name', $tableName);
        $stmt->bindParam(':record_id', $recordId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
?>

