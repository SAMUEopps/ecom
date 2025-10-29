<?php
session_start();
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple E-commerce</title>
    <link rel="stylesheet" href="/ecommerce/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="/ecommerce/index.php" class="nav-logo">E-Shop</a>
            <div class="nav-menu">
                <a href="/ecommerce/index.php">Home</a>
                <a href="/ecommerce/pages/products.php">Products</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/ecommerce/pages/cart.php">Cart</a>
                    <a href="/ecommerce/pages/orders.php">My Orders</a>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="/ecommerce/pages/admin/">Admin Panel</a>
                    <?php endif; ?>
                    <a href="/ecommerce/includes/logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
                <?php else: ?>
                    <a href="/ecommerce/pages/login.php">Login</a>
                    <a href="/ecommerce/pages/register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container">
