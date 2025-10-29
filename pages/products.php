<?php include '../includes/header.php'; ?>
<h2>All Products</h2>
<div class="products-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM products");
    while($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="product-card">
            <img src="/ecommerce/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            <h3><?php echo $product['name']; ?></h3>
            <p class="price">$<?php echo $product['price']; ?></p>
            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
        </div>
    <?php endwhile; ?>
</div>
<?php include '../includes/footer.php'; ?>