<?php
include 'includes/header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['code']);
    $type = $_POST['type'];
    $value = (float)$_POST['value'];
    $expiry = $_POST['expiry_date'];
    $status = $_POST['status'];
    
    if (isset($_POST['id']) && $_POST['id']) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE coupons SET code = ?, type = ?, value = ?, expiry_date = ?, status = ? WHERE id = ?");
        $stmt->execute([$code, $type, $value, $expiry, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO coupons (code, type, value, expiry_date, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$code, $type, $value, $expiry, $status]);
    }
    redirect('coupons.php?msg=Coupon saved successfully');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM coupons WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('coupons.php?msg=Coupon deleted');
}

$coupons = $pdo->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Coupon Form -->
    <div class="bg-white p-6 rounded shadow-sm h-fit">
        <h3 class="font-bold uppercase tracking-widest mb-6">Add / Edit Coupon</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="id" id="coupon-id">
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Coupon Code</label>
                <input type="text" name="code" id="coupon-code" placeholder="e.g. GOLD10" class="w-full border p-3 rounded" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Discount Type</label>
                <select name="type" id="coupon-type" class="w-full border p-3 rounded">
                    <option value="percentage">Percentage (%)</option>
                    <option value="flat">Flat Amount (₹)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Value</label>
                <input type="number" step="0.01" name="value" id="coupon-value" class="w-full border p-3 rounded" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Expiry Date</label>
                <input type="date" name="expiry_date" id="coupon-expiry" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                <select name="status" id="coupon-status" class="w-full border p-3 rounded">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-black text-white py-3 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Coupon</button>
            <button type="reset" onclick="resetForm()" class="w-full mt-2 text-xs text-gray-400 hover:text-black transition text-center block">Clear Form</button>
        </form>
    </div>

    <!-- Coupons List -->
    <div class="md:col-span-2 bg-white rounded shadow-sm overflow-hidden h-fit">
        <div class="p-6 border-b">
            <h3 class="font-bold uppercase tracking-widest">Existing Coupons</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                        <th class="px-6 py-4">Code</th>
                        <th class="px-6 py-4">Discount</th>
                        <th class="px-6 py-4">Expiry</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($coupons as $c): ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-yellow-600"><?php echo $c['code']; ?></td>
                        <td class="px-6 py-4">
                            <?php echo $c['type'] == 'percentage' ? $c['value'].'%' : '₹'.$c['value']; ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            <?php echo $c['expiry_date'] ? date('d M Y', strtotime($c['expiry_date'])) : 'No Expiry'; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-[10px] uppercase font-bold <?php echo $c['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo $c['status']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-3">
                                <button onclick="editCoupon(<?php echo htmlspecialchars(json_encode($c)); ?>)" class="text-blue-500 hover:text-blue-700"><i class="fa fa-edit"></i></button>
                                <a href="coupons.php?delete=<?php echo $c['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editCoupon(c) {
    document.getElementById('coupon-id').value = c.id;
    document.getElementById('coupon-code').value = c.code;
    document.getElementById('coupon-type').value = c.type;
    document.getElementById('coupon-value').value = c.value;
    document.getElementById('coupon-expiry').value = c.expiry_date;
    document.getElementById('coupon-status').value = c.status;
}
function resetForm() {
    document.getElementById('coupon-id').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>
