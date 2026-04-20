<?php
include 'includes/header.php';

// Handle Status Update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE whatsapp_orders SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], $_GET['id']]);
    redirect('orders.php?msg=Status updated');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM whatsapp_orders WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('orders.php?msg=Order deleted');
}

$orders = $pdo->query("SELECT wo.*, p.name as product_name, p.sku FROM whatsapp_orders wo LEFT JOIN products p ON wo.product_id = p.id ORDER BY wo.created_at DESC")->fetchAll();
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold uppercase tracking-widest">WhatsApp Order Requests</h2>
    <a href="export_orders.php" class="bg-green-600 text-white px-4 py-2 rounded text-xs font-bold uppercase tracking-widest hover:bg-green-700 transition">Export CSV</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Product Details</th>
                <th class="px-6 py-4">Qty</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Date</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            <?php foreach($orders as $o): ?>
            <tr class="border-b hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-400 font-mono">#<?php echo $o['id']; ?></td>
                <td class="px-6 py-4">
                    <div class="font-bold"><?php echo $o['product_name'] ?: 'N/A'; ?></div>
                    <div class="text-xs text-gray-400 mt-1">SKU: <?php echo $o['sku'] ?: 'N/A'; ?></div>
                </td>
                <td class="px-6 py-4 font-bold"><?php echo $o['quantity']; ?></td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="mb-2 px-2 py-1 rounded text-[10px] uppercase font-bold inline-block w-fit <?php echo $o['status'] == 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                            <?php echo $o['status']; ?>
                        </span>
                        <div class="flex space-x-2">
                            <a href="orders.php?status=Completed&id=<?php echo $o['id']; ?>" class="text-[10px] text-blue-500 hover:underline">Mark Completed</a>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-500">
                    <?php echo date('d M Y', strtotime($o['created_at'])); ?><br>
                    <span class="text-xs"><?php echo date('h:i A', strtotime($o['created_at'])); ?></span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-3">
                        <a href="orders.php?delete=<?php echo $o['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
