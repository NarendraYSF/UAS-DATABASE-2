<?php
/**
 * Book Form (Add/Edit)
 * Library Management System
 */

$pageTitle = 'Book Form';
require_once '../config/database.php';
require_once '../includes/header.php';

$isEdit = isset($_GET['id']);
$bookId = $_GET['id'] ?? null;
$book = null;

// Get categories
try {
    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->query("SELECT * FROM categories ORDER BY category_name");
    $categories = $stmt->fetchAll();
    
    // Get book data for edit
    if ($isEdit) {
        $stmt = $conn->prepare("SELECT * FROM books WHERE book_id = :id");
        $stmt->bindParam(':id', $bookId);
        $stmt->execute();
        $book = $stmt->fetch();
        
        if (!$book) {
            setFlashMessage('danger', 'Book not found.');
            header('Location: books.php');
            exit();
        }
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Error: ' . $e->getMessage());
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = trim($_POST['isbn']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $publicationYear = $_POST['publication_year'];
    $categoryId = $_POST['category_id'];
    $quantity = $_POST['quantity'];
    $availableQuantity = $_POST['available_quantity'];
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        if ($isEdit) {
            // Update existing book
            $stmt = $conn->prepare("
                UPDATE books SET 
                    isbn = :isbn,
                    title = :title,
                    author = :author,
                    publisher = :publisher,
                    publication_year = :publication_year,
                    category_id = :category_id,
                    quantity = :quantity,
                    available_quantity = :available_quantity,
                    location = :location,
                    description = :description
                WHERE book_id = :id
            ");
            $stmt->bindParam(':id', $bookId);
        } else {
            // Insert new book
            $stmt = $conn->prepare("
                INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description)
                VALUES (:isbn, :title, :author, :publisher, :publication_year, :category_id, :quantity, :available_quantity, :location, :description)
            ");
        }
        
        $stmt->bindParam(':isbn', $isbn);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':publisher', $publisher);
        $stmt->bindParam(':publication_year', $publicationYear);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':available_quantity', $availableQuantity);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':description', $description);
        
        if ($stmt->execute()) {
            $message = $isEdit ? 'Book updated successfully!' : 'Book added successfully!';
            setFlashMessage('success', $message);
            header('Location: books.php');
            exit();
        }
    } catch (PDOException $e) {
        setFlashMessage('danger', 'Error: ' . $e->getMessage());
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-book"></i> <?php echo $isEdit ? 'Edit Book' : 'Add New Book'; ?></h2>
            <a href="books.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text"></i> Book Information
            </div>
            <div class="card-body">
                <form method="POST" action="" data-validation="true">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo $book['isbn'] ?? ''; ?>" required
                                   <?php echo $isEdit ? 'readonly' : ''; ?>>
                            <div class="invalid-feedback">ISBN must be 10 or 13 characters</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo $book['title'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   value="<?php echo $book['author'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="publisher" name="publisher" 
                                   value="<?php echo $book['publisher'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="publication_year" class="form-label">Publication Year</label>
                            <input type="number" class="form-control" id="publication_year" name="publication_year" 
                                   value="<?php echo $book['publication_year'] ?? date('Y'); ?>" min="1000" max="<?php echo date('Y'); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['category_id']; ?>" 
                                    <?php echo ($book['category_id'] ?? '') == $cat['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Total Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="<?php echo $book['quantity'] ?? 1; ?>" min="1" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="available_quantity" class="form-label">Available Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="available_quantity" name="available_quantity" 
                                   value="<?php echo $book['available_quantity'] ?? 1; ?>" min="0" required>
                            <small class="text-muted">Number of copies available for borrowing</small>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="location" class="form-label">Shelf Location</label>
                            <input type="text" class="form-control" id="location" name="location" 
                                   value="<?php echo $book['location'] ?? ''; ?>" placeholder="e.g., A-101">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo $book['description'] ?? ''; ?></textarea>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="books.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> <?php echo $isEdit ? 'Update' : 'Save'; ?> Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>



