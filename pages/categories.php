<?php
/**
 * Categories Management
 * Library Management System
 */

$pageTitle = 'Categories';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get all categories with book count
try {
    $db = new Database();
    $conn = $db->connect();
    
    $search = $_GET['search'] ?? '';
    
    $query = "
        SELECT c.*, COUNT(b.book_id) as book_count
        FROM categories c
        LEFT JOIN books b ON c.category_id = b.category_id
    ";
    
    if (!empty($search)) {
        $query .= " WHERE c.category_name LIKE :search OR c.description LIKE :search";
    }
    
    $query .= " GROUP BY c.category_id ORDER BY c.category_name";
    
    $stmt = $conn->prepare($query);
    
    if (!empty($search)) {
        $searchParam = '%' . $search . '%';
        $stmt->bindParam(':search', $searchParam);
    }
    
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-tag"></i> Categories Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="bi bi-plus-circle"></i> Add New Category
            </button>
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
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search categories..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Search</button>
                        <a href="categories.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Categories Grid -->
<div class="row">
    <?php foreach ($categories as $category): ?>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-tag-fill text-primary"></i>
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </h5>
                    <span class="badge bg-primary"><?php echo $category['book_count']; ?> books</span>
                </div>
                <p class="card-text text-muted small">
                    <?php echo htmlspecialchars($category['description'] ?: 'No description'); ?>
                </p>
                <hr>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-warning" 
                            onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <a href="category_delete.php?id=<?php echo $category['category_id']; ?>" 
                       class="btn btn-sm btn-danger btn-delete"
                       <?php echo $category['book_count'] > 0 ? 'onclick="return confirm(\'This category has ' . $category['book_count'] . ' books. Are you sure you want to delete it?\');"' : ''; ?>>
                        <i class="bi bi-trash"></i> Delete
                    </a>
                    <a href="books.php?category=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-info">
                        <i class="bi bi-book"></i> View Books
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if (empty($categories)): ?>
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> No categories found.
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Category Modal (Add/Edit) -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="category_save.php">
                <div class="modal-body">
                    <input type="hidden" id="category_id" name="category_id">
                    
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="category_name" name="category_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(category) {
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('category_id').value = category.category_id;
    document.getElementById('category_name').value = category.category_name;
    document.getElementById('description').value = category.description || '';
    
    var modal = new bootstrap.Modal(document.getElementById('categoryModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('categoryModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('modalTitle').textContent = 'Add New Category';
    document.getElementById('category_id').value = '';
    document.getElementById('category_name').value = '';
    document.getElementById('description').value = '';
});
</script>

<?php require_once '../includes/footer.php'; ?>



