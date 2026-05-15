<?php
$page_title = "Our Products - Baker Best";
include('includes/header.php');

// Get products from database
try {
    include('includes/config.php');
    $stmt = $pdo->query("SELECT * FROM products WHERE is_available = 1 ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (Exception $e) {
    $products = [];
}
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-2 text-white mb-4 animated slideInDown">Our Products</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item text-primary" aria-current="page">Products</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Products Start -->
<div class="container-xxl py-6">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="text-primary text-uppercase mb-2">// Our Products</p>
            <h1 class="display-6 mb-4">Explore Our Delicious Bakery Items</h1>
        </div>
        
        <?php if (empty($products)): ?>
            <!-- Default Products When Database Empty -->
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill px-3 mb-3">Rs500 - Rs5000</div>
                            <h3 class="mb-3">Birthday Cake</h3>
                            <span>The cake you've been craving</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="img/product-1.jpg" alt="Birthday Cake" style="width: 100%; height: 250px; object-fit: cover;">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href="order.php"><i class="fa fa-shopping-cart text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill pt-1 px-3 mb-3">Rs130 - Rs300</div>
                            <h3 class="mb-3">Fresh Bread</h3>
                            <span>Our daily bread, your daily joy</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="img/product-2.jpg" alt="Fresh Bread" style="width: 100%; height: 250px; object-fit: cover;">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href="order.php"><i class="fa fa-shopping-cart text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill pt-1 px-3 mb-3">Rs50 - Rs200</div>
                            <h4 class="mb-3">Chocolate Cookies</h4>
                            <span>Crispy edges, chewy middles</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="img/chcookies.webp" alt="Chocolate Cookies" style="width: 250px; height: 250px; object-fit: cover;">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href="order.php"><i class="fa fa-shopping-cart text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Dynamic Products From Database -->
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill px-3 mb-3">
                                <?php echo htmlspecialchars($product['price_range']); ?>
                            </div>
                            <h3 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <span><?php echo htmlspecialchars($product['description']); ?></span>
                        </div>
                        <div class="position-relative mt-auto">
                            <?php if (!empty($product['image_filename'])): ?>
                                <!-- Uploaded Image -->
                                <img class="img-fluid" 
                                     src="img/products/<?php echo htmlspecialchars($product['image_filename']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     style="width: 450px; height: 350px; object-fit: cover;">
                            <?php else: ?>
                                <!-- Default Image -->
                                <img class="img-fluid" 
                                     src="img/product-1.jpg" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     style="width: 250px; height: 350px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href="order.php">
                                    <i class="fa fa-shopping-cart text-primary"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<!-- Products End -->

<?php include('includes/footer.php'); ?>