<?php include '../includes/header.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] == 'admin');

if($is_admin) {
    $stmt = $pdo->query("
        SELECT o.*, u.username 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC
    ");
} else {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
}
$orders = $stmt->fetchAll();
?>
<h2><?php echo $is_admin ? 'All Orders' : 'My Orders'; ?></h2>
<?php if(count($orders) > 0): ?>
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <?php if($is_admin): ?><th>Customer</th><?php endif; ?>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <?php if($is_admin): ?><td><?php echo $order['username']; ?></td><?php endif; ?>
                    <td>$<?php echo $order['total_amount']; ?></td>
                    <td><?php echo ucfirst($order['status']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn">View Details</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No orders found.</p>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>