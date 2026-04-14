<?php
require 'config.php';

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM Customer WHERE CustomerID = ?");
    $stmt->execute([$id]);
    header("Location: customers.php?msg=deleted");
    exit;
}

// Handle INSERT
if ($_POST) {
    $fname = trim($_POST['FirstName']);
    $lname = trim($_POST['LastName']);
    $email = trim($_POST['Email']);
    $phone = trim($_POST['Phone']);
    $address = trim($_POST['Address']);
    $pass = password_hash('default123', PASSWORD_DEFAULT); // or use real input

    $stmt = $pdo->prepare("INSERT INTO Customer (FirstName, LastName, Email, Phone, Address, PasswordHash) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fname, $lname, $email, $phone, $address, $pass]);
    header("Location: customers.php?msg=added");
    exit;
}

// Fetch all customers
$stmt = $pdo->query("SELECT * FROM Customer ORDER BY CustomerID DESC");
$customers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .form-container { max-width: 700px; margin: auto; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users text-primary"></i> Customers</h2>
        <a href="index.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Record <?= $_GET['msg'] === 'deleted' ? 'deleted' : 'added' ?> successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Insert Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle"></i> Add New Customer
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="FirstName" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="LastName" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="Email" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Phone</label>
                    <input type="text" name="Phone" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="Address" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <i class="fas fa-table"></i> All Customers (<?= count($customers) ?>)
        </div>
        <div class="card-body">
            <?php if ($customers): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $c): ?>
                                <tr>
                                    <td><?= htmlspecialchars($c['CustomerID']) ?></td>
                                    <td><?= htmlspecialchars($c['FirstName'] . ' ' . $c['LastName']) ?></td>
                                    <td><?= htmlspecialchars($c['Email']) ?></td>
                                    <td><?= htmlspecialchars($c['Phone']) ?></td>
                                    <td><?= htmlspecialchars($c['Address']) ?></td>
                                    <td>
                                        <a href="?delete=<?= $c['CustomerID'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this customer?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No customers found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>