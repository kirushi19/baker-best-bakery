<?php
session_start();
include('../includes/config.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get statistics
try {
    // Total orders - CORRECTED
    $stmt = $pdo->query("SELECT COUNT(*) as total_orders FROM orders");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_orders = $result['total_orders'];

    // Pending orders - CORRECTED
    $stmt = $pdo->query("SELECT COUNT(*) as pending_orders FROM orders WHERE order_status IN ('pending', 'Pending', 'Fonding')");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $pending_orders = $result['pending_orders'];

    // Total contacts - CORRECTED
    $stmt = $pdo->query("SELECT COUNT(*) as total_contacts FROM contacts");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_contacts = $result['total_contacts'];

    // Unread messages - CORRECTED
    $stmt = $pdo->query("SELECT COUNT(*) as unread_messages FROM contacts WHERE status = 'unread'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $unread_messages = $result['unread_messages'];

    // Recent orders - CORRECTED
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent contacts - CORRECTED
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY contact_date DESC LIMIT 5");
    $recent_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baker Best</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="../img/logoblack.png" alt="Baker Best Bakery Logo" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                Baker Best Admin
            </a>
            <div class="d-flex">
                <a href="products.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-bread-slice me-1"></i>Products
                </a>
                <a href="orders.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-shopping-cart me-1"></i>Orders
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

    <div class="container-fluid mt-4">
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $total_orders; ?></h4>
                                <p class="mb-0">Total Orders</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $pending_orders; ?></h4>
                                <p class="mb-0">Pending Orders</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $total_contacts; ?></h4>
                                <p class="mb-0">Total Messages</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $unread_messages; ?></h4>
                                <p class="mb-0">Unread Messages</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-bell fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>Recent Orders
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_orders): ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Product</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td>
                                                <?php 
                                                // For cart system orders
                                                if (!empty($order['cart_items'])) {
                                                    $cart_items = json_decode($order['cart_items'], true);
                                                    echo count($cart_items) . " item(s)";
                                                } else {
                                                    // For old system orders
                                                    echo htmlspecialchars($order['product_type'] ?? 'N/A');
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo date('M j', strtotime($order['order_date'])); ?></td>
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
                                                   onclick="return confirm('Mark this order as completed?')">
                                                    ✅ Complete
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <a href="orders.php" class="btn btn-primary btn-sm">View All Orders</a>
                        <?php else: ?>
                            <p class="text-muted">No orders found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-envelope me-2"></i>Recent Messages
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_contacts): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_contacts as $contact): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($contact['name']); ?></h6>
                                        <small><?php echo date('M j', strtotime($contact['contact_date'])); ?></small>
                                    </div>
                                    <p class="mb-1"><?php echo htmlspecialchars($contact['subject']); ?></p>
                                    <small class="text-muted"><?php echo htmlspecialchars($contact['email']); ?></small>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- <a href="contacts.php" class="btn btn-success btn-sm mt-3">View All Messages</a> -->
                        <?php else: ?>
                            <p class="text-muted">No messages found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>