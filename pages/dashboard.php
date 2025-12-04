<?php
/**
 * Dashboard Page
 * Library Management System
 */

$pageTitle = 'Dashboard';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get statistics
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Total books
    $stmt = $conn->query("SELECT COUNT(*) as total FROM books");
    $totalBooks = $stmt->fetch()['total'];
    
    // Total members
    $stmt = $conn->query("SELECT COUNT(*) as total FROM members WHERE status = 'active'");
    $totalMembers = $stmt->fetch()['total'];
    
    // Currently borrowed books
    $stmt = $conn->query("SELECT COUNT(*) as total FROM loans WHERE status = 'borrowed'");
    $currentlyBorrowed = $stmt->fetch()['total'];
    
    // Overdue loans
    $stmt = $conn->query("SELECT COUNT(*) as total FROM loans WHERE status = 'overdue'");
    $overdueLuans = $stmt->fetch()['total'];
    
    // Total categories
    $stmt = $conn->query("SELECT COUNT(*) as total FROM categories");
    $totalCategories = $stmt->fetch()['total'];
    
    // Total fines collected
    $stmt = $conn->query("SELECT SUM(fine_amount) as total FROM loans WHERE status = 'returned' AND fine_amount > 0");
    $totalFines = $stmt->fetch()['total'] ?? 0;
    
    // Recent loans (last 10)
    $stmt = $conn->query("
        SELECT l.*, m.member_code, m.full_name as member_name, 
               b.title as book_title, u.full_name as processed_by
        FROM loans l
        INNER JOIN members m ON l.member_id = m.member_id
        INNER JOIN books b ON l.book_id = b.book_id
        INNER JOIN users u ON l.user_id = u.user_id
        ORDER BY l.loan_date DESC
        LIMIT 10
    ");
    $recentLoans = $stmt->fetchAll();
    
    // Books by category (for chart)
    $stmt = $conn->query("
        SELECT c.category_name, COUNT(b.book_id) as total
        FROM categories c
        LEFT JOIN books b ON c.category_id = b.category_id
        GROUP BY c.category_id, c.category_name
        ORDER BY total DESC
    ");
    $booksByCategory = $stmt->fetchAll();
    
    // Most borrowed books
    $stmt = $conn->query("
        SELECT b.title, b.author, COUNT(l.loan_id) as times_borrowed
        FROM books b
        LEFT JOIN loans l ON b.book_id = l.book_id
        GROUP BY b.book_id
        HAVING times_borrowed > 0
        ORDER BY times_borrowed DESC
        LIMIT 5
    ");
    $popularBooks = $stmt->fetchAll();
    
    // Monthly loan statistics (last 6 months)
    $stmt = $conn->query("
        SELECT DATE_FORMAT(loan_date, '%Y-%m') as month,
               COUNT(*) as total_loans
        FROM loans
        WHERE loan_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY month
        ORDER BY month
    ");
    $monthlyLoans = $stmt->fetchAll();
    
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Books</p>
                        <h2 class="stat-value"><?php echo number_format($totalBooks); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Active Members</p>
                        <h2 class="stat-value"><?php echo number_format($totalMembers); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Currently Borrowed</p>
                        <h2 class="stat-value"><?php echo number_format($currentlyBorrowed); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Overdue Loans</p>
                        <h2 class="stat-value"><?php echo number_format($overdueLuans); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Fines</p>
                        <h2 class="stat-value">Rp <?php echo number_format($totalFines, 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-cash"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card stat-card stat-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Categories</p>
                        <h2 class="stat-value"><?php echo number_format($totalCategories); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-tag"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Books by Category
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up"></i> Monthly Loans (Last 6 Months)
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Books and Recent Loans -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-star"></i> Most Popular Books
            </div>
            <div class="card-body">
                <?php if (!empty($popularBooks)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th class="text-center">Times Borrowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($popularBooks as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?php echo $book['times_borrowed']; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No loan data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> Recent Loans
            </div>
            <div class="card-body">
                <?php if (!empty($recentLoans)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Book</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentLoans as $loan): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($loan['member_name']); ?></td>
                                <td><?php echo htmlspecialchars(substr($loan['book_title'], 0, 30)); ?><?php echo strlen($loan['book_title']) > 30 ? '...' : ''; ?></td>
                                <td><small><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></small></td>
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
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No recent loans.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
// Books by Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($booksByCategory, 'category_name')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($booksByCategory, 'total')); ?>,
            backgroundColor: [
                '#0d6efd', '#6c757d', '#198754', '#ffc107', '#dc3545',
                '#0dcaf0', '#6f42c1', '#fd7e14', '#20c997', '#d63384'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Monthly Loans Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($monthlyLoans, 'month')); ?>,
        datasets: [{
            label: 'Total Loans',
            data: <?php echo json_encode(array_column($monthlyLoans, 'total_loans')); ?>,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>



