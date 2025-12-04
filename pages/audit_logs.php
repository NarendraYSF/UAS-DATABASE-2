<?php
/**
 * Audit Logs - Track All Changes
 * Library Management System
 */

$pageTitle = 'Audit Logs';
require_once '../config/database.php';
require_once '../includes/header.php';

// Initialize default values
$logs = [];
$tables = [];
$search = $_GET['search'] ?? '';
$table = $_GET['table'] ?? '';
$action = $_GET['action'] ?? '';
$tableExists = false;

// Get audit logs
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if audit_logs table exists
    try {
        $checkStmt = $conn->query("SHOW TABLES LIKE 'audit_logs'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (PDOException $e) {
        $tableExists = false;
    }
    
    if ($tableExists) {
        $query = "SELECT al.*, u.username, u.full_name as user_name 
                  FROM audit_logs al
                  LEFT JOIN users u ON al.user_id = u.user_id
                  WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (al.table_name LIKE :search OR al.record_id = :search_id)";
            $searchParam = '%' . $search . '%';
            $params[':search'] = $searchParam;
            if (is_numeric($search)) {
                $params[':search_id'] = $search;
            }
        }
        
        if (!empty($table)) {
            $query .= " AND al.table_name = :table";
            $params[':table'] = $table;
        }
        
        if (!empty($action)) {
            $query .= " AND al.action = :action";
            $params[':action'] = $action;
        }
        
        $query .= " ORDER BY al.created_at DESC LIMIT 100";
        
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $logs = $stmt->fetchAll() ?: [];
        
        // Get table names for filter
        try {
            $stmt = $conn->query("SELECT DISTINCT table_name FROM audit_logs ORDER BY table_name");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
        } catch (PDOException $e) {
            error_log("Audit logs tables query error: " . $e->getMessage());
            $tables = [];
        }
    }
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    // Ensure variables are initialized
    if (!isset($logs)) $logs = [];
    if (!isset($tables)) $tables = [];
}

// Final safety check
if (!isset($logs) || !is_array($logs)) {
    $logs = [];
}
if (!isset($tables) || !is_array($tables)) {
    $tables = [];
}
?>

<?php if (!$tableExists): ?>
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Audit Logs Table Not Found</h5>
            <p>To use the audit logs feature, please import the required tables:</p>
            <ol>
                <li>Open phpMyAdmin</li>
                <li>Select database <code>library_db</code></li>
                <li>Go to SQL tab</li>
                <li>Import file: <code>database/create_missing_tables.sql</code></li>
                <li>Or import: <code>database/advanced_features.sql</code> for full features</li>
            </ol>
            <p class="mb-0"><strong>File location:</strong> <code>database/create_missing_tables.sql</code></p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-clock-history"></i> Audit Logs</h2>
            <?php if ($tableExists): ?>
            <button class="btn btn-success btn-export-csv">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="table" class="form-select">
                            <option value="">All Tables</option>
                            <?php foreach ($tables as $tbl): ?>
                            <option value="<?php echo $tbl; ?>" <?php echo $table === $tbl ? 'selected' : ''; ?>>
                                <?php echo ucfirst($tbl); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="action" class="form-select">
                            <option value="">All Actions</option>
                            <option value="INSERT" <?php echo $action === 'INSERT' ? 'selected' : ''; ?>>Insert</option>
                            <option value="UPDATE" <?php echo $action === 'UPDATE' ? 'selected' : ''; ?>>Update</option>
                            <option value="DELETE" <?php echo $action === 'DELETE' ? 'selected' : ''; ?>>Delete</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Audit Logs Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Activity Log (Last 100 records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover <?php echo (!empty($logs) && $tableExists) ? 'data-table' : ''; ?>" id="auditLogsTable">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Table</th>
                                <th>Record ID</th>
                                <th>Action</th>
                                <th>Changed By</th>
                                <th>Old Values</th>
                                <th>New Values</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <?php if (!$tableExists): ?>
                                    <p>Audit logs table not found. Please import the required tables.</p>
                                    <?php else: ?>
                                    <p>No audit logs found.</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo date('d M Y H:i:s', strtotime($log['created_at'])); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($log['table_name']); ?></span></td>
                                <td><?php echo $log['record_id']; ?></td>
                                <td>
                                    <?php
                                    $actionClass = '';
                                    switch ($log['action']) {
                                        case 'INSERT': $actionClass = 'success'; break;
                                        case 'UPDATE': $actionClass = 'warning'; break;
                                        case 'DELETE': $actionClass = 'danger'; break;
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $actionClass; ?>"><?php echo $log['action']; ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($log['user_name'] ?? 'System'); ?></td>
                                <td>
                                    <?php if ($log['old_values']): ?>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#jsonModal" 
                                            data-title="Old Values" data-content='<?php echo htmlspecialchars($log['old_values']); ?>'>
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($log['new_values']): ?>
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#jsonModal"
                                            data-title="New Values" data-content='<?php echo htmlspecialchars($log['new_values']); ?>'>
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?php echo htmlspecialchars($log['ip_address'] ?? '-'); ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JSON View Modal -->
<div class="modal fade" id="jsonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jsonModalTitle">JSON Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="jsonModalContent" style="background: #f8f9fa; padding: 15px; border-radius: 5px; max-height: 400px; overflow-y: auto;"></pre>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('jsonModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var title = button.getAttribute('data-title');
    var content = button.getAttribute('data-content');
    
    var modalTitle = document.getElementById('jsonModalTitle');
    var modalContent = document.getElementById('jsonModalContent');
    
    modalTitle.textContent = title;
    
    try {
        var json = JSON.parse(content);
        modalContent.textContent = JSON.stringify(json, null, 2);
    } catch (e) {
        modalContent.textContent = content;
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

