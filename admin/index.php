<?php
include 'includes/header.php';

// Stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_wa_orders = $pdo->query("SELECT COUNT(*) FROM whatsapp_orders")->fetchColumn();
$total_inquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();

$latest_orders = $pdo->query("SELECT wo.*, p.name as product_name FROM whatsapp_orders wo LEFT JOIN products p ON wo.product_id = p.id ORDER BY wo.created_at DESC LIMIT 8")->fetchAll();

// Analytics
$top_products_wa = $pdo->query("SELECT p.name, COUNT(pa.id) as clicks FROM product_analytics pa JOIN products p ON pa.product_id = p.id WHERE pa.click_type = 'whatsapp' GROUP BY p.id ORDER BY clicks DESC LIMIT 5")->fetchAll();

// Low Stock
$low_stock = $pdo->query("SELECT name, stock_quantity FROM products WHERE stock_quantity < 5 AND status = 'active' ORDER BY stock_quantity ASC LIMIT 5")->fetchAll();
?>

<div class="mb-10">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
    <p class="text-sm text-gray-500 mt-1">Real-time performance of your luxury jewellery boutique.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center text-yellow-600">
            <i class="fa fa-gem text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Products</p>
            <h3 class="text-2xl font-bold"><?php echo $total_products; ?></h3>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
            <i class="fab fa-whatsapp text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">WA Clicks</p>
            <h3 class="text-2xl font-bold"><?php echo $total_wa_orders; ?></h3>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
            <i class="fa fa-envelope text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Inquiries</p>
            <h3 class="text-2xl font-bold"><?php echo $total_inquiries; ?></h3>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
            <i class="fa fa-th-list text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Categories</p>
            <h3 class="text-2xl font-bold"><?php echo $total_categories; ?></h3>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Click Analytics -->
    <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
            <h3 class="font-bold text-sm uppercase tracking-widest text-gray-700">Top Wanted Items</h3>
        </div>
        <div class="p-6">
            <?php if(empty($top_products_wa)): ?>
                <p class="text-gray-400 text-xs text-center py-10">No engagement data yet.</p>
            <?php else: ?>
                <div class="space-y-5">
                <?php foreach($top_products_wa as $tp): ?>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-bold text-gray-600 truncate"><?php echo $tp['name']; ?></span>
                            <span class="text-[10px] font-bold text-blue-600"><?php echo $tp['clicks']; ?> Clicks</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-blue-500 h-full rounded-full" style="width: <?php echo min(100, $tp['clicks'] * 10); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent WhatsApp Orders -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-sm uppercase tracking-widest text-gray-700">Recent WA Order Requests</h3>
            <a href="orders.php" class="text-[10px] bg-black text-white px-3 py-1.5 rounded-full font-bold uppercase tracking-widest hover:bg-yellow-600 transition">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] uppercase tracking-[0.15em] text-gray-400 border-b border-gray-50">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Quantity</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    <?php foreach($latest_orders as $order): ?>
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 font-bold text-gray-700"><?php echo $order['product_name'] ?: 'N/A'; ?></td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 px-2 py-1 rounded-md font-mono"><?php echo $order['quantity']; ?> pcs</span>
                        </td>
                        <td class="px-6 py-4 text-gray-400"><?php echo date('d M, h:i A', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Low Stock -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <h3 class="font-bold text-sm uppercase tracking-widest text-gray-700">Stock Replenishment Required</h3>
            <i class="fa fa-exclamation-triangle text-red-500"></i>
        </div>
        <div class="p-6">
            <?php if(empty($low_stock)): ?>
                <div class="text-center py-6">
                    <i class="fa fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-xs text-green-600 font-bold uppercase">All products are well stocked</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                <?php foreach($low_stock as $ls): ?>
                    <div class="flex justify-between items-center p-3 bg-red-50 rounded-xl border border-red-100">
                        <span class="text-xs font-bold text-red-800"><?php echo $ls['name']; ?></span>
                        <span class="bg-red-600 text-white px-3 py-1 rounded-full text-[10px] font-bold"><?php echo $ls['stock_quantity']; ?> left</span>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
