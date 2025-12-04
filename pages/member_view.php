<?php
/**
 * Member View/Detail
 * Library Management System
 */

$pageTitle = 'Member Details';
require_once '../config/database.php';
require_once '../includes/header.php';

$memberId = $_GET['id'] ?? null;

if (!$memberId) {
    setFlashMessage('danger', 'Member ID is required.');
    header('Location: members.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get member data
    $stmt = $conn->prepare("SELECT * FROM members WHERE member_id = :id");
    $stmt->bindParam(':id', $memberId);
    $stmt->execute();
    $member = $stmt->fetch();
    
    if (!$member) {
        setFlashMessage('danger', 'Member not found.');
        header('Location: members.php');
        exit();
    }
    
    // Get member's loan history
    $stmt = $conn->prepare("
        SELECT l.*, b.title as book_title, b.author, u.full_name as processed_by
        FROM loans l
        INNER JOIN books b ON l.book_id = b.book_id
        INNER JOIN users u ON l.user_id = u.user_id
        WHERE l.member_id = :member_id
        ORDER BY l.loan_date DESC
    ");
    $stmt->bindParam(':member_id', $memberId);
    $stmt->execute();
    $loanHistory = $stmt->fetchAll();
    
    // Get statistics
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_loans,
            SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as active_loans,
            SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned_loans,
            SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_loans,
            SUM(fine_amount) as total_fines
        FROM loans
        WHERE member_id = :member_id
    ");
    $stmt->bindParam(':member_id', $memberId);
    $stmt->execute();
    $stats = $stmt->fetch();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    header('Location: members.php');
    exit();
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person"></i> Member Details</h2>
            <div>
                <a href="member_form.php?id=<?php echo $member['member_id']; ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="members.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Member Information -->
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-badge"></i> Personal Information
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px; font-size: 3rem;">
                        <i class="bi bi-person"></i>
                    </div>
                    <h4 class="mt-2"><?php echo htmlspecialchars($member['full_name']); ?></h4>
                    <p class="text-muted mb-1"><?php echo htmlspecialchars($member['member_code']); ?></p>
                    <?php
                    $statusClass = '';
                    switch ($member['status']) {
                        case 'active': $statusClass = 'bg-success'; break;
                        case 'inactive': $statusClass = 'bg-secondary'; break;
                        case 'suspended': $statusClass = 'bg-danger'; break;
                    }
                    ?>
                    <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($member['status']); ?></span>
                </div>
                
                <hr>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <td><i class="bi bi-envelope"></i> Email:</td>
                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-telephone"></i> Phone:</td>
                        <td><?php echo htmlspecialchars($member['phone']); ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-calendar"></i> DOB:</td>
                        <td><?php echo $member['date_of_birth'] ? date('d M Y', strtotime($member['date_of_birth'])) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-gender-ambiguous"></i> Gender:</td>
                        <td><?php echo htmlspecialchars($member['gender']); ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-geo-alt"></i> Address:</td>
                        <td><?php echo htmlspecialchars($member['address']); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-calendar-check"></i> Membership
            </div>
            <div class="card-body">
                <p><strong>Join Date:</strong><br><?php echo date('d M Y', strtotime($member['join_date'])); ?></p>
                <p><strong>Expiry Date:</strong><br><?php echo date('d M Y', strtotime($member['expiry_date'])); ?></p>
                <?php
                $daysLeft = floor((strtotime($member['expiry_date']) - time()) / (60 * 60 * 24));
                $expiryClass = $daysLeft < 30 ? 'text-danger' : 'text-success';
                ?>
                <p class="<?php echo $expiryClass; ?>">
                    <strong><?php echo $daysLeft; ?> days</strong> remaining
                </p>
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
                        <h3 class="mb-0"><?php echo $stats['active_loans']; ?></h3>
                        <small>Active Loans</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-success">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['returned_loans']; ?></h3>
                        <small>Returned</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card stat-card stat-danger">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?php echo $stats['overdue_loans']; ?></h3>
                        <small>Overdue</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Fines -->
        <div class="alert alert-warning">
            <i class="bi bi-cash"></i> <strong>Total Fines:</strong> Rp <?php echo number_format($stats['total_fines'], 0, ',', '.'); ?>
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
                                <th>Book</th>
                                <th>Loan Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Fine</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loanHistory as $loan): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($loan['book_title']); ?></strong><br>
                                    <small class="text-muted">by <?php echo htmlspecialchars($loan['author']); ?></small>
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
                                <td class="currency"><?php echo $loan['fine_amount']; ?></td>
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



