<?php
/**
 * Advanced Analytics Dashboard
 * Library Management System
 */

$pageTitle = 'Analytics & Reports';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get analytics data
// Initialize default values
$stats = [
    'total_books' => 0,
    'active_members' => 0,
    'borrowed_books' => 0,
    'overdue_books' => 0,
    'total_fines' => 0,
    'paid_fines' => 0,
    'pending_reservations' => 0
];

$monthlyTrends = [];
$categoryPerformance = [];
$topMembers = [];
$popularBooks = [];
$financialData = [];

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Date range filter (default to last 2 years to include all data)
    $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-2 years'));
    $endDate = $_GET['end_date'] ?? date('Y-m-d');
    
    // Check if advanced tables exist
    $tablesExist = false;
    try {
        $checkStmt = $conn->query("SHOW TABLES LIKE 'fine_payments'");
        $tablesExist = $checkStmt->rowCount() > 0;
    } catch (PDOException $e) {
        $tablesExist = false;
    }
    
    // Overall statistics
    try {
        if ($tablesExist) {
            $stmt = $conn->query("
                SELECT 
                    (SELECT COUNT(*) FROM books) as total_books,
                    (SELECT COUNT(*) FROM members WHERE status = 'active') as active_members,
                    (SELECT COUNT(*) FROM loans WHERE status = 'borrowed') as borrowed_books,
                    (SELECT COUNT(*) FROM loans WHERE status = 'overdue') as overdue_books,
                    COALESCE((SELECT SUM(fine_amount) FROM loans WHERE status = 'returned' AND fine_amount > 0), 0) as total_fines,
                    COALESCE((SELECT SUM(amount) FROM fine_payments), 0) as paid_fines,
                    COALESCE((SELECT COUNT(*) FROM reservations WHERE status = 'pending'), 0) as pending_reservations
            ");
        } else {
            $stmt = $conn->query("
                SELECT 
                    (SELECT COUNT(*) FROM books) as total_books,
                    (SELECT COUNT(*) FROM members WHERE status = 'active') as active_members,
                    (SELECT COUNT(*) FROM loans WHERE status = 'borrowed') as borrowed_books,
                    (SELECT COUNT(*) FROM loans WHERE status = 'overdue') as overdue_books,
                    COALESCE((SELECT SUM(fine_amount) FROM loans WHERE status = 'returned' AND fine_amount > 0), 0) as total_fines,
                    0 as paid_fines,
                    0 as pending_reservations
            ");
        }
        $result = $stmt->fetch();
        if ($result) {
            $stats = array_merge($stats, $result);
        }
    } catch (PDOException $e) {
        // Use default values if query fails
        error_log("Analytics stats query error: " . $e->getMessage());
    }
    
    // Loan trends (show all time data, or last 24 months if too much data)
    try {
        // First, get all time data
        $stmt = $conn->query("
            SELECT 
                DATE_FORMAT(loan_date, '%Y-%m') as month,
                DATE_FORMAT(loan_date, '%b %Y') as month_name,
                COUNT(*) as total_loans,
                COUNT(DISTINCT member_id) as unique_members,
                COUNT(DISTINCT book_id) as unique_books,
                SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned,
                SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue,
                COALESCE(SUM(fine_amount), 0) as fines_collected
            FROM loans
            GROUP BY DATE_FORMAT(loan_date, '%Y-%m')
            ORDER BY month DESC
            LIMIT 24
        ");
        $monthlyTrends = $stmt->fetchAll() ?: [];
        
        // Reverse to show oldest first
        $monthlyTrends = array_reverse($monthlyTrends);
    } catch (PDOException $e) {
        error_log("Monthly trends query error: " . $e->getMessage());
        $monthlyTrends = [];
    }
    
    // Category performance (all time, not filtered by date)
    try {
        $stmt = $conn->query("
            SELECT 
                c.category_name,
                COUNT(DISTINCT b.book_id) as total_books,
                COUNT(l.loan_id) as total_loans,
                AVG(CASE WHEN l.loan_date IS NOT NULL THEN DATEDIFF(IFNULL(l.return_date, CURDATE()), l.loan_date) ELSE NULL END) as avg_loan_days,
                SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed
            FROM categories c
            LEFT JOIN books b ON c.category_id = b.category_id
            LEFT JOIN loans l ON b.book_id = l.book_id
            GROUP BY c.category_id, c.category_name
            ORDER BY total_loans DESC
        ");
        $categoryPerformance = $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Category performance query error: " . $e->getMessage());
        $categoryPerformance = [];
    }
    
    // Member activity (all time, not filtered by date range)
    try {
        $stmt = $conn->query("
            SELECT 
                m.member_code,
                m.full_name,
                COUNT(l.loan_id) as total_loans,
                SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as active_loans,
                SUM(CASE WHEN l.status = 'overdue' THEN 1 ELSE 0 END) as overdue_loans,
                COALESCE(SUM(l.fine_amount), 0) as total_fines,
                MAX(l.loan_date) as last_loan_date
            FROM members m
            LEFT JOIN loans l ON m.member_id = l.member_id
            GROUP BY m.member_id, m.member_code, m.full_name
            HAVING total_loans > 0
            ORDER BY total_loans DESC
            LIMIT 10
        ");
        $topMembers = $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Top members query error: " . $e->getMessage());
        $topMembers = [];
    }
    
    // Book popularity (all time, not filtered by date range)
    try {
        $stmt = $conn->query("
            SELECT 
                b.title,
                b.author,
                c.category_name,
                COUNT(l.loan_id) as times_borrowed,
                COUNT(DISTINCT l.member_id) as unique_borrowers,
                AVG(CASE WHEN l.loan_date IS NOT NULL THEN DATEDIFF(IFNULL(l.return_date, CURDATE()), l.loan_date) ELSE NULL END) as avg_days,
                SUM(CASE WHEN l.status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed
            FROM books b
            INNER JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN loans l ON b.book_id = l.book_id
            GROUP BY b.book_id, b.title, b.author, c.category_name
            HAVING times_borrowed > 0
            ORDER BY times_borrowed DESC
            LIMIT 10
        ");
        $popularBooks = $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Popular books query error: " . $e->getMessage());
        $popularBooks = [];
    }
    
    // Financial summary (only if table exists)
    if ($tablesExist) {
        try {
            $stmt = $conn->prepare("
                SELECT 
                    DATE_FORMAT(payment_date, '%Y-%m') as month,
                    COUNT(*) as total_payments,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COALESCE(AVG(amount), 0) as avg_payment,
                    COUNT(DISTINCT payment_method) as payment_methods
                FROM fine_payments
                WHERE payment_date >= :start_date AND payment_date <= :end_date
                GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
                ORDER BY month DESC
            ");
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);
            $stmt->execute();
            $financialData = $stmt->fetchAll() ?: [];
        } catch (PDOException $e) {
            error_log("Financial data query error: " . $e->getMessage());
            $financialData = [];
        }
    }
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
    // Ensure variables are initialized even on error
    if (!isset($stats) || !is_array($stats)) {
        $stats = [
            'total_books' => 0,
            'active_members' => 0,
            'borrowed_books' => 0,
            'overdue_books' => 0,
            'total_fines' => 0,
            'paid_fines' => 0,
            'pending_reservations' => 0
        ];
    }
}

// Final safety check - ensure $stats is always an array
if (!isset($stats) || !is_array($stats)) {
    $stats = [
        'total_books' => 0,
        'active_members' => 0,
        'borrowed_books' => 0,
        'overdue_books' => 0,
        'total_fines' => 0,
        'paid_fines' => 0,
        'pending_reservations' => 0
    ];
}

// Ensure all required keys exist
$requiredKeys = ['total_books', 'active_members', 'borrowed_books', 'overdue_books', 'total_fines', 'paid_fines', 'pending_reservations'];
foreach ($requiredKeys as $key) {
    if (!isset($stats[$key])) {
        $stats[$key] = 0;
    }
}

// Helper function to safely get stats value
function getStat($stats, $key, $default = 0) {
    return isset($stats[$key]) ? $stats[$key] : $default;
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-graph-up-arrow"></i> Advanced Analytics & Reports</h2>
            <div>
                <button class="btn btn-success" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print Report
                </button>
                <a href="analytics_export.php?start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// Check if advanced tables exist
$advancedTablesExist = false;
try {
    $checkStmt = $conn->query("SHOW TABLES LIKE 'fine_payments'");
    $advancedTablesExist = $checkStmt->rowCount() > 0;
} catch (PDOException $e) {
    $advancedTablesExist = false;
}

if (!$advancedTablesExist):
?>
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info">
            <h5><i class="bi bi-info-circle"></i> Advanced Features Not Installed</h5>
            <p>To enable full analytics features (fine payments, reservations, audit logs), please import the advanced database features:</p>
            <ol>
                <li>Open phpMyAdmin</li>
                <li>Select database <code>library_db</code></li>
                <li>Go to SQL tab</li>
                <li>Import file: <code>database/advanced_features.sql</code></li>
                <li>Run: <code>SET GLOBAL event_scheduler = ON;</code></li>
            </ol>
            <p class="mb-0"><strong>Note:</strong> Basic analytics are still available without advanced features.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Date Range Filter -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="<?php echo $startDate; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="<?php echo $endDate; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Apply Filter
                        </button>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <a href="?start_date=<?php echo date('Y-m-d', strtotime('-2 years')); ?>&end_date=<?php echo date('Y-m-d'); ?>" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-clockwise"></i> Reset to 2 Years
                        </a>
                    </div>
                </form>
                <small class="text-muted mt-2 d-block">
                    <i class="bi bi-info-circle"></i> Default shows last 2 years. Use date filters above to customize the range. Monthly trends and top lists show all-time data.
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Key Metrics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Fines</p>
                        <h2 class="stat-value">Rp <?php echo number_format(getStat($stats, 'total_fines'), 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Paid Fines</p>
                        <h2 class="stat-value">Rp <?php echo number_format(getStat($stats, 'paid_fines'), 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Unpaid Fines</p>
                        <h2 class="stat-value">Rp <?php echo number_format(getStat($stats, 'total_fines') - getStat($stats, 'paid_fines'), 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Pending Reservations</p>
                        <h2 class="stat-value"><?php echo getStat($stats, 'pending_reservations'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-bookmark"></i>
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
                <i class="bi bi-bar-chart"></i> Monthly Loan Trends (Last 24 Months)
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyTrendsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pie-chart"></i> Category Performance
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Chart -->
<?php if (!empty($financialData)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-currency-dollar"></i> Financial Revenue Trend
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="financialChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Top Members & Books -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-trophy"></i> Top 10 Most Active Members
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Total Loans</th>
                                <th>Active</th>
                                <th>Overdue</th>
                                <th>Fines</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topMembers)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <p>No member loan data available.</p>
                                    <small>Members will appear here once they borrow books.</small>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($topMembers as $member): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($member['full_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($member['member_code']); ?></small>
                                </td>
                                <td><span class="badge bg-primary"><?php echo $member['total_loans']; ?></span></td>
                                <td><span class="badge bg-info"><?php echo $member['active_loans']; ?></span></td>
                                <td><span class="badge bg-danger"><?php echo $member['overdue_loans']; ?></span></td>
                                <td class="currency"><?php echo $member['total_fines']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-star"></i> Top 10 Most Popular Books
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Borrowed</th>
                                <th>Borrowers</th>
                                <th>Avg Days</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($popularBooks)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <p>No book loan data available.</p>
                                    <small>Books will appear here once they are borrowed.</small>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($popularBooks as $book): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($book['title']); ?></strong><br>
                                    <small class="text-muted">by <?php echo htmlspecialchars($book['author']); ?></small>
                                </td>
                                <td><span class="badge bg-primary"><?php echo $book['times_borrowed']; ?></span></td>
                                <td><?php echo $book['unique_borrowers']; ?></td>
                                <td><?php echo $book['avg_days'] ? round($book['avg_days']) : '-'; ?> days</td>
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

<!-- Category Performance Table -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Category Performance Analysis
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Total Books</th>
                                <th>Total Loans</th>
                                <th>Avg Loan Days</th>
                                <th>Currently Borrowed</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categoryPerformance)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <p>No category data available.</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($categoryPerformance as $cat): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($cat['category_name']); ?></strong></td>
                                <td><?php echo $cat['total_books'] ?? 0; ?></td>
                                <td><?php echo $cat['total_loans'] ?? 0; ?></td>
                                <td><?php echo ($cat['avg_loan_days'] && $cat['avg_loan_days'] > 0) ? round($cat['avg_loan_days']) : '-'; ?> <?php echo ($cat['avg_loan_days'] && $cat['avg_loan_days'] > 0) ? 'days' : ''; ?></td>
                                <td><span class="badge bg-info"><?php echo $cat['currently_borrowed'] ?? 0; ?></span></td>
                                <td>
                                    <?php
                                    $totalLoans = $cat['total_loans'] ?? 0;
                                    $performance = $totalLoans > 0 ? 'High' : 'Low';
                                    $class = $totalLoans > 10 ? 'success' : ($totalLoans > 5 ? 'warning' : 'secondary');
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>"><?php echo $performance; ?></span>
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

<script>
// Monthly Trends Chart
<?php if (!empty($monthlyTrends)): ?>
const monthlyCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($monthlyTrends, 'month_name')); ?>,
        datasets: [{
            label: 'Total Loans',
            data: <?php echo json_encode(array_column($monthlyTrends, 'total_loans')); ?>,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Unique Members',
            data: <?php echo json_encode(array_column($monthlyTrends, 'unique_members')); ?>,
            borderColor: '#198754',
            backgroundColor: 'rgba(25, 135, 84, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Overdue',
            data: <?php echo json_encode(array_column($monthlyTrends, 'overdue')); ?>,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php else: ?>
document.getElementById('monthlyTrendsChart').parentElement.innerHTML = '<p class="text-muted text-center p-4">No data available for monthly trends.</p>';
<?php endif; ?>

// Category Performance Chart
<?php 
// Filter categories with loans for chart
$categoryChartData = array_filter($categoryPerformance, function($cat) {
    return ($cat['total_loans'] ?? 0) > 0;
});
?>
<?php if (!empty($categoryChartData)): ?>
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($categoryChartData, 'category_name')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($categoryChartData, 'total_loans')); ?>,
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
<?php else: ?>
document.getElementById('categoryChart').parentElement.innerHTML = '<p class="text-muted text-center p-4">No loan data available for category performance.<br><small>Categories will appear here once books are borrowed.</small></p>';
<?php endif; ?>

<?php if (!empty($financialData)): ?>
// Financial Chart
const financialCtx = document.getElementById('financialChart').getContext('2d');
const financialChart = new Chart(financialCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($financialData, 'month')); ?>,
        datasets: [{
            label: 'Revenue (Rp)',
            data: <?php echo json_encode(array_column($financialData, 'total_revenue')); ?>,
            backgroundColor: '#198754',
            borderColor: '#198754',
            borderWidth: 1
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
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>

