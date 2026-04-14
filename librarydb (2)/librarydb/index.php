<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-book-open me-2"></i>Bookstore Management System
        </h1>
        <p class="lead text-muted">CSE 424 - Database Project</p>
    </div>

    <div class="row g-4">
        <?php
        $tables = [
            ['name' => 'Customer', 'file' => 'customers.php', 'icon' => 'fa-users'],
            ['name' => 'Category', 'file' => 'categories.php', 'icon' => 'fa-tags'],
            ['name' => 'Book', 'file' => 'books.php', 'icon' => 'fa-book'],
            ['name' => 'Order', 'file' => 'orders.php', 'icon' => 'fa-shopping-cart'],
            ['name' => 'OrderItem', 'file' => 'orderitems.php', 'icon' => 'fa-list'],
            ['name' => 'Review', 'file' => 'reviews.php', 'icon' => 'fa-star']
        ];
        foreach ($tables as $table): ?>
            <div class="col-md-4">
                <a href="<?= $table['file'] ?>" class="text-decoration-none">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="fs-1 mb-3 text-primary">
                                <i class="<?= $table['icon'] ?>"></i>
                            </div>
                            <h5 class="card-title"><?= $table['name'] ?></h5>
                            <p class="text-muted">View, Add, Delete Records</p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>