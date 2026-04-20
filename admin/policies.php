<?php
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach(['terms_content', 'privacy_content', 'shipping_content'] as $key) {
        if (isset($_POST[$key])) {
            $stmt = $pdo->prepare("INSERT INTO settings (key_name, key_value, group_name) VALUES (?, ?, 'policies') ON DUPLICATE KEY UPDATE key_value = ?");
            $stmt->execute([$key, $_POST[$key], $_POST[$key]]);
        }
    }
    redirect('policies.php?msg=Policies updated successfully');
}

$terms = getSetting($pdo, 'terms_content');
$privacy = getSetting($pdo, 'privacy_content');
$shipping = getSetting($pdo, 'shipping_content');
?>

<div class="max-w-4xl">
    <?php if (isset($_GET['msg'])): ?>
    <div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">Terms & Conditions</h3>
            </div>
            <div class="p-6">
                <textarea name="terms_content" rows="10" class="w-full border p-3 rounded font-mono text-sm"><?php echo $terms; ?></textarea>
                <p class="text-[10px] text-gray-400 mt-2">HTML is allowed for styling.</p>
            </div>
        </div>

        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">Privacy Policy</h3>
            </div>
            <div class="p-6">
                <textarea name="privacy_content" rows="10" class="w-full border p-3 rounded font-mono text-sm"><?php echo $privacy; ?></textarea>
                <p class="text-[10px] text-gray-400 mt-2">HTML is allowed for styling.</p>
            </div>
        </div>

        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">Shipping Policy</h3>
            </div>
            <div class="p-6">
                <textarea name="shipping_content" rows="10" class="w-full border p-3 rounded font-mono text-sm"><?php echo $shipping; ?></textarea>
                <p class="text-[10px] text-gray-400 mt-2">HTML is allowed for styling.</p>
            </div>
        </div>

        <div class="flex justify-end mb-20">
            <button type="submit" class="bg-black text-white px-12 py-4 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Policies</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
