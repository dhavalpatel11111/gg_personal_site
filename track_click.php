<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $type = $_POST['type']; // 'whatsapp' or 'meesho'
    
    if ($product_id && in_array($type, ['whatsapp', 'meesho'])) {
        $stmt = $pdo->prepare("INSERT INTO product_analytics (product_id, click_type) VALUES (?, ?)");
        $stmt->execute([$product_id, $type]);
    }
}
?>
