<?php
include 'includes/header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $link_url = sanitize($_POST['link_url']);
    $order_no = (int)$_POST['order_no'];
    $status = $_POST['status'];
    
    $image_path = $_POST['current_image'] ?? '';

    // Handle Image Upload
    if (!empty($_FILES['image']['name'])) {
        $file_name = 'hero_' . time() . '_' . $_FILES['image']['name'];
        $target_file = "../uploads/" . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = "uploads/" . $file_name;
        }
    }

    if (isset($_POST['id']) && $_POST['id']) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE hero_slides SET title = ?, subtitle = ?, link_url = ?, order_no = ?, image_path = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $subtitle, $link_url, $order_no, $image_path, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO hero_slides (title, subtitle, link_url, order_no, image_path, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $subtitle, $link_url, $order_no, $image_path, $status]);
    }
    redirect('hero-slides.php?msg=Slide saved successfully');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM hero_slides WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('hero-slides.php?msg=Slide deleted');
}

$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY order_no ASC")->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Slide Form -->
    <div class="bg-white p-6 rounded shadow-sm h-fit">
        <h3 class="font-bold uppercase tracking-widest mb-6">Add / Edit Hero Slide</h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="slide-id">
            <input type="hidden" name="current_image" id="slide-current-image">
            
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Main Title</label>
                <input type="text" name="title" id="slide-title" placeholder="e.g. The Bridal Edit" class="w-full border p-3 rounded" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Subtitle</label>
                <input type="text" name="subtitle" id="slide-subtitle" placeholder="e.g. Elegant Kundan Collection" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Link URL</label>
                <input type="text" name="link_url" id="slide-link" placeholder="e.g. products.php?category=1" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Order (0, 1, 2...)</label>
                <input type="number" name="order_no" id="slide-order" value="0" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Background Image</label>
                <input type="file" name="image" class="w-full border p-3 rounded">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                <select name="status" id="slide-status" class="w-full border p-3 rounded">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-black text-white py-3 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Slide</button>
            <button type="reset" onclick="resetForm()" class="w-full mt-2 text-xs text-gray-400 hover:text-black transition text-center block">Clear Form</button>
        </form>
    </div>

    <!-- Slides List -->
    <div class="md:col-span-2 bg-white rounded shadow-sm overflow-hidden h-fit">
        <div class="p-6 border-b">
            <h3 class="font-bold uppercase tracking-widest">Active Slides</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                        <th class="px-6 py-4">Image</th>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Order</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($slides as $s): ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <img src="../<?php echo $s['image_path']; ?>" class="w-20 h-12 object-cover rounded shadow-sm">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold"><?php echo $s['title']; ?></div>
                            <div class="text-[10px] text-gray-400"><?php echo $s['subtitle']; ?></div>
                        </td>
                        <td class="px-6 py-4"><?php echo $s['order_no']; ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-[10px] uppercase font-bold <?php echo $s['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo $s['status']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-3">
                                <button onclick="editSlide(<?php echo htmlspecialchars(json_encode($s)); ?>)" class="text-blue-500 hover:text-blue-700"><i class="fa fa-edit"></i></button>
                                <a href="hero-slides.php?delete=<?php echo $s['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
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
function editSlide(s) {
    document.getElementById('slide-id').value = s.id;
    document.getElementById('slide-title').value = s.title;
    document.getElementById('slide-subtitle').value = s.subtitle;
    document.getElementById('slide-link').value = s.link_url;
    document.getElementById('slide-order').value = s.order_no;
    document.getElementById('slide-status').value = s.status;
    document.getElementById('slide-current-image').value = s.image_path;
}
function resetForm() {
    document.getElementById('slide-id').value = '';
    document.getElementById('slide-current-image').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>
