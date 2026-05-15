<?php
session_start();
include('../includes/config.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ADD PRODUCT - SIMPLE WORKING VERSION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price_range = $_POST['price_range'];
    $description = $_POST['description'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // IMAGE UPLOAD
    $image_name = NULL;
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $upload_dir = "../img/products/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $image_name = time() . '_' . $_FILES['product_image']['name'];
        $target_file = $upload_dir . $image_name;
        
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
            // Image uploaded successfully
        }
    }
    
    try {
        $sql = "INSERT INTO products (name, category, price_range, description, image_filename, is_available) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $category, $price_range, $description, $image_name, $is_available]);
        
        $_SESSION['success'] = "✅ Product added successfully!";
        header("Location: products.php");
        exit();
        
    } catch (Exception $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}

// DELETE PRODUCT
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $_SESSION['success'] = "✅ Product deleted!";
        header("Location: products.php");
        exit();
    } catch (Exception $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}

// GET PRODUCTS
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "❌ Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img { width: 60px; height: 60px; object-fit: cover; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">🍞 Baker Best Admin</a>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">📊 Dashboard</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📦 Manage Products</h2>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                ➕ Add New Product
            </button>
        </div>

        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📋 All Products (<?php echo count($products); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($products)): ?>
                    <p class="text-muted text-center py-4">No products found. Add your first product!</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <?php if ($product['image_filename']): ?>
                                            <img src="../img/products/<?php echo $product['image_filename']; ?>" 
                                                 class="product-img rounded" 
                                                 alt="<?php echo $product['name']; ?>">
                                        <?php else: ?>
                                            <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo $product['name']; ?></strong></td>
                                    <td><span class="badge bg-info"><?php echo $product['category']; ?></span></td>
                                    <td><span class="badge bg-success"><?php echo $product['price_range']; ?></span></td>
                                    <td>
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <a href="?delete_id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">➕ Add New Product</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="Cakes">🎂 Cakes</option>
                                <option value="Breads">🍞 Breads, Pastries</option>
                                <option value="Cookies">🍪 Cookies</option>
                                <option value="Pastries">🥐 Bun</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price Range *</label>
                            <input type="text" name="price_range" class="form-control" placeholder="Rs500 - Rs2000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="product_image" class="form-control" accept="image/*">
                            <small class="text-muted">Select image from your computer</small>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_available" name="is_available" checked>
                            <label class="form-check-label" for="is_available">Product Available</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_product" class="btn btn-success">✅ Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>