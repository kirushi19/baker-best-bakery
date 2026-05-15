<?php
session_start();
include('../includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: ../contact.php");
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Please enter a valid email address.";
        header("Location: ../contact.php");
        exit();
    }

    try {
        // Insert contact into database
        $sql = "INSERT INTO contacts (name, email, subject, message) 
                VALUES (:name, :email, :subject, :message)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':message', $message);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Thank you! Your message has been sent successfully. We'll get back to you soon.";
        } else {
            $_SESSION['error'] = "Sorry, there was an error sending your message. Please try again.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }

    header("Location: ../contact.php");
    exit();
} else {
    header("Location: ../contact.php");
    exit();
}
?>