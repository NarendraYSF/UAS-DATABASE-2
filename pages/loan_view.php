<?php
/**
 * Loan View/Detail
 * Library Management System
 */

$pageTitle = 'Loan Details';
require_once '../config/database.php';
require_once '../includes/header.php';

$loanId = $_GET['id'] ?? null;

if (!$loanId) {
    setFlashMessage('danger', 'Loan ID is required.');
    header('Location: loans.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get loan details with JOIN
    $stmt = $conn->prepare("
        SELECT 
            l.*,
            m.member_code, m.full_name as member_name, m.email as member_email, m.phone as member_phone,
            b.isbn, b.title as book_title, b.author, b.publisher, b.location,
            c.category_name,
            u.full_name as processed_by,
            DATEDIFF(IFNULL(l.return_date, CURDATE()), l.due_date) AS days_overdue
        FROM loans l
        INNER JOIN members m ON l.member_id = m.member_id
        INNER JOIN books b ON l.book_id = b.book_id
        INNER JOIN categories c ON b.category_id = c.category_id
        INNER JOIN users u ON l.user_id = u.user_id
        WHERE l.loan_id = :id
    ");
    $stmt->bindParam(':id', $loanId);
    $stmt->execute();
    $loan = $stmt->fetch();
    
    if (!$loan) {
        setFlashMessage('danger', 'Loan not found.');
        header('Location: loans.php');
        exit();
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    header('Location: loans.php');
    exit();
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-text"></i> Loan Details</h2>
            <div>
                <?php if ($loan['status'] === 'borrowed' || $loan['status'] === 'overdue'): ?>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#returnModal">
                    <i class="bi bi-check-circle"></i> Return Book
                </button>
                <?php endif; ?>
                <a href="loans.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Loan Status Card -->
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-info-circle"></i> Loan Status
            </div>
            <div class="card-body text-center">
                <?php
                $statusClass = '';
                $statusIcon = '';
                switch ($loan['status']) {
                    case 'borrowed': 
                        $statusClass = 'info'; 
                        $statusIcon = 'arrow-left-right';
                        break;
                    case 'returned': 
                        $statusClass = 'success'; 
                        $statusIcon = 'check-circle';
                        break;
                    case 'overdue': 
                        $statusClass = 'danger'; 
                        $statusIcon = 'exclamation-triangle';
                        break;
                }
                ?>
                <div class="mb-3">
                    <i class="bi bi-<?php echo $statusIcon; ?> text-<?php echo $statusClass; ?>" style="font-size: 4rem;"></i>
                </div>
                <h4><span class="badge bg-<?php echo $statusClass; ?>"><?php echo strtoupper($loan['status']); ?></span></h4>
                
                <?php if ($loan['status'] !== 'returned' && $loan['days_overdue'] > 0): ?>
                <div class="alert alert-danger mt-3">
                    <strong><?php echo $loan['days_overdue']; ?> days overdue!</strong>
                </div>
                <?php endif; ?>
                
                <?php if ($loan['fine_amount'] > 0): ?>
                <div class="alert alert-warning mt-3">
                    <strong>Fine Amount:</strong><br>
                    <h4 class="mb-0">Rp <?php echo number_format($loan['fine_amount'], 0, ',', '.'); ?></h4>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Loan Information -->
    <div class="col-md-8 mb-3">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-calendar"></i> Loan Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Loan Date:</strong><br><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Due Date:</strong><br><?php echo date('d M Y', strtotime($loan['due_date'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Return Date:</strong><br><?php echo $loan['return_date'] ? date('d M Y', strtotime($loan['return_date'])) : '<span class="text-muted">Not returned yet</span>'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Processed By:</strong><br><?php echo htmlspecialchars($loan['processed_by']); ?></p>
                    </div>
                    <?php if ($loan['notes']): ?>
                    <div class="col-md-12">
                        <p><strong>Notes:</strong><br><?php echo nl2br(htmlspecialchars($loan['notes'])); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-person"></i> Member Information
                    </div>
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($loan['member_name']); ?></h5>
                        <p class="mb-1"><strong>Code:</strong> <?php echo htmlspecialchars($loan['member_code']); ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($loan['member_email']); ?></p>
                        <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($loan['member_phone']); ?></p>
                        <a href="member_view.php?id=<?php echo $loan['member_id']; ?>" class="btn btn-sm btn-info mt-2">
                            <i class="bi bi-eye"></i> View Profile
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-book"></i> Book Information
                    </div>
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($loan['book_title']); ?></h5>
                        <p class="mb-1"><strong>Author:</strong> <?php echo htmlspecialchars($loan['author']); ?></p>
                        <p class="mb-1"><strong>ISBN:</strong> <code><?php echo htmlspecialchars($loan['isbn']); ?></code></p>
                        <p class="mb-1"><strong>Category:</strong> <span class="badge bg-secondary"><?php echo htmlspecialchars($loan['category_name']); ?></span></p>
                        <p class="mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($loan['location']); ?></p>
                        <a href="book_view.php?id=<?php echo $loan['book_id']; ?>" class="btn btn-sm btn-info mt-2">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Modal -->
<?php if ($loan['status'] === 'borrowed' || $loan['status'] === 'overdue'): ?>
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Return Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="loan_return.php">
                <div class="modal-body">
                    <input type="hidden" name="loan_id" value="<?php echo $loan['loan_id']; ?>">
                    
                    <div class="alert alert-info">
                        <strong>Book:</strong> <?php echo htmlspecialchars($loan['book_title']); ?><br>
                        <strong>Member:</strong> <?php echo htmlspecialchars($loan['member_name']); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="return_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="return_date" name="return_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <?php if ($loan['days_overdue'] > 0): ?>
                    <div class="alert alert-warning">
                        <strong>⚠️ Late Return:</strong> <?php echo $loan['days_overdue']; ?> days<br>
                        <strong>Estimated Fine:</strong> Rp <?php echo number_format($loan['days_overdue'] * 5000, 0, ',', '.'); ?>
                        <br><small>Rp 5,000 per day</small>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Confirm Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>



