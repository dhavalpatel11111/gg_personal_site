<?php
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('products.php');

// Fetch Product Details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) redirect('products.php');

$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();

// Fetch Images
$stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
$stmt->execute([$id]);
$current_images = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Delete Image
    if (isset($_POST['delete_image_id'])) {
        $img_id = (int)$_POST['delete_image_id'];
        $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ? AND product_id = ?");
        $stmt->execute([$img_id, $id]);
        $img = $stmt->fetch();
        if ($img) {
            if (file_exists('../' . $img['image_path'])) unlink('../' . $img['image_path']);
            $pdo->prepare("DELETE FROM product_images WHERE id = ?")->execute([$img_id]);
        }
        redirect("product-edit.php?id=$id&msg=Image deleted");
    }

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
    $related_ids = sanitize($_POST['related_product_ids']);
    $video_url = sanitize($_POST['video_url']);
    $custom_label = sanitize($_POST['custom_label']);
    $slug = slugify($name);

    $stmt = $pdo->prepare("UPDATE products SET name = ?, sku = ?, category_id = ?, price = ?, mrp = ?, stock_quantity = ?, short_description = ?, long_description = ?, status = ?, is_featured = ?, is_trending = ?, meesho_link = ?, related_product_ids = ?, video_url = ?, custom_label = ?, slug = ? WHERE id = ?");
    $stmt->execute([$name, $sku, $category_id, $price, $mrp, $stock, $short_desc, $long_desc, $status, $is_featured, $is_trending, $meesho_link, $related_ids, $video_url, $custom_label, $slug, $id]);

    // Handle New Image Uploads
    if (!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . '_' . $_FILES['images']['name'][$key];
            $target_file = "../uploads/products/" . $file_name;
            $db_path = "uploads/products/" . $file_name;
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                // If no images exist, first one is main
                $is_main = (empty($current_images) && $key == 0) ? 1 : 0;
                $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_main) VALUES (?, ?, ?)");
                $stmt->execute([$id, $db_path, $is_main]);
            }
        }
    }

    redirect("products.php?msg=Product updated successfully");
}
?>

<div class="max-w-4xl mx-auto mb-20">
    <div class="bg-white rounded shadow-sm p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold uppercase tracking-widest">Edit Product</h2>
            <a href="products.php" class="text-gray-400 hover:text-black transition uppercase text-xs font-bold tracking-widest"><i class="fa fa-arrow-left mr-2"></i> Back to List</a>
        </div>
        
        <?php if (isset($_GET['msg'])): ?>
        <div class="bg-blue-50 text-blue-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Product Name</label>
                    <input type="text" name="name" value="<?php echo $product['name']; ?>" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">SKU / Code</label>
                    <input type="text" name="sku" value="<?php echo $product['sku']; ?>" class="w-full border p-3 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Category</label>
                    <select name="category_id" class="w-full border p-3 rounded" required>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Price (Selling)</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">MRP</label>
                    <input type="number" step="0.01" name="mrp" value="<?php echo $product['mrp']; ?>" class="w-full border p-3 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Stock Quantity</label>
                    <input type="number" name="stock" value="<?php echo $product['stock_quantity']; ?>" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Status</label>
                    <select name="status" class="w-full border p-3 rounded">
                        <option value="active" <?php echo $product['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $product['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Short Description</label>
                <textarea name="short_description" rows="2" class="w-full border p-3 rounded"><?php echo $product['short_description']; ?></textarea>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Long Description</label>
                <textarea name="long_description" rows="5" class="w-full border p-3 rounded"><?php echo $product['long_description']; ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center space-x-4 p-4 border rounded">
                    <input type="checkbox" name="is_featured" id="featured" class="w-5 h-5" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                    <label for="featured" class="text-sm font-bold uppercase tracking-widest cursor-pointer">Featured Product</label>
                </div>
                <div class="flex items-center space-x-4 p-4 border rounded">
                    <input type="checkbox" name="is_trending" id="trending" class="w-5 h-5" <?php echo $product['is_trending'] ? 'checked' : ''; ?>>
                    <label for="trending" class="text-sm font-bold uppercase tracking-widest cursor-pointer">Trending Product</label>
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Meesho Product Link</label>
                <input type="url" name="meesho_link" value="<?php echo $product['meesho_link']; ?>" class="w-full border p-3 rounded" placeholder="https://www.meesho.com/...">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Complete the Look (Related Product IDs, comma separated)</label>
                <input type="text" name="related_product_ids" value="<?php echo $product['related_product_ids']; ?>" class="w-full border p-3 rounded" placeholder="e.g. 5,12,18">
                <p class="text-[10px] text-gray-400 mt-1">Enter the IDs of matching jewellery pieces (e.g., matching earrings for this necklace).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Video URL (YouTube/Instagram)</label>
                    <input type="url" name="video_url" value="<?php echo $product['video_url']; ?>" class="w-full border p-3 rounded" placeholder="https://youtube.com/watch?v=...">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest font-bold mb-2">Custom Label (e.g. New, Sale, Limited)</label>
                    <input type="text" name="custom_label" value="<?php echo $product['custom_label']; ?>" class="w-full border p-3 rounded" placeholder="e.g. New Arrival">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Current Images</label>
                <div class="grid grid-cols-4 md:grid-cols-6 gap-4 mb-4">
                    <?php foreach($current_images as $img): ?>
                    <div class="relative group aspect-square">
                        <img src="../<?php echo $img['image_path']; ?>" class="w-full h-full object-cover rounded border shadow-sm">
                        <button type="submit" name="delete_image_id" value="<?php echo $img['id']; ?>" class="absolute top-1 right-1 bg-red-600 text-white w-6 h-6 rounded-full text-[10px] items-center justify-center hidden group-hover:flex" onclick="return confirm('Delete this image?')">
                            <i class="fa fa-times"></i>
                        </button>
                        <?php if($img['is_main']): ?>
                        <span class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-[8px] text-center py-0.5 uppercase tracking-tighter">Main</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Upload More Images</label>
                <input type="file" name="images[]" multiple class="w-full border p-3 rounded">
            </div>

            <div class="pt-6">
                <button type="submit" class="bg-black text-white px-10 py-4 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition shadow-lg">Update Product</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
