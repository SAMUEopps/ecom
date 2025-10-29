<?php include '../includes/header.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.stock 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if(count($cart_items) == 0) {
    header("Location: cart.php");
    exit();
}

$total = 0;
foreach($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Handle order placement
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Create order
        $order_stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $order_stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();
        
        // Add order items and update stock
        foreach($cart_items as $item) {
            $order_item_stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            $order_item_stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
            
            // Update product stock
            $update_stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $update_stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        $clear_stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear_stmt->execute([$user_id]);
        
        $pdo->commit();
        
        echo "<div class='success-message'>";
        echo "<h3>Order Placed Successfully!</h3>";
        echo "<p>Your order ID is: #" . $order_id . "</p>";
        echo "<p>Total Amount: $" . number_format($total, 2) . "</p>";
        echo "<a href='orders.php' class='btn'>View Your Orders</a>";
        echo "</div>";
        
        include '../includes/footer.php';
        exit();
        
    } catch(Exception $e) {
        $pdo->rollBack();
        echo "<p class='error'>Error placing order: " . $e->getMessage() . "</p>";
    }
}
?>
<h2>Checkout</h2>
<div class="checkout-container">
    <div class="order-summary">
        <h3>Order Summary</h3>
        <?php foreach($cart_items as $item): ?>
            <div class="order-item">
                <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
            </div>
        <?php endforeach; ?>
        <div class="order-total">
            <strong>Total: $<?php echo number_format($total, 2); ?></strong>
        </div>
    </div>
    
    <form method="POST" class="checkout-form">
        <h3>Shipping Information</h3>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="zip_code" placeholder="ZIP Code" required>
        
        <h3>Payment Information</h3>
        <input type="text" name="card_number" placeholder="Card Number" required>
        <input type="text" name="expiry_date" placeholder="MM/YY" required>
        <input type="text" name="cvv" placeholder="CVV" required>
        
        <button type="submit" class="btn btn-primary">Place Order</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>