<?php
include 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Delete images from folder
    $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
    $stmt->execute([$id]);
    $images = $stmt->fetchAll();
    foreach($images as $img) {
        if (file_exists('../' . $img['image_path'])) unlink('../' . $img['image_path']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    redirect('products.php?msg=Product deleted successfully');
}

$stmt = $pdo->query("SELECT p.*, c.name as category_name, (SELECT image_path FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold uppercase tracking-widest">Manage Products</h2>
    <a href="product-add.php" class="bg-black text-white px-6 py-3 rounded text-sm font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Add New Product</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                <th class="px-6 py-4">Image</th>
                <th class="px-6 py-4">Name & SKU</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Price</th>
                <th class="px-6 py-4">Stock</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            <?php foreach($products as $p): ?>
            <tr class="border-b hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <img src="../<?php echo $p['main_image'] ?: 'assets/img/placeholder.jpg'; ?>" class="w-12 h-12 object-cover rounded">
                </td>
                <td class="px-6 py-4">
                    <div class="font-bold text-gray-900"><?php echo $p['name']; ?></div>
                    <div class="text-xs text-gray-400 mt-1"><?php echo $p['sku']; ?></div>
                </td>
                <td class="px-6 py-4 text-gray-500"><?php echo $p['category_name']; ?></td>
                <td class="px-6 py-4">
                    <div class="font-bold"><?php echo formatCurrency($p['price']); ?></div>
                    <div class="text-xs text-gray-400 line-through"><?php echo formatCurrency($p['mrp']); ?></div>
                </td>
                <td class="px-6 py-4">
                    <span class="<?php echo $p['stock_quantity'] > 0 ? 'text-green-600' : 'text-red-600'; ?> font-medium">
                        <?php echo $p['stock_quantity']; ?>
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-[10px] uppercase font-bold <?php echo $p['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                        <?php echo $p['status']; ?>
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-3">
                        <a href="product-edit.php?id=<?php echo $p['id']; ?>" class="text-blue-500 hover:text-blue-700"><i class="fa fa-edit"></i></a>
                        <a href="products.php?delete=<?php echo $p['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
