<?php
session_start();
include('../includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    
    // Check if cart is empty
    if (empty($_SESSION['cart'])) {
        $_SESSION['error'] = "Your cart is empty. Please add products to cart before placing order.";
        header("Location: ../order.php");
        exit();
    }

    // Get form data
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $date = $_POST['date'];
    $delivery_option = trim($_POST['delivery_option']);
    $message = trim($_POST['message']);

    // Validate required fields
    if (empty($name) || empty($phone) || empty($date)) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: ../order.php");
        exit();
    }

    // Validate date
    if (strtotime($date) < strtotime('today')) {
        $_SESSION['error'] = "Please select a future date.";
        header("Location: ../order.php");
        exit();
    }

    try {
        // Calculate totals
        $subtotal = 0;
        $delivery_fee = ($delivery_option == 'delivery') ? 50 : 0;
        
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $total = $subtotal + $delivery_fee;

        // Prepare cart items as JSON
        $cart_items = json_encode($_SESSION['cart']);

        // Insert order into database
        $sql = "INSERT INTO orders (
                    customer_name, phone, email, required_date, 
                    delivery_option, special_requests, cart_items, 
                    subtotal, delivery_fee, total_amount, order_status,
                    product_type, quantity
                ) VALUES (
                    :name, :phone, :email, :date, 
                    :delivery_option, :message, :cart_items,
                    :subtotal, :delivery_fee, :total, 'pending',
                    'Multiple Items', 1
                )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':date' => $date,
            ':delivery_option' => $delivery_option,
            ':message' => $message,
            ':cart_items' => $cart_items,
            ':subtotal' => $subtotal,
            ':delivery_fee' => $delivery_fee,
            ':total' => $total
        ]);

        // Get the last inserted order ID
        $order_id = $pdo->lastInsertId();
        
        // Clear cart after successful order
        $_SESSION['cart'] = [];
        
        $_SESSION['success'] = "Thank you! Your order #$order_id has been received. We'll contact you soon at $phone.";
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Sorry, there was an error processing your order. Please try again. Error: " . $e->getMessage();
    }

    header("Location: ../order.php");
    exit();
} else {
    header("Location: ../order.php");
    exit();
}
?>