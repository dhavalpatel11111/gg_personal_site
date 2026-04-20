<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="product_import_template.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['name', 'sku', 'category_id', 'price', 'mrp', 'stock', 'meesho_link']);
fputcsv($output, ['Example Necklace', 'JW-001', '1', '499', '999', '10', 'https://meesho.com/example']);
fclose($output);
?>
