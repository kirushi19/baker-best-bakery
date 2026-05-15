<?php
echo "<h2>🧪 Baker Best Database Test</h2>";
echo "<div style='font-family: Arial; padding: 20px;'>";

// Test 1: Database Connection
echo "<h3>1. Database Connection Test</h3>";
try {
    include('includes/config.php');
    echo "✅ <strong>SUCCESS:</strong> Database connected!<br>";
    echo "📊 Database: " . DB_NAME . "<br>";
    echo "🔗 Host: " . DB_SERVER . "<br><br>";
} catch (Exception $e) {
    echo "❌ <strong>ERROR:</strong> " . $e->getMessage() . "<br><br>";
    exit();
}

// Test 2: Check Products Table
echo "<h3>2. Products Table Test</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch();
    echo "✅ <strong>SUCCESS:</strong> Products table exists!<br>";
    echo "📦 Total Products: " . $result['count'] . "<br><br>";
} catch (Exception $e) {
    echo "❌ <strong>ERROR:</strong> " . $e->getMessage() . "<br><br>";
}

// Test 3: Insert Test Product
echo "<h3>3. Insert Test Product</h3>";
try {
    $sql = "INSERT INTO products (name, category, price_range, description) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['Test Cake', 'Cakes', 'Rs999', 'Test Description']);
    $last_id = $pdo->lastInsertId();
    echo "✅ <strong>SUCCESS:</strong> Test product inserted!<br>";
    echo "🆔 Product ID: " . $last_id . "<br><br>";
} catch (Exception $e) {
    echo "❌ <strong>ERROR:</strong> " . $e->getMessage() . "<br><br>";
}

// Test 4: Show All Products
echo "<h3>4. All Products in Database</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
    
    if (empty($products)) {
        echo "📭 No products found in database.<br>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Image</th></tr>";
        
        foreach ($products as $product) {
            echo "<tr>";
            echo "<td>" . $product['id'] . "</td>";
            echo "<td><strong>" . $product['name'] . "</strong></td>";
            echo "<td>" . $product['category'] . "</td>";
            echo "<td>" . $product['price_range'] . "</td>";
            echo "<td>" . ($product['image_filename'] ?: 'No Image') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ <strong>ERROR:</strong> " . $e->getMessage() . "<br>";
}

// Test 5: Check Image Folder
echo "<h3>5. Image Folder Check</h3>";
$image_folder = 'img/products/';
if (is_dir($image_folder)) {
    echo "✅ <strong>SUCCESS:</strong> Image folder exists!<br>";
    
    $files = scandir($image_folder);
    $image_files = array_diff($files, ['.', '..']);
    
    if (count($image_files) > 0) {
        echo "🖼️ Images in folder: " . count($image_files) . "<br>";
        foreach ($image_files as $file) {
            echo "&nbsp;&nbsp;📄 " . $file . "<br>";
        }
    } else {
        echo "📭 No images in folder yet.<br>";
    }
} else {
    echo "❌ <strong>ERROR:</strong> Image folder not found!<br>";
}

echo "<br><hr>";
echo "<h3>🎯 NEXT STEPS:</h3>";
echo "1. If all tests show ✅ SUCCESS - Your system is working!<br>";
echo "2. Go to Admin Panel and add products<br>";
echo "3. Check frontend products.php page<br>";
echo "<br><a href='admin/login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚀 Go to Admin Panel</a>";

echo "</div>";
?>