<?php
require 'config.php';

// Handle DELETE
if (isset($_GET['delete'])) {
$id = (int)$_GET['delete'];
$stmt = $pdo->prepare("DELETE FROM Book WHERE BookID = ?");
$stmt->execute([$id]);
header("Location: books.php?msg=deleted");
exit;
}

// Handle INSERT
if ($_POST) {
$title = trim($_POST['Title']);
$author = trim($_POST['Author']);
$isbn = trim($_POST['ISBN']);
$price = (float)$_POST['Price'];
$stock = (int)$_POST['StockQuantity'];
$year = (int)$_POST['PublishedYear'];
$category_id = (int)$_POST['CategoryID'];

$stmt = $pdo->prepare("INSERT INTO Book (Title, Author, ISBN, Price, StockQuantity, PublishedYear, CategoryID) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$title, $author, $isbn, $price, $stock, $year, $category_id]);
header("Location: books.php?msg=added");
exit;
}

// Fetch all categories for dropdown
$categories = $pdo->query("SELECT * FROM Category ORDER BY CategoryName")->fetchAll();

// Fetch all books with category name
$stmt = $pdo->prepare("
SELECT b.*, c.CategoryName 
FROM Book b 
LEFT JOIN Category c ON b.CategoryID = c.CategoryID 
ORDER BY b.BookID DESC
");
$stmt->execute();
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { background: #f8f9fa; }
.form-container { max-width: 800px; margin: auto; }
.table-responsive { margin-top: 15px; }
</style>
</head>
<body>
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-4">
<h2><i class="fas fa-book text-primary"></i> Books</h2>
<a href="index.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
Book <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?> successfully!
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Insert Form -->
<div class="card mb-4 shadow-sm">
<div class="card-header bg-primary text-white">
<i class="fas fa-plus-circle"></i> Add New Book
</div>
<div class="card-body">
<form method="POST" class="row g-3">
<div class="col-md-6">
<label class="form-label">Title *</label>
<input type="text" name="Title" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Author *</label>
<input type="text" name="Author" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">ISBN</label>
<input type="text" name="ISBN" class="form-control" placeholder="978-3-16-148410-0">
</div>
<div class="col-md-3">
<label class="form-label">Price ($)*</label>
<input type="number" step="0.01" name="Price" class="form-control" min="0.01" required>
</div>
<div class="col-md-3">
<label class="form-label">Stock</label>
<input type="number" name="StockQuantity" class="form-control" min="0" value="0">
</div>
<div class="col-md-4">
<label class="form-label">Published Year</label>
<input type="number" name="PublishedYear" class="form-control" min="1800" max="2025" value="<?= date('Y') ?>">
</div>
<div class="col-md-8">
<label class="form-label">Category *</label>
<select name="CategoryID" class="form-select" required>
<option value="">-- Select Category --</option>
<?php foreach ($categories as $cat): ?>
<option value="<?= $cat['CategoryID'] ?>"><?= htmlspecialchars($cat['CategoryName']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="col-12">
<button type="submit" class="btn btn-success">
<i class="fas fa-save"></i> Save Book
</button>
</div>
</form>
</div>
</div>

<!-- Data Table -->
<div class="card shadow-sm">
<div class="card-header bg-light">
<i class="fas fa-table"></i> All Books (<?= count($books) ?>)
</div>
<div class="card-body">
<?php if ($books): ?>
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Price</th>
<th>Stock</th>
<th>Category</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($books as $b): ?>
<tr>
<td><?= htmlspecialchars($b['BookID']) ?></td>
<td><?= htmlspecialchars($b['Title']) ?></td>
<td><?= htmlspecialchars($b['Author']) ?></td>
<td>$<?= number_format($b['Price'], 2) ?></td>
<td><?= $b['StockQuantity'] ?></td>
<td><?= htmlspecialchars($b['CategoryName'] ?? '—') ?></td>
<td>
<a href="?delete=<?= $b['BookID'] ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('⚠️ Are you sure you want to delete this book?\nThis will also delete all related order items and reviews!');">
<i class="fas fa-trash"></i> Delete
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-muted">No books found. Add one above!</p>
<?php endif; ?>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>