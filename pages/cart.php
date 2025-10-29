<?php include '../includes/header.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle quantity updates
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach($_POST['quantities'] as $cart_id => $quantity) {
        if($quantity <= 0) {
            $delete_stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $delete_stmt->execute([$cart_id, $user_id]);
        } else {
            $update_stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $update_stmt->execute([$quantity, $cart_id, $user_id]);
        }
    }
}

// Handle item removal
if(isset($_GET['remove'])) {
    $delete_stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $delete_stmt->execute([$_GET['remove'], $user_id]);
}

$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.image, p.stock 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total = 0;
?>
<h2>Shopping Cart</h2>
<?php if(count($cart_items) > 0): ?>
    <form method="POST">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cart_items as $item): 
                    $item_total = $item['price'] * $item['quantity'];
                    $total += $item_total;
                ?>
                    <tr>
                        <td>
                            <img src="../images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-image">
                            <?php echo $item['name']; ?>
                        </td>
                        <td>$<?php echo $item['price']; ?></td>
                        <td>
                            <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                                   value="<?php echo $item['quantity']; ?>" min="0" max="<?php echo $item['stock']; ?>">
                        </td>
                        <td>$<?php echo number_format($item_total, 2); ?></td>
                        <td>
                            <a href="?remove=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td colspan="2"><strong>$<?php echo number_format($total, 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="cart-actions">
            <button type="submit" name="update_cart" class="btn">Update Cart</button>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    </form>
<?php else: ?>
    <p>Your cart is empty. <a href="products.php">Continue shopping</a></p>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>