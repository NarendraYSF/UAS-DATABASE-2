<?php
/**
 * Loans Management
 * Library Management System
 */

$pageTitle = 'Loans';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get all loans with JOIN queries
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Filters
    $search = $_GET['search'] ?? '';
    $status = $_GET['status'] ?? '';
    
    // Complex JOIN query to get loan details
    $query = "
        SELECT 
            l.*,
            m.member_code,
            m.full_name as member_name,
            m.email as member_email,
            b.isbn,
            b.title as book_title,
            b.author,
            c.category_name,
            u.full_name as processed_by,
            DATEDIFF(IFNULL(l.return_date, CURDATE()), l.due_date) AS days_overdue
        FROM loans l
        INNER JOIN members m ON l.member_id = m.member_id
        INNER JOIN books b ON l.book_id = b.book_id
        INNER JOIN categories c ON b.category_id = c.category_id
        INNER JOIN users u ON l.user_id = u.user_id
        WHERE 1=1
    ";
    $params = [];
    
    if (!empty($search)) {
        $query .= " AND (m.member_code LIKE :search OR m.full_name LIKE :search OR b.title LIKE :search OR b.isbn LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }
    
    if (!empty($status)) {
        $query .= " AND l.status = :status";
        $params[':status'] = $status;
    }
    
    $query .= " ORDER BY l.loan_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $loans = $stmt->fetchAll();
    
    // Get members for dropdown
    $stmt = $conn->query("SELECT member_id, member_code, full_name FROM members WHERE status = 'active' ORDER BY full_name");
    $members = $stmt->fetchAll();
    
    // Get available books for dropdown
    $stmt = $conn->query("SELECT book_id, isbn, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title");
    $availableBooks = $stmt->fetchAll();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-arrow-left-right"></i> Loans Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loanModal">
                <i class="bi bi-plus-circle"></i> New Loan
            </button>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search by member, book title, or ISBN..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="borrowed" <?php echo $status === 'borrowed' ? 'selected' : ''; ?>>Borrowed</option>
                            <option value="returned" <?php echo $status === 'returned' ? 'selected' : ''; ?>>Returned</option>
                            <option value="overdue" <?php echo $status === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button>
                        <a href="loans.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Loans Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Loans List (<?php echo count($loans); ?> records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover data-table" id="loansTable">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Book</th>
                                <th>Category</th>
                                <th>Loan Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Fine</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($loan['member_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($loan['member_code']); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($loan['book_title']); ?></strong><br>
                                    <small class="text-muted">by <?php echo htmlspecialchars($loan['author']); ?></small><br>
                                    <small class="text-muted"><code><?php echo htmlspecialchars($loan['isbn']); ?></code></small>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($loan['category_name']); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></td>
                                <td><?php echo date('d M Y', strtotime($loan['due_date'])); ?></td>
                                <td><?php echo $loan['return_date'] ? date('d M Y', strtotime($loan['return_date'])) : '-'; ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch ($loan['status']) {
                                        case 'borrowed': $statusClass = 'bg-info'; break;
                                        case 'returned': $statusClass = 'bg-success'; break;
                                        case 'overdue': $statusClass = 'bg-danger'; break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($loan['status']); ?></span>
                                    <?php if ($loan['days_overdue'] > 0 && $loan['status'] !== 'returned'): ?>
                                        <br><small class="text-danger"><?php echo $loan['days_overdue']; ?> days late</small>
                                    <?php endif; ?>
                                </td>
                                <td class="currency"><?php echo $loan['fine_amount']; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($loan['status'] === 'borrowed' || $loan['status'] === 'overdue'): ?>
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="returnBook(<?php echo $loan['loan_id']; ?>, '<?php echo htmlspecialchars($loan['book_title']); ?>')"
                                                data-bs-toggle="tooltip" title="Return Book">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="loan_view.php?id=<?php echo $loan['loan_id']; ?>" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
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

<!-- New Loan Modal -->
<div class="modal fade" id="loanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Loan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="loan_create.php">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="member_id" class="form-label">Member <span class="text-danger">*</span></label>
                            <select class="form-select" id="member_id" name="member_id" required>
                                <option value="">Select Member</option>
                                <?php foreach ($members as $member): ?>
                                <option value="<?php echo $member['member_id']; ?>">
                                    <?php echo htmlspecialchars($member['member_code'] . ' - ' . $member['full_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="member_info"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="book_id" class="form-label">Book <span class="text-danger">*</span></label>
                            <select class="form-select" id="book_id" name="book_id" required>
                                <option value="">Select Book</option>
                                <?php foreach ($availableBooks as $book): ?>
                                <option value="<?php echo $book['book_id']; ?>" data-available="<?php echo $book['available_quantity']; ?>">
                                    <?php echo htmlspecialchars($book['title'] . ' - ' . $book['author']); ?> (Available: <?php echo $book['available_quantity']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="available_quantity"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="loan_date" class="form-label">Loan Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="loan_date" name="loan_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                            <small class="text-muted">Default: 14 days from loan date</small>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Loan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Return Book Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Return Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="loan_return.php">
                <div class="modal-body">
                    <input type="hidden" id="return_loan_id" name="loan_id">
                    <p>Are you sure you want to return this book?</p>
                    <h6 id="return_book_title" class="text-primary"></h6>
                    
                    <div class="mb-3">
                        <label for="return_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="return_date" name="return_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="alert alert-info" id="fine_info" style="display:none;">
                        <strong>Fine Amount:</strong> <span id="fine_amount">Rp 0</span>
                    </div>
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

<script>
function returnBook(loanId, bookTitle) {
    document.getElementById('return_loan_id').value = loanId;
    document.getElementById('return_book_title').textContent = bookTitle;
    
    var modal = new bootstrap.Modal(document.getElementById('returnModal'));
    modal.show();
}
</script>

<?php require_once '../includes/footer.php'; ?>



