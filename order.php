<?php
$page_title = "Order Online - Baker Best";
include('includes/header.php');
include('includes/config.php');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart functionality
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']);
    
    // Validate quantity
    if ($quantity <= 0) {
        $_SESSION['cart_error'] = "Invalid quantity!";
    } else {
        // Fetch product details
        try {
            $sql = "SELECT id, name, price_range, image_filename, description FROM products WHERE id = ? AND is_available = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                // Calculate price (take minimum price from range)
                preg_match('/Rs(\d+)/', $product['price_range'], $matches);
                $price = isset($matches[1]) ? (int)$matches[1] : 0;
                
                // Initialize cart if not exists
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                // Add to cart or update quantity
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$product_id] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $price,
                        'quantity' => $quantity,
                        'total' => $price * $quantity,
                        'image' => $product['image_filename'] ?: 'product-1.jpg',
                        'description' => $product['description']
                    ];
                }
                
                // Recalculate total for this item
                $_SESSION['cart'][$product_id]['total'] = $_SESSION['cart'][$product_id]['price'] * $_SESSION['cart'][$product_id]['quantity'];
                
                $_SESSION['cart_success'] = "{$product['name']} added to cart!";
                $_SESSION['scroll_to_cart'] = true;
            } else {
                $_SESSION['cart_error'] = "Product not found or unavailable!";
            }
        } catch (PDOException $e) {
            $_SESSION['cart_error'] = "Error adding product to cart.";
        }
    }
    // REMOVED REDIRECT - let page reload naturally
}

// Remove from cart
if (isset($_GET['remove_from_cart'])) {
    $product_id = $_GET['remove_from_cart'];
    unset($_SESSION['cart'][$product_id]);
    $_SESSION['cart_success'] = "Item removed from cart!";
    // REMOVED REDIRECT - let page reload naturally
}

// Update cart quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            $_SESSION['cart'][$product_id]['total'] = $_SESSION['cart'][$product_id]['price'] * $quantity;
        }
    }
    $_SESSION['cart_success'] = "Cart updated successfully!";
    // REMOVED REDIRECT - let page reload naturally
}

// Clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_success'] = "Cart cleared successfully!";
    // REMOVED REDIRECT - let page reload naturally
}

// Process order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    if (empty($_SESSION['cart'])) {
        $_SESSION['error'] = "Your cart is empty! Please add some products before placing order.";
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $delivery_date = $_POST['date'];
        $special_requests = $_POST['message'] ?? '';
        $delivery_option = $_POST['delivery_option'];
        
        // Calculate final total
        $subtotal = 0;
        $delivery_fee = ($delivery_option == 'delivery') ? 50 : 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $total_amount = $subtotal + $delivery_fee;
        
        // Build order details as JSON
        $cart_items = json_encode($_SESSION['cart']);
        
        try {
            // Use the same column names as process_order.php
            $sql = "INSERT INTO orders (
                        customer_name, phone, email, required_date, 
                        delivery_option, special_requests, cart_items, 
                        subtotal, delivery_fee, total_amount, order_status,
                        product_type, quantity
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'Multiple Items', 1)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $phone, $email, $delivery_date,
                $delivery_option, $special_requests, $cart_items,
                $subtotal, $delivery_fee, $total_amount
            ]);
            
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $pdo->lastInsertId();
            $_SESSION['cart'] = []; // Clear cart
            
            header("Location: order.php");
            exit();
            
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error placing order: " . $e->getMessage();
        }
    }
}

// Fetch available products from database
try {
    $sql = "SELECT id, name, price_range, image_filename, description FROM products WHERE is_available = 1 ORDER BY name";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
}

// Calculate cart totals - IMPROVED VERSION
$cart_total = 0;
$item_count = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $item) {
        // Ensure the item has all required fields and recalculate
        if (isset($item['price']) && isset($item['quantity'])) {
            $item_total = $item['price'] * $item['quantity'];
            $_SESSION['cart'][$product_id]['total'] = $item_total; // Recalculate
            $cart_total += $item_total;
            $item_count += $item['quantity'];
        }
    }
}
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-2 text-white mb-4 animated slideInDown">Order Online</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item text-primary" aria-current="page">Order Online</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Order Process Steps -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <div class="order-steps">
                        <div class="step active">
                            <span class="step-number">1</span>
                            <span class="step-text">Select Products</span>
                        </div>
                        <div class="step <?php echo !empty($_SESSION['cart']) ? 'active' : ''; ?>">
                            <span class="step-number">2</span>
                            <span class="step-text">Review Order</span>
                        </div>
                        <div class="step <?php echo isset($_SESSION['order_success']) ? 'active' : ''; ?>">
                            <span class="step-number">3</span>
                            <span class="step-text">Complete</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Message -->
