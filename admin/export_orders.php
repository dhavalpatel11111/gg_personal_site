<?php
require_once '../config/db.php';
require_once 'includes/auth.php';
checkAdminAuth();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="whatsapp_orders_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Product Name', 'SKU', 'Quantity', 'Status', 'Date']);

$stmt = $pdo->query("SELECT wo.id, p.name, p.sku, wo.quantity, wo.status, wo.created_at FROM whatsapp_orders wo LEFT JOIN products p ON wo.product_id = p.id ORDER BY wo.created_at DESC");

while ($row = $stmt->fetch()) {
    fputcsv($output, $row);
}

fclose($output);
?>
