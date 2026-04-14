<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM Review WHERE ReviewID = ?");
    $stmt->execute([$id]);
    header("Location: reviews.php?msg=deleted");
    exit;
}

if ($_POST) {
    $book_id = (int)$_POST['BookID'];
    $customer_id = (int)$_POST['CustomerID'];
    $rating = (int)$_POST['Rating'];
    $comment = trim($_POST['Comment']);

    $stmt = $pdo->prepare("INSERT INTO Review (BookID, CustomerID, Rating, Comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$book_id, $customer_id, $rating, $comment]);
    header("Location: reviews.php?msg=added");
    exit;
}

$books = $pdo->query("SELECT BookID, Title FROM Book ORDER BY Title")->fetchAll();
$customers = $pdo->query("SELECT CustomerID, FirstName, LastName FROM Customer ORDER BY FirstName")->fetchAll();

$stmt = $pdo->prepare("
    SELECT r.*, 
           b.Title AS BookTitle,
           CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName
    FROM Review r
    JOIN Book b ON r.BookID = b.BookID
    JOIN Customer c ON r.CustomerID = c.CustomerID
    ORDER BY r.ReviewID DESC
");
$stmt->execute();
$reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { background: #f8f9fa; } </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-star text-primary"></i> Reviews</h2>
        <a href="index.php" class="btn btn-outline-secondary">← Back</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Review <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?>!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle"></i> Add New Review
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label>Book *</label>
                    <select name="BookID" class="form-select" required>
                        <option value="">-- Select Book --</option>
                        <?php foreach ($books as $b): ?>
                            <option value="<?= $b['BookID'] ?>"><?= htmlspecialchars($b['Title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Customer *</label>
                    <select name="CustomerID" class="form-select" required>
                        <option value="">-- Select Customer --</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['CustomerID'] ?>"><?= htmlspecialchars($c['FirstName'] . ' ' . $c['LastName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Rating *</label>
                    <select name="Rating" class="form-select" required>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Good</option>
                        <option value="3">3 - Average</option>
                        <option value="2">2 - Poor</option>
                        <option value="1">1 - Terrible</option>
                    </select>
                </div>
                <div class="col-12">
                    <label>Comment</label>
                    <textarea name="Comment" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Review</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light"><i class="fas fa-table"></i> All Reviews (<?= count($reviews) ?>)</div>
        <div class="card-body">
            <?php if ($reviews): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Book</th>
                                <th>Customer</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $r): ?>
                                <tr>
                                    <td><?= $r['ReviewID'] ?></td>
                                    <td><?= htmlspecialchars($r['BookTitle']) ?></td>
                                    <td><?= htmlspecialchars($r['CustomerName']) ?></td>
                                    <td>
                                        <span class="text-warning">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-<?= $i <= $r['Rating'] ? 'star' : 'star-o' ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($r['Comment']) ?></td>
                                    <td>
                                        <a href="?delete=<?= $r['ReviewID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete review?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No reviews.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>