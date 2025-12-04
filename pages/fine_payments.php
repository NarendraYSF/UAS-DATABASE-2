<?php
/**
 * Fine Payments Management
 * Library Management System
 */

$pageTitle = 'Fine Payments';
require_once '../config/database.php';
require_once '../includes/header.php';

// Initialize default values
$payments = [];
$paymentStats = [
    'total_payments' => 0,
    'total_revenue' => 0,
    'avg_payment' => 0,
    'cash_revenue' => 0,
    'transfer_revenue' => 0
];
$unpaidLoans = [];
$search = $_GET['search'] ?? '';
$tableExists = false;

// Get fine payments
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Check if fine_payments table exists
    try {
        $checkStmt = $conn->query("SHOW TABLES LIKE 'fine_payments'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (PDOException $e) {
        $tableExists = false;
    }
    
    if ($tableExists) {
        // Get payments
        $query = "
            SELECT fp.*,
                   l.loan_id, l.loan_date, l.due_date,
                   m.member_code, m.full_name as member_name,
                   b.title as book_title,
                   u.full_name as processed_by_name
            FROM fine_payments fp
            INNER JOIN loans l ON fp.loan_id = l.loan_id
            INNER JOIN members m ON fp.member_id = m.member_id
            INNER JOIN books b ON l.book_id = b.book_id
            LEFT JOIN users u ON fp.processed_by = u.user_id
            WHERE 1=1
        ";
        
        if (!empty($search)) {
            $query .= " AND (m.member_code LIKE :search OR m.full_name LIKE :search OR fp.receipt_number LIKE :search)";
        }
        
        $query .= " ORDER BY fp.payment_date DESC, fp.created_at DESC";
        
        $stmt = $conn->prepare($query);
        if (!empty($search)) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
        }
        $stmt->execute();
        $payments = $stmt->fetchAll() ?: [];
        
        // Get statistics
        try {
            $stmt = $conn->query("
                SELECT 
                    COUNT(*) as total_payments,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COALESCE(AVG(amount), 0) as avg_payment,
                    COALESCE(SUM(CASE WHEN payment_method = 'cash' THEN amount ELSE 0 END), 0) as cash_revenue,
                    COALESCE(SUM(CASE WHEN payment_method = 'transfer' THEN amount ELSE 0 END), 0) as transfer_revenue
                FROM fine_payments
            ");
            $result = $stmt->fetch();
            if ($result) {
                $paymentStats = array_merge($paymentStats, $result);
            }
        } catch (PDOException $e) {
            error_log("Payment stats query error: " . $e->getMessage());
        }
        
        // Get loans with unpaid fines
        try {
            $stmt = $conn->query("
                SELECT l.*, m.member_code, m.full_name, b.title,
                       l.fine_amount - COALESCE(SUM(fp.amount), 0) as unpaid_amount
                FROM loans l
                INNER JOIN members m ON l.member_id = m.member_id
                INNER JOIN books b ON l.book_id = b.book_id
                LEFT JOIN fine_payments fp ON l.loan_id = fp.loan_id
                WHERE l.fine_amount > 0
                GROUP BY l.loan_id
                HAVING unpaid_amount > 0
                ORDER BY unpaid_amount DESC
            ");
            $unpaidLoans = $stmt->fetchAll() ?: [];
        } catch (PDOException $e) {
            error_log("Unpaid loans query error: " . $e->getMessage());
            $unpaidLoans = [];
        }
    }
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    // Ensure variables are initialized
    if (!isset($payments)) $payments = [];
    if (!isset($paymentStats)) $paymentStats = ['total_payments' => 0, 'total_revenue' => 0, 'avg_payment' => 0, 'cash_revenue' => 0, 'transfer_revenue' => 0];
    if (!isset($unpaidLoans)) $unpaidLoans = [];
}

// Final safety check
if (!isset($payments) || !is_array($payments)) {
    $payments = [];
}
if (!isset($paymentStats) || !is_array($paymentStats)) {
    $paymentStats = ['total_payments' => 0, 'total_revenue' => 0, 'avg_payment' => 0, 'cash_revenue' => 0, 'transfer_revenue' => 0];
}
if (!isset($unpaidLoans) || !is_array($unpaidLoans)) {
    $unpaidLoans = [];
}
?>

<?php if (!$tableExists): ?>
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Fine Payments Table Not Found</h5>
            <p>To use the fine payments feature, please import the required tables:</p>
            <ol>
                <li>Open phpMyAdmin</li>
                <li>Select database <code>library_db</code></li>
                <li>Go to SQL tab</li>
                <li>Import file: <code>database/create_missing_tables.sql</code></li>
                <li>Or run: <code>CREATE TABLE IF NOT EXISTS fine_payments (...)</code></li>
            </ol>
            <p class="mb-0"><strong>File location:</strong> <code>database/create_missing_tables.sql</code></p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cash-stack"></i> Fine Payments Management</h2>
            <?php if ($tableExists): ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
                <i class="bi bi-plus-circle"></i> Record Payment
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-success">
            <div class="card-body text-center">
                <h3 class="mb-0"><?php echo number_format($paymentStats['total_payments'] ?? 0); ?></h3>
                <small>Total Payments</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-primary">
            <div class="card-body text-center">
                <h3 class="mb-0">Rp <?php echo number_format($paymentStats['total_revenue'] ?? 0, 0, ',', '.'); ?></h3>
                <small>Total Revenue</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-info">
            <div class="card-body text-center">
                <h3 class="mb-0">Rp <?php echo number_format($paymentStats['avg_payment'] ?? 0, 0, ',', '.'); ?></h3>
                <small>Average Payment</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-warning">
            <div class="card-body text-center">
                <h3 class="mb-0"><?php echo is_array($unpaidLoans) ? count($unpaidLoans) : 0; ?></h3>
                <small>Unpaid Loans</small>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="search" placeholder="Search by member, receipt number..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="fine_payments.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Loans Alert -->
<?php if (!empty($unpaidLoans)): ?>
<div class="row mb-3">
    <div class="col-md-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Loans with Unpaid Fines (<?php echo count($unpaidLoans); ?>)</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Loan Date</th>
                            <th>Unpaid Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($unpaidLoans, 0, 5) as $loan): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($loan['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($loan['title']); ?></td>
                            <td><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></td>
                            <td><strong class="text-danger">Rp <?php echo number_format($loan['unpaid_amount'], 0, ',', '.'); ?></strong></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="openPaymentModal(<?php echo $loan['loan_id']; ?>, <?php echo $loan['unpaid_amount']; ?>)">
                                    Pay Now
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Payments Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Payment History (<?php echo is_array($payments) ? count($payments) : 0; ?> records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover data-table">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Member</th>
                                <th>Book</th>
                                <th>Amount</th>
                                <th>Payment Date</th>
                                <th>Method</th>
                                <th>Processed By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($payment['receipt_number']); ?></code></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($payment['member_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($payment['member_code']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($payment['book_title']); ?></td>
                                <td><strong class="text-success">Rp <?php echo number_format($payment['amount'], 0, ',', '.'); ?></strong></td>
                                <td><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></td>
                                <td><span class="badge bg-secondary"><?php echo ucfirst($payment['payment_method']); ?></span></td>
                                <td><?php echo htmlspecialchars($payment['processed_by_name'] ?? 'System'); ?></td>
                                <td>
                                    <a href="payment_receipt.php?id=<?php echo $payment['payment_id']; ?>" 
                                       class="btn btn-sm btn-info" target="_blank">
                                        <i class="bi bi-receipt"></i> Receipt
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Fine Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="payment_create.php">
                <div class="modal-body">
                    <input type="hidden" id="payment_loan_id" name="loan_id">
                    <div class="mb-3">
                        <label class="form-label">Loan <span class="text-danger">*</span></label>
                        <select class="form-select" id="loan_select" name="loan_id" required>
                            <option value="">Select Loan</option>
                            <?php foreach ($unpaidLoans as $loan): ?>
                            <option value="<?php echo $loan['loan_id']; ?>" 
                                    data-member="<?php echo htmlspecialchars($loan['full_name']); ?>"
                                    data-book="<?php echo htmlspecialchars($loan['title']); ?>"
                                    data-unpaid="<?php echo $loan['unpaid_amount']; ?>">
                                <?php echo htmlspecialchars($loan['full_name'] . ' - ' . $loan['title']); ?>
                                (Unpaid: Rp <?php echo number_format($loan['unpaid_amount'], 0, ',', '.'); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="payment_amount" name="amount" 
                               step="0.01" min="0" required>
                        <small class="text-muted" id="unpaid_info"></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" name="payment_method" required>
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="card">Card</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="payment_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openPaymentModal(loanId, unpaidAmount) {
    document.getElementById('payment_loan_id').value = loanId;
    document.getElementById('payment_amount').value = unpaidAmount;
    document.getElementById('loan_select').value = loanId;
    document.getElementById('unpaid_info').textContent = 'Unpaid amount: Rp ' + unpaidAmount.toLocaleString('id-ID');
    
    var modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
}

document.getElementById('loan_select').addEventListener('change', function() {
    var option = this.options[this.selectedIndex];
    if (option.value) {
        var unpaid = parseFloat(option.getAttribute('data-unpaid'));
        document.getElementById('payment_amount').value = unpaid;
        document.getElementById('unpaid_info').textContent = 'Unpaid amount: Rp ' + unpaid.toLocaleString('id-ID');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

