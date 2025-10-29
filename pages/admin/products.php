<?php 
include '../../includes/header.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle product addition
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    // Handle image upload
    $image = 'default.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../images/";
        $image = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if($check !== false) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        } else {
            echo "<p class='error'>File is not an image.</p>";
        }
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $image, $stock]);
        echo "<p class='success'>Product added successfully!</p>";
    } catch(PDOException $e) {
        echo "<p class='error'>Error adding product: " . $e->getMessage() . "</p>";
    }
}

// Handle product update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    try {
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../../images/";
            $image = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $image;
            
            $check = getimagesize($_FILES['image']['tmp_name']);
            if($check !== false) {
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
                $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image=?, stock=? WHERE id=?");
                $stmt->execute([$name, $description, $price, $image, $stock, $id]);
            } else {
                echo "<p class='error'>File is not an image.</p>";
            }
        } else {
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
            $stmt->execute([$name, $description, $price, $stock, $id]);
        }
        echo "<p class='success'>Product updated successfully!</p>";
    } catch(PDOException $e) {
        echo "<p class='error'>Error updating product: " . $e->getMessage() . "</p>";
    }
}

// Handle product deletion
if(isset($_GET['delete'])) {
    try {
        // Get product image to delete it from server
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $product = $stmt->fetch();
        
        // Delete product from database
        $delete_stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $delete_stmt->execute([$_GET['delete']]);
        
        // Delete image file if it's not default
        if($product && $product['image'] != 'default.jpg') {
            $image_path = "../../images/" . $product['image'];
            if(file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        echo "<p class='success'>Product deleted successfully!</p>";
    } catch(PDOException $e) {
        echo "<p class='error'>Error deleting product: " . $e->getMessage() . "</p>";
    }
}

// Get product for editing
$edit_product = null;
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<div class="admin-container">
    <h2>Manage Products</h2>

    <!-- Add/Edit Product Form -->
    <div class="admin-section">
        <h3><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h3>
        <form method="POST" enctype="multipart/form-data" class="product-form">
            <?php if($edit_product): ?>
                <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo $edit_product ? $edit_product['name'] : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" step="0.01" min="0"
                       value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock Quantity:</label>
                <input type="number" id="stock" name="stock" min="0"
                       value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="image">Product Image:</label>
                <input type="file" id="image" name="image" accept="image/*">
                <?php if($edit_product && $edit_product['image']): ?>
                    <div class="current-image">
                        <p>Current Image:</p>
                        <img src="../../images/<?php echo $edit_product['image']; ?>" alt="Current product image" style="max-width: 200px;">
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-actions">
                <?php if($edit_product): ?>
                    <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                    <a href="products.php" class="btn">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Products List -->
    <div class="admin-section">
        <h3>Existing Products</h3>
        <?php if(count($products) > 0): ?>
            <div class="products-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <img src="../../images/<?php echo $product['image']; ?>" 
                                         alt="<?php echo $product['name']; ?>" 
                                         class="product-thumbnail">
                                </td>
                                <td><?php echo $product['name']; ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($product['created_at'])); ?></td>
                                <td class="actions">
                                    <a href="?edit=<?php echo $product['id']; ?>" class="btn btn-edit">Edit</a>
                                    <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No products found. Add your first product above.</p>
        <?php endif; ?>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>