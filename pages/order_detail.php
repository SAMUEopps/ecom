<?php 
include '../includes/header.php'; 

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] == 'admin');

// Debug: Check if we're getting the order ID
// echo "Order ID: " . $order_id . "<br>";
// echo "User ID: " . $user_id . "<br>";
// echo "Is Admin: " . ($is_admin ? 'Yes' : 'No') . "<br>";

// Get order details - FIXED THE QUERY
if($is_admin) {
    $stmt = $pdo->prepare("
        SELECT o.*, u.username, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
}

$order = $stmt->fetch();

// Debug: Check what we fetched
// echo "Order found: " . ($order ? 'Yes' : 'No') . "<br>";
// if($order) {
//     echo "Order ID: " . $order['id'] . "<br>";
//     echo "User ID: " . $order['user_id'] . "<br>";
// }

if(!$order) {
    echo "<div class='container'><p class='error'>Order not found or you don't have permission to view this order.</p>";
    echo "<a href='orders.php' class='btn'>Back to Orders</a></div>";
    include '../includes/footer.php';
    exit();
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Debug: Check order items
// echo "Order items count: " . count($order_items) . "<br>";
?>
<div class="order-detail-container">
    <h2>Order Details #<?php echo $order['id']; ?></h2>
    
    <?php if($is_admin): ?>
        <div class="customer-info">
            <h3>Customer Information</h3>
            <p><strong>Username:</strong> <?php echo $order['username']; ?></p>
            <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
            <p><strong>Customer ID:</strong> <?php echo $order['user_id']; ?></p>
        </div>
    <?php endif; ?>
    
    <div class="order-info">
        <h3>Order Information</h3>
        <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
        <p><strong>Status:</strong> <span class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
        <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
    </div>
    
    <div class="order-items">
        <h3>Order Items</h3>
        <?php if(count($order_items) > 0): ?>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order_items as $item): ?>
                        <tr>
                            <td>
                                <img src="<?php echo $base_path; ?>/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="product-thumbnail">
                                <?php echo $item['name']; ?>
                            </td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" align="right"><strong>Total:</strong></td>
                        <td><strong>$<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p>No items found for this order.</p>
        <?php endif; ?>
    </div>
    
    <div class="order-actions">
        <a href="orders.php" class="btn">Back to Orders</a>
        <?php if($is_admin): ?>
            <a href="admin/orders.php" class="btn">Manage All Orders</a>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>