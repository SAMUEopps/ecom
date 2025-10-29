<?php include '../includes/header.php'; 
if(!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if(!$product) {
    echo "<p>Product not found</p>";
    include '../includes/footer.php';
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $quantity = $_POST['quantity'];
    
    // Check if item already in cart
    $check_stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check_stmt->execute([$_SESSION['user_id'], $product_id]);
    
    if($check_stmt->rowCount() > 0) {
        $update_stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $update_stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
    } else {
        $insert_stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert_stmt->execute([$_SESSION['user_id'], $product_id, $quantity]);
    }
    
    echo "<p class='success'>Product added to cart!</p>";
}
?>
<div class="product-detail">
    <div class="product-image">
        <img src="../images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
    </div>
    <div class="product-info">
        <h1><?php echo $product['name']; ?></h1>
        <p class="price">$<?php echo $product['price']; ?></p>
        <p class="description"><?php echo $product['description']; ?></p>
        <p class="stock">In Stock: <?php echo $product['stock']; ?></p>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <form method="POST" class="add-to-cart-form">
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Login</a> to add products to cart</p>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>