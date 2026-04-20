<?php
include 'includes/header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = slugify($name);
    $status = $_POST['status'];
    
    if (isset($_POST['id']) && $_POST['id']) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, status = ? WHERE id = ?");
        $stmt->execute([$name, $slug, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, status) VALUES (?, ?, ?)");
        $stmt->execute([$name, $slug, $status]);
    }
    redirect('categories.php?msg=Category saved');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('categories.php?msg=Category deleted');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded shadow-sm h-fit">
        <h3 class="font-bold uppercase tracking-widest mb-6">Add / Edit Category</h3>
        <form method="POST">
            <input type="hidden" name="id" id="cat-id">
            <div class="mb-4">
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Category Name</label>
                <input type="text" name="name" id="cat-name" class="w-full border p-3 rounded" required>
            </div>
            <div class="mb-6">
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                <select name="status" id="cat-status" class="w-full border p-3 rounded">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-black text-white py-3 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Category</button>
            <button type="reset" onclick="resetForm()" class="w-full mt-2 text-xs text-gray-400 hover:text-black transition">Clear</button>
        </form>
    </div>

    <div class="md:col-span-2 bg-white rounded shadow-sm overflow-hidden h-fit">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Slug</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                <?php foreach($categories as $c): ?>
                <tr class="border-b">
                    <td class="px-6 py-4 font-medium"><?php echo $c['name']; ?></td>
                    <td class="px-6 py-4 text-gray-500"><?php echo $c['slug']; ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-[10px] uppercase font-bold <?php echo $c['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                            <?php echo $c['status']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-3">
                            <button onclick="editCat(<?php echo htmlspecialchars(json_encode($c)); ?>)" class="text-blue-500 hover:text-blue-700"><i class="fa fa-edit"></i></button>
                            <a href="categories.php?delete=<?php echo $c['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function editCat(cat) {
    document.getElementById('cat-id').value = cat.id;
    document.getElementById('cat-name').value = cat.name;
    document.getElementById('cat-status').value = cat.status;
}
function resetForm() {
    document.getElementById('cat-id').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>
