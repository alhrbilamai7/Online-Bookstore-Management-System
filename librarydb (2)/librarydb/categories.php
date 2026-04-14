<?php
require 'config.php';

if (isset($_GET['delete'])) {
$id = (int)$_GET['delete'];
$stmt = $pdo->prepare("DELETE FROM Category WHERE CategoryID = ?");
$stmt->execute([$id]);
header("Location: categories.php?msg=deleted");
exit;
}

if ($_POST) {
$name = trim($_POST['CategoryName']);
$stmt = $pdo->prepare("INSERT INTO Category (CategoryName) VALUES (?)");
$stmt->execute([$name]);
header("Location: categories.php?msg=added");
exit;
}

$stmt = $pdo->query("SELECT * FROM Category ORDER BY CategoryName");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Categories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style> body { background: #f8f9fa; } </style>
</head>
<body>
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-4">
<h2><i class="fas fa-tags text-primary"></i> Categories</h2>
<a href="index.php" class="btn btn-outline-secondary">← Back</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
Category <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?>!
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card mb-4 shadow-sm">
<div class="card-header bg-primary text-white">
<i class="fas fa-plus-circle"></i> Add New Category
</div>
<div class="card-body">
<form method="POST">
<div class="mb-3">
<input type="text" name="CategoryName" class="form-control" placeholder="Category Name (e.g., Fiction)" required>
</div>
<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save</button>
</form>
</div>
</div>

<div class="card shadow-sm">
<div class="card-header bg-light"><i class="fas fa-table"></i> All Categories (<?= count($categories) ?>)</div>
<div class="card-body">
<?php if ($categories): ?>
<div class="table-responsive">
<table class="table table-hover">
<thead class="table-light"><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($categories as $cat): ?>
<tr>
<td><?= htmlspecialchars($cat['CategoryID']) ?></td>
<td><?= htmlspecialchars($cat['CategoryName']) ?></td>
<td>
<a href="?delete=<?= $cat['CategoryID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">
<i class="fas fa-trash"></i>
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-muted">No categories.</p>
<?php endif; ?>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>