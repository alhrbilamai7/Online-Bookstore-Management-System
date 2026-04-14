<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM OrderItem WHERE OrderItemID = ?");
    $stmt->execute([$id]);
    header("Location: orderitems.php?msg=deleted");
    exit;
}

if ($_POST) {
    $order_id = (int)$_POST['OrderID'];
    $book_id = (int)$_POST['BookID'];
    $qty = (int)$_POST['Quantity'];
    $price = (float)$_POST['PriceAtPurchase'];

    $stmt = $pdo->prepare("INSERT INTO OrderItem (OrderID, BookID, Quantity, PriceAtPurchase) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $book_id, $qty, $price]);
    header("Location: orderitems.php?msg=added");
    exit;
}

$orders = $pdo->query("SELECT OrderID FROM `Order` ORDER BY OrderID")->fetchAll();
$books = $pdo->query("SELECT BookID, Title, Author FROM Book ORDER BY Title")->fetchAll();

$stmt = $pdo->prepare("
    SELECT oi.*, 
           CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
           b.Title AS BookTitle,
           o.OrderID
    FROM OrderItem oi
    JOIN `Order` o ON oi.OrderID = o.OrderID
    JOIN Customer c ON o.CustomerID = c.CustomerID
    JOIN Book b ON oi.BookID = b.BookID
    ORDER BY oi.OrderItemID DESC
");
$stmt->execute();
$orderitems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Order Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { background: #f8f9fa; } </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-list text-primary"></i> Order Items</h2>
        <a href="index.php" class="btn btn-outline-secondary">← Back</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Item <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?>!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle"></i> Add New Order Item
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label>Order ID *</label>
                    <select name="OrderID" class="form-select" required>
                        <option value="">-- Select Order --</option>
                        <?php foreach ($orders as $o): ?>
                            <option value="<?= $o['OrderID'] ?>"><?= $o['OrderID'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Book *</label>
                    <select name="BookID" class="form-select" required>
                        <option value="">-- Select Book --</option>
                        <?php foreach ($books as $b): ?>
                            <option value="<?= $b['BookID'] ?>"><?= htmlspecialchars($b['Title'] . ' by ' . $b['Author']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Quantity *</label>
                    <input type="number" name="Quantity" class="form-control" min="1" value="1" required>
                </div>
                <div class="col-md-6">
                    <label>Price at Purchase ($)*</label>
                    <input type="number" step="0.01" name="PriceAtPurchase" class="form-control" min="0.01" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Item</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light"><i class="fas fa-table"></i> All Order Items (<?= count($orderitems) ?>)</div>
        <div class="card-body">
            <?php if ($orderitems): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Book</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Customer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderitems as $oi): ?>
                                <tr>
                                    <td><?= $oi['OrderItemID'] ?></td>
                                    <td><?= $oi['OrderID'] ?></td>
                                    <td><?= htmlspecialchars($oi['BookTitle']) ?></td>
                                    <td><?= $oi['Quantity'] ?></td>
                                    <td>$<?= number_format($oi['PriceAtPurchase'], 2) ?></td>
                                    <td><?= htmlspecialchars($oi['CustomerName']) ?></td>
                                    <td>
                                        <a href="?delete=<?= $oi['OrderItemID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No order items.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>