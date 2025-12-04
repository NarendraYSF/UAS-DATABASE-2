<?php
/**
 * Members Management
 * Library Management System
 */

$pageTitle = 'Members';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get all members
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Search and filter
    $search = $_GET['search'] ?? '';
    $status = $_GET['status'] ?? '';
    
    $query = "SELECT * FROM members WHERE 1=1";
    $params = [];
    
    if (!empty($search)) {
        $query .= " AND (member_code LIKE :search OR full_name LIKE :search OR email LIKE :search OR phone LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }
    
    if (!empty($status)) {
        $query .= " AND status = :status";
        $params[':status'] = $status;
    }
    
    $query .= " ORDER BY member_id DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $members = $stmt->fetchAll();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Members Management</h2>
            <a href="member_form.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Member
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search by code, name, email, phone..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo $status === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button>
                        <a href="members.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                        <button type="button" class="btn btn-success btn-export-csv"><i class="bi bi-file-earmark-excel"></i> Export CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Members Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Members List (<?php echo count($members); ?> records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover data-table" id="membersTable">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Join Date</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $member): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($member['member_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($member['email']); ?></td>
                                <td><?php echo htmlspecialchars($member['phone']); ?></td>
                                <td><?php echo date('d M Y', strtotime($member['join_date'])); ?></td>
                                <td><?php echo date('d M Y', strtotime($member['expiry_date'])); ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch ($member['status']) {
                                        case 'active': $statusClass = 'bg-success'; break;
                                        case 'inactive': $statusClass = 'bg-secondary'; break;
                                        case 'suspended': $statusClass = 'bg-danger'; break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($member['status']); ?></span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="member_view.php?id=<?php echo $member['member_id']; ?>" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="member_form.php?id=<?php echo $member['member_id']; ?>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="member_delete.php?id=<?php echo $member['member_id']; ?>" class="btn btn-sm btn-danger btn-delete" data-bs-toggle="tooltip" title="Delete">
                                            <i class="bi bi-trash"></i>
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

<?php require_once '../includes/footer.php'; ?>



