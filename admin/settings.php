<?php
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach($_POST as $key => $value) {
        $stmt = $pdo->prepare("UPDATE settings SET key_value = ? WHERE key_name = ?");
        $stmt->execute([$value, $key]);
    }
    redirect('settings.php?msg=Settings updated successfully');
}

$settings = $pdo->query("SELECT * FROM settings")->fetchAll();
$settings_map = [];
foreach($settings as $s) $settings_map[$s['key_name']] = $s['key_value'];
?>

<div class="max-w-4xl">
    <?php if (isset($_GET['msg'])): ?>
    <div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">General Settings</h3>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold mb-2">Announcement Text</label>
                        <input type="text" name="announcement_text" value="<?php echo $settings_map['announcement_text'] ?? ''; ?>" class="w-full border p-3 rounded">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold mb-2">Announcement Status</label>
                        <select name="announcement_status" class="w-full border p-3 rounded">
                            <option value="active" <?php echo ($settings_map['announcement_status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($settings_map['announcement_status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Website Name</label>
                    <input type="text" name="site_name" value="<?php echo $settings_map['site_name'] ?? ''; ?>" class="w-full border p-3 rounded">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Footer Copyright Text</label>
                    <input type="text" name="footer_text" value="<?php echo $settings_map['footer_text'] ?? ''; ?>" class="w-full border p-3 rounded">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Homepage Hero Text</label>
                    <input type="text" name="hero_text" value="<?php echo $settings_map['hero_text'] ?? ''; ?>" class="w-full border p-3 rounded">
                </div>
            </div>
        </div>

        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">Contact Information</h3>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold mb-2">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo $settings_map['phone'] ?? ''; ?>" class="w-full border p-3 rounded">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold mb-2">WhatsApp Number (with country code, no +)</label>
                        <input type="text" name="whatsapp_number" value="<?php echo $settings_map['whatsapp_number'] ?? ''; ?>" class="w-full border p-3 rounded" placeholder="919876543210">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Email Address</label>
                    <input type="email" name="email" value="<?php echo $settings_map['email'] ?? ''; ?>" class="w-full border p-3 rounded">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Office Address</label>
                    <textarea name="address" rows="3" class="w-full border p-3 rounded"><?php echo $settings_map['address'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="font-bold uppercase tracking-widest">SEO Settings</h3>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="<?php echo $settings_map['meta_title'] ?? ''; ?>" class="w-full border p-3 rounded">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Meta Description</label>
                    <textarea name="meta_description" rows="3" class="w-full border p-3 rounded"><?php echo $settings_map['meta_description'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-black text-white px-12 py-4 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save All Settings</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
