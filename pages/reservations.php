<?php
/**
 * Book Reservations Management
 * Library Management System
 */

$pageTitle = 'Reservations';
require_once '../config/database.php';
require_once '../includes/header.php';

// Initialize default values
$reservations = [];
$members = [];
$books = [];
$status = $_GET['status'] ?? '';
$tableExists = false;

// Get reservations
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if reservations table exists
    try {
        $checkStmt = $conn->query("SHOW TABLES LIKE 'reservations'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (PDOException $e) {
        $tableExists = false;
    }
    
    if ($tableExists) {
        // Get reservations
        $query = "
            SELECT r.*, 
                   m.member_code, m.full_name as member_name, m.email as member_email,
                   b.isbn, b.title as book_title, b.author, b.available_quantity
            FROM reservations r
            INNER JOIN members m ON r.member_id = m.member_id
            INNER JOIN books b ON r.book_id = b.book_id
            WHERE 1=1
        ";
        
        if (!empty($status)) {
            $query .= " AND r.status = :status";
        }
        
        $query .= " ORDER BY r.reservation_date DESC";
        
        $stmt = $conn->prepare($query);
        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        $reservations = $stmt->fetchAll() ?: [];
    }
    
    // Get available books and members for form
    try {
        $stmt = $conn->query("SELECT member_id, member_code, full_name FROM members WHERE status = 'active' ORDER BY full_name");
        $members = $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Members query error: " . $e->getMessage());
        $members = [];
    }
    
    try {
        $stmt = $conn->query("SELECT book_id, isbn, title, author, available_quantity FROM books ORDER BY title");
        $books = $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Books query error: " . $e->getMessage());
        $books = [];
    }
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    // Ensure variables are initialized
    if (!isset($reservations)) $reservations = [];
    if (!isset($members)) $members = [];
    if (!isset($books)) $books = [];
}

// Final safety check
if (!isset($reservations) || !is_array($reservations)) {
    $reservations = [];
}
if (!isset($members) || !is_array($members)) {
    $members = [];
}
if (!isset($books) || !is_array($books)) {
    $books = [];
}
?>

<?php if (!$tableExists): ?>
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Reservations Table Not Found</h5>
            <p>To use the reservations feature, please import the required tables:</p>
            <ol>
                <li>Open phpMyAdmin</li>
                <li>Select database <code>library_db</code></li>
                <li>Go to SQL tab</li>
                <li>Import file: <code>database/create_missing_tables.sql</code></li>
                <li>Or run: <code>CREATE TABLE IF NOT EXISTS reservations (...)</code></li>
            </ol>
            <p class="mb-0"><strong>File location:</strong> <code>database/create_missing_tables.sql</code></p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-bookmark"></i> Book Reservations</h2>
            <?php if ($tableExists): ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reservationModal">
                <i class="bi bi-plus-circle"></i> New Reservation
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
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="expired" <?php echo $status === 'expired' ? 'selected' : ''; ?>>Expired</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="reservations.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reservations Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Reservations List (<?php echo is_array($reservations) ? count($reservations) : 0; ?> records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover <?php echo (!empty($reservations) && $tableExists) ? 'data-table' : ''; ?>" id="reservationsTable">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Book</th>
                                <th>Reservation Date</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reservations)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <?php if (!$tableExists): ?>
                                    <p>Reservations table not found. Please import the required tables.</p>
                                    <?php else: ?>
                                    <p>No reservations found.</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($reservations as $res): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($res['member_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($res['member_code']); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($res['book_title']); ?></strong><br>
                                    <small class="text-muted">by <?php echo htmlspecialchars($res['author']); ?></small><br>
                                    <small>Available: <?php echo $res['available_quantity']; ?></small>
                                </td>
                                <td><?php echo date('d M Y', strtotime($res['reservation_date'])); ?></td>
                                <td><?php echo date('d M Y', strtotime($res['expiry_date'])); ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch ($res['status']) {
                                        case 'pending': $statusClass = 'warning'; break;
                                        case 'confirmed': $statusClass = 'success'; break;
                                        case 'cancelled': $statusClass = 'secondary'; break;
                                        case 'expired': $statusClass = 'danger'; break;
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $statusClass; ?>"><?php echo ucfirst($res['status']); ?></span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($res['status'] === 'pending' && $res['available_quantity'] > 0): ?>
                                        <a href="reservation_confirm.php?id=<?php echo $res['reservation_id']; ?>" 
                                           class="btn btn-sm btn-success" title="Confirm">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if ($res['status'] !== 'cancelled'): ?>
                                        <a href="reservation_cancel.php?id=<?php echo $res['reservation_id']; ?>" 
                                           class="btn btn-sm btn-danger btn-delete" title="Cancel">
                                            <i class="bi bi-x-circle"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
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

<!-- New Reservation Modal -->
<div class="modal fade" id="reservationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Book Reservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="reservation_create.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Member <span class="text-danger">*</span></label>
                        <select class="form-select" name="member_id" required>
                            <option value="">Select Member</option>
                            <?php foreach ($members as $member): ?>
                            <option value="<?php echo $member['member_id']; ?>">
                                <?php echo htmlspecialchars($member['member_code'] . ' - ' . $member['full_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book <span class="text-danger">*</span></label>
                        <select class="form-select" name="book_id" required>
                            <option value="">Select Book</option>
                            <?php foreach ($books as $book): ?>
                            <option value="<?php echo $book['book_id']; ?>">
                                <?php echo htmlspecialchars($book['title'] . ' - ' . $book['author']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reservation Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="reservation_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="expiry_date" 
                               value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required>
                        <small class="text-muted">Default: 7 days from reservation date</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

