<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = sanitize($_POST['email']);
    
    // You can create a newsletter_subscribers table to store emails
    // For now, just redirect back with a message
    $_SESSION['subscribe_message'] = "Thank you for subscribing to our newsletter!";
    redirect('index.php');
} else {
    redirect('index.php');
}
?>