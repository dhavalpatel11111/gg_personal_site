<?php
header('Content-Type: application/json');
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$ids = $data['ids'] ?? [];

if (empty($ids)) {
    echo json_encode([]);
    exit;
}

// Convert IDs to a safe string for the IN clause
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT p.id, p.name, p.slug, p.price, pi.image_path FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.id IN ($placeholders) AND p.status = 'active'");
$stmt->execute($ids);
$products = $stmt->fetchAll();

echo json_encode($products);
?>
