<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM `Order` WHERE OrderID = ?");
    $stmt->execute([$id]);
    header("Location: orders.php?msg=deleted");
    exit;
}

if ($_POST) {
    $customer_id = (int)$_POST['CustomerID'];
    $total = (float)$_POST['TotalAmount'];
    $status = $_POST['Status'];
    $address = trim($_POST['ShippingAddress']);

    $stmt = $pdo->prepare("INSERT INTO `Order` (CustomerID, TotalAmount, Status, ShippingAddress) VALUES (?, ?, ?, ?)");
    $stmt->execute([$customer_id, $total, $status, $address]);
    header("Location: orders.php?msg=added");
    exit;
}

// Fetch customers for dropdown
$customers = $pdo->query("SELECT CustomerID, FirstName, LastName FROM Customer")->fetchAll();

// Fetch all orders with customer name
$stmt = $pdo->prepare("
    SELECT o.*, CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName 
    FROM `Order` o 
    JOIN Customer c ON o.CustomerID = c.CustomerID 
    ORDER BY o.OrderID DESC
");
$stmt->execute();
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { background: #f8f9fa; } </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-shopping-cart text-primary"></i> Orders</h2>
        <a href="index.php" class="btn btn-outline-secondary">← Back</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Order <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?>!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle"></i> Add New Order
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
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
                    <label>Total Amount ($)*</label>
                    <input type="number" step="0.01" name="TotalAmount" class="form-control" min="0.01" required>
                </div>
                <div class="col-12">
                    <label>Shipping Address *</label>
                    <input type="text" name="ShippingAddress" class="form-control" required>
                </div>
                <div class="col-12">
                    <label>Status</label>
                    <select name="Status" class="form-select">
                        <option value="Pending">Pending</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Order</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light"><i class="fas fa-table"></i> All Orders (<?= count($orders) ?>)</div>
        <div class="card-body">
            <?php if ($orders): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><?= $o['OrderID'] ?></td>
                                    <td><?= htmlspecialchars($o['CustomerName']) ?></td>
                                    <td>$<?= number_format($o['TotalAmount'], 2) ?></td>
                                    <td><span class="badge bg-<?= $o['Status'] === 'Delivered' ? 'success' : ($o['Status'] === 'Cancelled' ? 'danger' : 'warning') ?>"><?= $o['Status'] ?></span></td>
                                    <td><?= date('Y-m-d', strtotime($o['OrderDate'])) ?></td>
                                    <td>
                                        <a href="?delete=<?= $o['OrderID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete order?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No orders.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>