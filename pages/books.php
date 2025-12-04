<?php
/**
 * Books Management
 * Library Management System
 */

$pageTitle = 'Books';
require_once '../config/database.php';
require_once '../includes/header.php';

// Get all books with category information
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Search and filter
    $search = $_GET['search'] ?? '';
    $category = $_GET['category'] ?? '';
    
    $query = "
        SELECT b.*, c.category_name 
        FROM books b
        INNER JOIN categories c ON b.category_id = c.category_id
        WHERE 1=1
    ";
    $params = [];
    
    if (!empty($search)) {
        $query .= " AND (b.isbn LIKE :search OR b.title LIKE :search OR b.author LIKE :search OR b.publisher LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }
    
    if (!empty($category)) {
        $query .= " AND b.category_id = :category";
        $params[':category'] = $category;
    }
    
    $query .= " ORDER BY b.title ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $books = $stmt->fetchAll();
    
    // Get categories for filter
    $stmt = $conn->query("SELECT * FROM categories ORDER BY category_name");
    $categories = $stmt->fetchAll();
    
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-book"></i> Books Management</h2>
            <a href="book_form.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Book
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
                            <input type="text" class="form-control" name="search" placeholder="Search by ISBN, title, author, publisher..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>" <?php echo $category == $cat['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button>
                        <a href="books.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                        <button type="button" class="btn btn-success btn-export-csv"><i class="bi bi-file-earmark-excel"></i> Export CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Books Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Books List (<?php echo count($books); ?> records)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover data-table" id="booksTable">
                        <thead>
                            <tr>
                                <th>ISBN</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Publisher</th>
                                <th>Year</th>
                                <th>Category</th>
                                <th>Qty</th>
                                <th>Available</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($book['isbn']); ?></code></td>
                                <td><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo htmlspecialchars($book['publisher']); ?></td>
                                <td><?php echo $book['publication_year']; ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($book['category_name']); ?></span></td>
                                <td><?php echo $book['quantity']; ?></td>
                                <td>
                                    <?php
                                    $availClass = $book['available_quantity'] > 0 ? 'text-success' : 'text-danger';
                                    ?>
                                    <strong class="<?php echo $availClass; ?>"><?php echo $book['available_quantity']; ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($book['location']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="book_view.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="book_form.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="book_delete.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-danger btn-delete" data-bs-toggle="tooltip" title="Delete">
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



