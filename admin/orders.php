<?php
session_start();
include('../includes/config.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get all orders
try {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Baker Best</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-crown me-2"></i>Baker Best Admin
            </a>
            <div class="d-flex">
                <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a href="products.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-bread-slice me-1"></i>Products
                </a>
                <span class="navbar-text me-3">
                    Welcome, <?php echo $_SESSION['admin_username']; ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📋 Manage Orders (<?php echo count($orders); ?>)</h2>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">All Orders</h5>
            </div>
            <div class="card-body">
                <?php if (empty($orders)): ?>
                    <p class="text-muted text-center py-4">No orders found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Delivery</th>
                                    <th>Order Date</th>
                                    <th>Required Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <?php
                                // Parse cart items
                                $cart_items = [];
                                if (!empty($order['cart_items'])) {
                                    $cart_items = json_decode($order['cart_items'], true);
                                }
                                ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                                        <?php if ($order['email']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($order['email']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($order['phone']); ?></td>
                                    <td>
                                        <?php if (!empty($cart_items)): ?>
                                            <?php foreach ($cart_items as $item): ?>
                                                <div class="small">
                                                    • <?php echo htmlspecialchars($item['name']); ?> 
                                                    (Qty: <?php echo $item['quantity']; ?>)
                                                    - Rs <?php echo number_format($item['price']); ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <!-- Fallback for old orders -->
                                            <div class="small">
                                                • <?php echo htmlspecialchars($order['product_type']); ?> 
                                                (Qty: <?php echo $order['quantity']; ?>)
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong>Rs <?php echo number_format($order['total_amount'] ?? 0); ?></strong>
                                        <?php if ($order['subtotal']): ?>
                                            <br><small class="text-muted">
                                                Sub: Rs <?php echo number_format($order['subtotal']); ?><br>
                                                Delivery: Rs <?php echo number_format($order['delivery_fee'] ?? 0); ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo ($order['delivery_option'] == 'delivery') ? 'info' : 'secondary'; ?>">
                                            <?php echo ucfirst($order['delivery_option'] ?? 'pickup'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($order['required_date'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            if ($order['order_status'] == 'pending' || $order['order_status'] == 'Pending' || $order['order_status'] == 'Fonding') {
                                                echo 'warning';
                                            } elseif ($order['order_status'] == 'completed' || $order['order_status'] == 'Completed') {
                                                echo 'success';
                                            } else {
                                                echo 'secondary';
                                            }
                                        ?>">
                                            <?php echo ucfirst($order['order_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($order['order_status'] == 'pending' || $order['order_status'] == 'Pending' || $order['order_status'] == 'Fonding'): ?>
                                        <a href="update_order_status.php?order_id=<?php echo $order['id']; ?>&status=completed" 
                                           class="btn btn-success btn-sm" 
                                           onclick="return confirm('Mark order #<?php echo $order['id']; ?> as completed?')">
                                            ✅ Complete
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted">Completed</span>
                                        <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>