<?php if(isset($_SESSION['order_success'])): ?>
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-success">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fa fa-check-circle fa-5x text-success"></i>
                        </div>
                        <h2 class="text-success">Order Placed Successfully!</h2>
                        <p class="lead">Thank you for your order. We'll contact you soon to confirm.</p>
                        <p><strong>Order ID:</strong> #<?php echo $_SESSION['order_id']; ?></p>
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary me-3">Continue Shopping</a>
                            <a href="order.php" class="btn btn-outline-primary">Place Another Order</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php 
unset($_SESSION['order_success']);
unset($_SESSION['order_id']);
else: 
?>

<!-- Order Section Start -->
<div class="container-xxl py-6">
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <strong>Success!</strong> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Error!</strong> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['cart_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i>
            <?php echo $_SESSION['cart_success']; unset($_SESSION['cart_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['cart_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <?php echo $_SESSION['cart_error']; unset($_SESSION['cart_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row g-5">
            <!-- Products Menu -->
            <div class="col-lg-8">
                <section class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="display-6 mb-0">Select Products</h2>
                        <div class="cart-status badge bg-primary fs-6">
                            <i class="fa fa-shopping-cart me-1"></i>
                            Cart: <?php echo $item_count; ?> item(s)
                        </div>
                    </div>
                    
                    <?php if (!empty($products)): ?>
                    <div class="row g-4">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-6 col-md-6">
                            <div class="product-item bg-white rounded overflow-hidden h-100 border product-card">
                                <div class="position-relative">
                                    <img class="img-fluid w-100" 
                                         src="img/products/<?php echo htmlspecialchars($product['image_filename'] ?: 'product-1.jpg'); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         style="height: 200px; object-fit: cover;"
                                         onerror="this.src='img/products/product-1.jpg'">
                                </div>
                                <div class="p-4">
                                    <h5 class="mb-2"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($product['description']); ?></p>
                                    <p class="text-primary fw-bold mb-3"><?php echo htmlspecialchars($product['price_range']); ?></p>
                                    <form method="POST" class="d-flex align-items-center" onsubmit="return validateAddToCart(this)">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <div class="input-group input-group-sm me-2" style="width: 120px;">
                                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="10" required 
                                                   onchange="validateQuantity(this)">
                                        </div>
                                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
                                            <i class="fa fa-cart-plus me-1"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <p class="lead mb-3">No products available at the moment.</p>
                        <a href="contact.php" class="btn btn-primary">Contact Us</a>
                    </div>
                    <?php endif; ?>
                </section>
            </div>

            <!-- Cart & Order Summary -->
            <div class="col-lg-4">
                <section class="bg-light rounded p-4 min-vh-100">
                    <div class="sticky-top" style="top: 100px;">
                        <h3 class="mb-4">
                            <i class="fa fa-shopping-cart me-2"></i>Shopping Cart
                            <?php if($item_count > 0): ?>
                            <span class="badge bg-primary"><?php echo $item_count; ?></span>
                            <?php endif; ?>
                        </h3>

                        <!-- Cart Items -->
                        <div class="cart-items mb-4">
                            <?php if(empty($_SESSION['cart'])): ?>
                                <div class="text-center py-4">
                                    <i class="fa fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Your cart is empty</p>
                                    <p class="small text-muted">Add products from the menu to place an order</p>
                                </div>
                            <?php else: ?>
                                <form method="POST" id="cartForm">
                                    <?php foreach($_SESSION['cart'] as $product_id => $item): ?>
                                    <div class="cart-item card mb-2">
                                        <div class="card-body py-2">
                                            <div class="d-flex align-items-start">
                                                <img src="img/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 10px;"
                                                     onerror="this.src='img/products/product-1.jpg'">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted">Rs <?php echo number_format($item['price']); ?> each</small>
                                                        </div>
                                                        <div class="text-end">
                                                            <input type="number" name="quantities[<?php echo $product_id; ?>]" 
                                                                   value="<?php echo $item['quantity']; ?>" min="0" max="10"
                                                                   class="form-control form-control-sm mb-1" style="width: 70px;">
                                                            <div class="fw-bold">Rs <?php echo number_format($item['total']); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-end mt-1">
                                                        <a href="?remove_from_cart=<?php echo $product_id; ?>" class="text-danger small">
                                                            <i class="fa fa-trash"></i> Remove
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <div class="d-grid gap-2 mt-3">
                                        <button type="submit" name="update_cart" class="btn btn-outline-primary btn-sm">
                                            <i class="fa fa-refresh me-1"></i>Update Cart
                                        </button>
                                        <button type="submit" name="clear_cart" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Are you sure you want to clear your cart?')">
                                            <i class="fa fa-trash me-1"></i>Clear Cart
                                        </button>
                                    </div>
                                </form>

                                <!-- Cart Summary -->
                                <div class="cart-summary mt-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>Rs <?php echo number_format($cart_total); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fee:</span>
                                        <span id="deliveryFee">Rs 0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold fs-5">
                                        <span>Total:</span>
                                        <span id="cartTotal">Rs <?php echo number_format($cart_total); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Checkout Form -->
                        <?php if(!empty($_SESSION['cart'])): ?>
                        <div class="checkout-form">
                            <h5 class="mb-3">Delivery Information</h5>
                            <form method="POST" id="orderForm" action="order.php">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="date" class="form-label">Preferred Date *</label>
                                    <input type="date" class="form-control" id="date" name="date" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Delivery Option *</label>
                                    <div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="delivery_option" 
                                                   id="pickup" value="pickup" checked onchange="updateTotal()">
                                            <label class="form-check-label" for="pickup">
                                                Pickup (Free)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="delivery_option" 
                                                   id="delivery" value="delivery" onchange="updateTotal()">
                                            <label class="form-check-label" for="delivery">
                                                Delivery (+Rs 50.00)
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label">Special Requests</label>
                                    <textarea class="form-control" id="message" name="message" 
                                              rows="3" placeholder="Allergies, custom instructions, etc."></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="place_order" class="btn btn-success btn-lg">
                                        <i class="fa fa-check me-2"></i>Place Order - Rs <span id="finalTotal"><?php echo number_format($cart_total); ?></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function validateQuantity(input) {
    if (input.value < 1) input.value = 1;
    if (input.value > 10) input.value = 10;
}

function validateAddToCart(form) {
    const quantity = form.querySelector('input[name="quantity"]');
    if (quantity.value < 1 || quantity.value > 10) {
        alert('Please enter a quantity between 1 and 10');
        quantity.focus();
        return false;
    }
    return true;
}

function updateTotal() {
    const subtotal = <?php echo $cart_total; ?>;
    const deliveryFee = document.getElementById('delivery').checked ? 50 : 0;
    const total = subtotal + deliveryFee;
    
    document.getElementById('deliveryFee').textContent = 'Rs ' + deliveryFee.toFixed(2);
    document.getElementById('cartTotal').textContent = 'Rs ' + total.toLocaleString();
    document.getElementById('finalTotal').textContent = total.toLocaleString();
}

// Set minimum date to today and auto-scroll to cart
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('date');
    if (dateInput) {
        dateInput.min = today;
    }
    
    // Initialize delivery fee display
    updateTotal();
    
    // Auto-scroll to cart if needed
    <?php if (isset($_SESSION['scroll_to_cart'])): ?>
    // Wait for page to fully load
    window.addEventListener('load', function() {
        setTimeout(function() {
            const cartSection = document.querySelector('.col-lg-4');
            if (cartSection) {
                // Smooth scroll to cart
                cartSection.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start'
                });
                
                // Add visual highlight
                cartSection.style.transition = 'all 0.3s ease';
                cartSection.style.boxShadow = '0 0 0 3px rgba(13, 110, 253, 0.25)';
                setTimeout(() => {
                    cartSection.style.boxShadow = 'none';
                }, 2000);
            }
        }, 100);
    });
    <?php 
    unset($_SESSION['scroll_to_cart']);
    endif; ?>
});
</script>

<style>
.order-steps {
    display: flex;
    gap: 2rem;
    align-items: center;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}
.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6c757d;
}
.step.active .step-number {
    background: var(--primary);
    color: white;
}
.step-text {
    font-size: 0.9rem;
    color: #6c757d;
}
.step.active .step-text {
    color: var(--primary);
    font-weight: bold;
}
.product-card {
    transition: transform 0.2s ease;
}
.product-card:hover {
    transform: translateY(-5px);
}
.cart-item {
    border-left: 3px solid var(--primary);
}
.min-vh-100 {
    min-height: 100vh;
}
.cart-status {
    font-size: 0.9rem !important;
    padding: 0.5rem 1rem !important;
}
</style>

<?php include('includes/footer.php'); ?>