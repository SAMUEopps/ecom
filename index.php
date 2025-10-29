<?php include 'includes/header.php'; ?>
<div class="hero">
    <h1>Welcome to Our E-commerce Store</h1>
    <p>Discover amazing products at great prices</p>
    <a href="pages/products.php" class="btn">Shop Now</a>
</div>

<div class="featured-products">
    <h2>Featured Products</h2>
    <div class="products-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
        while($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="product-card">
                <img src="/ecommerce/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <h3><?php echo $product['name']; ?></h3>
                <p class="price">$<?php echo $product['price']; ?></p>
                <a href="pages/product_detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>