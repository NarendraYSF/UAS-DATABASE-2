<?php
/**
 * Book View/Detail
 * Library Management System
 */

$pageTitle = 'Book Details';
require_once '../config/database.php';
require_once '../includes/header.php';

$bookId = $_GET['id'] ?? null;

if (!$bookId) {
    setFlashMessage('danger', 'Book ID is required.');
    header('Location: books.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get book data with category
    $stmt = $conn->prepare("
        SELECT b.*, c.category_name 
        FROM books b
        INNER JOIN categories c ON b.category_id = c.category_id
        WHERE b.book_id = :id
    ");
    $stmt->bindParam(':id', $bookId);
    $stmt->execute();
    $book = $stmt->fetch();
    
    if (!$book) {
        setFlashMessage('danger', 'Book not found.');
        header('Location: books.php');
        exit();
    }
    
    // Get loan history for this book
    $stmt = $conn->prepare("
        SELECT l.*, m.member_code, m.full_name as member_name, u.full_name as processed_by
        FROM loans l
        INNER JOIN members m ON l.member_id = m.member_id
        INNER JOIN users u ON l.user_id = u.user_id
        WHERE l.book_id = :book_id
        ORDER BY l.loan_date DESC
    ");
    $stmt->bindParam(':book_id', $bookId);
    $stmt->execute();
    $loanHistory = $stmt->fetchAll();
    
    // Get statistics
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_loans,
            SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
            SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned,
            SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue
        FROM loans
        WHERE book_id = :book_id
    ");
    $stmt->bindParam(':book_id', $bookId);
    $stmt->execute();
    $stats = $stmt->fetch();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    header('Location: books.php');
    exit();
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-book"></i> Book Details</h2>
            <div>
                <a href="book_form.php?id=<?php echo $book['book_id']; ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="books.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Book Information -->
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-book-half"></i> Book Information
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="rounded bg-light d-inline-flex align-items-center justify-content-center" 
                         style="width: 150px; height: 200px; font-size: 4rem;">
                        <i class="bi bi-book text-primary"></i>
                    </div>
                </div>
                
                <h4 class="text-center"><?php echo htmlspecialchars($book['title']); ?></h4>
                <p class="text-center text-muted">by <?php echo htmlspecialchars($book['author']); ?></p>
                
                <hr>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <td><i class="bi bi-upc"></i> ISBN:</td>
                        <td><code><?php echo htmlspecialchars($book['isbn']); ?></code></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-tag"></i> Category:</td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($book['category_name']); ?></span></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-building"></i> Publisher:</td>
                        <td><?php echo htmlspecialchars($book['publisher']); ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-calendar"></i> Year:</td>
                        <td><?php echo $book['publication_year']; ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-geo-alt"></i> Location:</td>
                        <td><?php echo htmlspecialchars($book['location']); ?></td>
                    </tr>
                </table>
                
                <?php if ($book['description']): ?>
                <hr>
                <h6>Description:</h6>
                <p class="text-muted small"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-stack"></i> Availability
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary"><?php echo $book['quantity']; ?></h3>
                        <small>Total Copies</small>
                    </div>
                    <div class="col-6">
                        <h3 class="<?php echo $book['available_quantity'] > 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $book['available_quantity']; ?>
                        </h3>
                        <small>Available</small>
                    </div>
                </div>
                <hr>
                <div class="progress" style="height: 25px;">
                    <?php
                    $availablePercent = ($book['available_quantity'] / $book['quantity']) * 100;
                    $progressClass = $availablePercent > 50 ? 'bg-success' : ($availablePercent > 0 ? 'bg-warning' : 'bg-danger');
                    ?>
                    <div class="progress-bar <?php echo $progressClass; ?>" style="width: <?php echo $availablePercent; ?>%">
                        <?php echo round($availablePercent); ?>% Available
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics and Loan History -->
    <div class="col-md-8 mb-3">
        <!-- Statistics -->
        <div class="row mb-3">
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-primary">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['total_loans']; ?></h3>
                        <small>Total Loans</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-info">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['currently_borrowed']; ?></h3>
                        <small>Borrowed</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-success">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['returned']; ?></h3>
                        <small>Returned</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-danger">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['overdue']; ?></h3>
                        <small>Overdue</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Loan History -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> Loan History
            </div>
            <div class="card-body">
                <?php if (!empty($loanHistory)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Loan Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Processed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loanHistory as $loan): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($loan['member_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($loan['member_code']); ?></small>
                                </td>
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
                                </td>
                                <td><small><?php echo htmlspecialchars($loan['processed_by']); ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">No loan history available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>



