<?php
include 'includes/header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $offer_type = sanitize($_POST['offer_type']);
    $description = sanitize($_POST['description']);
    $link_url = sanitize($_POST['link_url']);
    $status = $_POST['status'];
    
    $image_path = $_POST['current_image'] ?? '';

    // Handle Image Upload
    if (!empty($_FILES['image']['name'])) {
        $file_name = time() . '_' . $_FILES['image']['name'];
        $target_file = "../uploads/" . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = "uploads/" . $file_name;
        }
    }

    if (isset($_POST['id']) && $_POST['id']) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE offers SET title = ?, subtitle = ?, offer_type = ?, description = ?, link_url = ?, image_path = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $subtitle, $offer_type, $description, $link_url, $image_path, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO offers (title, subtitle, offer_type, description, link_url, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $subtitle, $offer_type, $description, $link_url, $image_path, $status]);
    }
    redirect('offers.php?msg=Offer saved successfully');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM offers WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('offers.php?msg=Offer deleted');
}

$offers = $pdo->query("SELECT * FROM offers ORDER BY created_at DESC")->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Offer Form -->
    <div class="bg-white p-6 rounded shadow-sm h-fit">
        <h3 class="font-bold uppercase tracking-widest mb-6">Add / Edit Offer</h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="offer-id">
            <input type="hidden" name="current_image" id="offer-current-image">
            
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Offer Title</label>
                <input type="text" name="title" id="offer-title" placeholder="e.g. Buy One Get One" class="w-full border p-3 rounded" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Subtitle</label>
                <input type="text" name="subtitle" id="offer-subtitle" placeholder="e.g. On all Gold Necklaces" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Offer Type</label>
                <select name="offer_type" id="offer-type" class="w-full border p-3 rounded">
                    <option value="BOGO">Buy 1 Get 1 (BOGO)</option>
                    <option value="Flash Sale">Flash Sale</option>
                    <option value="Festival Offer">Festival Offer</option>
                    <option value="New Launch">New Launch</option>
                    <option value="Bundle Deal">Bundle Deal</option>
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Description</label>
                <textarea name="description" id="offer-description" rows="3" class="w-full border p-3 rounded"></textarea>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Redirect Link (URL)</label>
                <input type="text" name="link_url" id="offer-link" placeholder="e.g. products.php?category=2" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Banner Image</label>
                <input type="file" name="image" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                <select name="status" id="offer-status" class="w-full border p-3 rounded">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-black text-white py-3 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Offer</button>
            <button type="reset" onclick="resetForm()" class="w-full mt-2 text-xs text-gray-400 hover:text-black transition text-center block">Clear Form</button>
        </form>
    </div>

    <!-- Offers List -->
    <div class="md:col-span-2 bg-white rounded shadow-sm overflow-hidden h-fit">
        <div class="p-6 border-b">
            <h3 class="font-bold uppercase tracking-widest">Live Offers</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                        <th class="px-6 py-4">Offer Details</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($offers as $o): ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <?php if($o['image_path']): ?>
                                <img src="../<?php echo $o['image_path']; ?>" class="w-12 h-12 object-cover rounded shadow-sm">
                                <?php endif; ?>
                                <div>
                                    <div class="font-bold text-gray-900"><?php echo $o['title']; ?></div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-tighter"><?php echo $o['subtitle']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded text-[10px] font-bold uppercase"><?php echo $o['offer_type']; ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-[10px] uppercase font-bold <?php echo $o['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo $o['status']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-3">
                                <button onclick="editOffer(<?php echo htmlspecialchars(json_encode($o)); ?>)" class="text-blue-500 hover:text-blue-700"><i class="fa fa-edit"></i></button>
                                <a href="offers.php?delete=<?php echo $o['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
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
function editOffer(o) {
    document.getElementById('offer-id').value = o.id;
    document.getElementById('offer-title').value = o.title;
    document.getElementById('offer-subtitle').value = o.subtitle;
    document.getElementById('offer-type').value = o.offer_type;
    document.getElementById('offer-description').value = o.description;
    document.getElementById('offer-link').value = o.link_url;
    document.getElementById('offer-status').value = o.status;
    document.getElementById('offer-current-image').value = o.image_path;
}
function resetForm() {
    document.getElementById('offer-id').value = '';
    document.getElementById('offer-current-image').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>
