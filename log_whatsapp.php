<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $message = urldecode($_POST['message']);
    
    // We don't have customer name/phone yet as it's just a click
    // But we can log the attempt
    $stmt = $pdo->prepare("INSERT INTO whatsapp_orders (product_id, quantity, message) VALUES (?, ?, ?)");
    $stmt->execute([$product_id, $quantity, $message]);
}
?>
