<?php
header('Content-Type: application/json');
require_once 'config/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT p.id, p.name, p.slug, p.price, pi.image_path FROM products p 
                       LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
                       WHERE p.status = 'active' AND (p.name LIKE ? OR p.sku LIKE ?) 
                       LIMIT 5");
$stmt->execute(["%$q%", "%$q%"]);
$products = $stmt->fetchAll();

echo json_encode($products);
?>
