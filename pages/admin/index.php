<?php 
include '../../includes/header.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get stats for dashboard
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'pending'")->fetchColumn();
?>
<div class="admin-dashboard">
    <h2>Admin Dashboard</h2>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p class="stat-number"><?php echo $total_products; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Orders</h3>
            <p class="stat-number"><?php echo $total_orders; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Users</h3>
            <p class="stat-number"><?php echo $total_users; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p class="stat-number">$<?php echo number_format($revenue ?: 0, 2); ?></p>
        </div>
    </div>
    
    <div class="admin-links">
        <a href="products.php" class="admin-link-card">
            <h3>Manage Products</h3>
            <p>Add, edit, or remove products</p>
        </a>
        <a href="../orders.php" class="admin-link-card">
            <h3>View Orders</h3>
            <p>Manage customer orders</p>
        </a>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>