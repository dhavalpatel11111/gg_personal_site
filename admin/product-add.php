<?php
include 'includes/header.php';

$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $sku = sanitize($_POST['sku']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $mrp = (float)$_POST['mrp'];
    $stock = (int)$_POST['stock'];
    $short_desc = sanitize($_POST['short_description']);
    $long_desc = $_POST['long_description'];
    $status = $_POST['status'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;
    $meesho_link = sanitize($_POST['meesho_link']);
    $video_url = sanitize($_POST['video_url']);
    $custom_label = sanitize($_POST['custom_label']);
    $slug = slugify($name);

    $stmt = $pdo->prepare("INSERT INTO products (name, sku, category_id, price, mrp, stock_quantity, short_description, long_description, status, is_featured, is_trending, meesho_link, video_url, custom_label, slug) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $sku, $category_id, $price, $mrp, $stock, $short_desc, $long_desc, $status, $is_featured, $is_trending, $meesho_link, $video_url, $custom_label, $slug]);
    $product_id = $pdo->lastInsertId();

    // Handle Image Uploads
    if (!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . '_' . $_FILES['images']['name'][$key];
            $target_file = "../uploads/products/" . $file_name;
            $db_path = "uploads/products/" . $file_name;
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                $is_main = ($key == 0) ? 1 : 0;
                $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_main) VALUES (?, ?, ?)");
                $stmt->execute([$product_id, $db_path, $is_main]);
            }
        }
    }

    redirect('products.php?msg=Product added successfully');
}
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded shadow-sm p-8">
        <h2 class="text-2xl font-bold uppercase tracking-widest mb-8">Add New Product</h2>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Product Name</label>
                    <input type="text" name="name" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">SKU / Code</label>
                    <input type="text" name="sku" class="w-full border p-3 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Category</label>
                    <select name="category_id" class="w-full border p-3 rounded" required>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Price (Selling)</label>
                    <input type="number" step="0.01" name="price" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">MRP</label>
                    <input type="number" step="0.01" name="mrp" class="w-full border p-3 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Stock Quantity</label>
                    <input type="number" name="stock" value="10" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                    <select name="status" class="w-full border p-3 rounded">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Short Description</label>
                <textarea name="short_description" rows="2" class="w-full border p-3 rounded"></textarea>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Long Description</label>
                <textarea name="long_description" rows="5" class="w-full border p-3 rounded"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center space-x-4 p-4 border rounded">
                    <input type="checkbox" name="is_featured" id="featured" class="w-5 h-5">
                    <label for="featured" class="text-sm font-bold uppercase tracking-widest cursor-pointer">Featured Product</label>
                </div>
                <div class="flex items-center space-x-4 p-4 border rounded">
                    <input type="checkbox" name="is_trending" id="trending" class="w-5 h-5">
                    <label for="trending" class="text-sm font-bold uppercase tracking-widest cursor-pointer">Trending Product</label>
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Meesho Product Link</label>
                <input type="url" name="meesho_link" class="w-full border p-3 rounded" placeholder="https://www.meesho.com/...">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Video URL (YouTube/Instagram)</label>
                    <input type="url" name="video_url" class="w-full border p-3 rounded" placeholder="https://youtube.com/watch?v=...">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Custom Label (e.g. New, Sale, Limited)</label>
                    <input type="text" name="custom_label" class="w-full border p-3 rounded" placeholder="e.g. New Arrival">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Product Images (First will be main)</label>
                <input type="file" name="images[]" multiple class="w-full border p-3 rounded">
            </div>

            <div class="pt-6">
                <button type="submit" class="bg-black text-white px-10 py-4 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Save Product</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
