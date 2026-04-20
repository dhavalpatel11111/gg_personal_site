<?php
include 'includes/header.php';

// Pagination
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';

$query = "SELECT p.*, pi.image_path FROM products p 
          LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
          WHERE p.status = 'active'";
$params = [];

if ($category_id) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($search) {
    $query .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Sorting
switch ($sort) {
    case 'price_low': $query .= " ORDER BY p.price ASC"; break;
    case 'price_high': $query .= " ORDER BY p.price DESC"; break;
    default: $query .= " ORDER BY p.created_at DESC"; break;
}

$query .= " LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get Categories for Sidebar
$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
?>

<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="w-full md:w-1/4">
                <div class="bg-white p-6 rounded-lg shadow-sm sticky top-24">
                    <h3 class="luxury-font text-xl uppercase mb-6 border-b pb-4">Filters</h3>
                    
                    <form action="products.php" method="GET" id="filter-form">
                        <div class="mb-8">
                            <label class="block text-xs uppercase tracking-widest font-bold mb-4">Search</label>
                            <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search product..." class="w-full border p-3 text-sm focus:outline-none focus:border-yellow-600">
                        </div>

                        <div class="mb-8">
                            <label class="block text-xs uppercase tracking-widest font-bold mb-4">Categories</label>
                            <div class="space-y-3">
                                <label class="flex items-center space-x-3 text-sm cursor-pointer">
                                    <input type="radio" name="category" value="" <?php echo !$category_id ? 'checked' : ''; ?> onchange="this.form.submit()" class="form-radio text-yellow-600">
                                    <span>All Categories</span>
                                </label>
                                <?php foreach($categories as $cat): ?>
                                <label class="flex items-center space-x-3 text-sm cursor-pointer">
                                    <input type="radio" name="category" value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'checked' : ''; ?> onchange="this.form.submit()" class="form-radio text-yellow-600">
                                    <span><?php echo $cat['name']; ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="block text-xs uppercase tracking-widest font-bold mb-4">Sort By</label>
                            <select name="sort" onchange="this.form.submit()" class="w-full border p-3 text-sm focus:outline-none focus:border-yellow-600 bg-white">
                                <option value="latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>New Arrivals</option>
                                <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            </select>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Product Grid -->
            <main class="w-full md:w-3/4">
                <div class="flex justify-between items-center mb-8">
                    <p class="text-sm text-gray-500">Showing <?php echo count($products); ?> products</p>
                </div>

                <?php if (empty($products)): ?>
                <div class="text-center py-20 bg-white rounded-lg">
                    <i class="fa fa-search text-5xl text-gray-200 mb-6"></i>
                    <p class="text-gray-500">No products found matching your criteria.</p>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 md:gap-10">
                    <?php foreach($products as $product): ?>
                    <div class="group bg-white flex flex-col h-full border border-transparent hover:border-gray-100 hover:shadow-[0_20px_50px_rgba(0,0,0,0.05)] transition-all duration-500 rounded-2xl overflow-hidden">
                        <div class="relative overflow-hidden aspect-[4/5] bg-[#F9F9F9]">
                            <img src="<?php echo $product['image_path'] ?: 'https://via.placeholder.com/400x500?text=Jewellery'; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            
                            <?php if ($product['custom_label']): ?>
                            <div class="absolute top-4 left-4 bg-[#121212] text-[#D4AF37] px-3 py-1.5 text-[9px] font-bold uppercase tracking-widest shadow-xl z-10"><?php echo $product['custom_label']; ?></div>
                            <?php endif; ?>

                            <?php if($product['stock_quantity'] <= 0): ?>
                            <div class="absolute inset-0 bg-white/60 backdrop-blur-[2px] flex items-center justify-center z-20">
                                <span class="bg-black text-white px-4 py-2 text-[10px] font-bold uppercase tracking-widest">Out of Stock</span>
                            </div>
                            <?php endif; ?>

                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                <a href="product-detail.php?slug=<?php echo $product['slug']; ?>" class="bg-white text-black px-8 py-3.5 uppercase text-[10px] font-bold tracking-[0.2em] hover:bg-black hover:text-white transition-all duration-300 shadow-2xl">Discover</a>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1 text-center">
                            <h3 class="text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2"><?php echo $product['sku']; ?></h3>
                            <h2 class="text-sm md:text-base luxury-font font-medium uppercase tracking-wider mb-3 line-clamp-1"><a href="product-detail.php?slug=<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h2>
                            <div class="mt-auto flex items-center justify-center space-x-3">
                                <span class="text-base font-bold gold-text tracking-tighter"><?php echo formatCurrency($product['price']); ?></span>
                                <span class="text-gray-300 line-through text-xs"><?php echo formatCurrency($product['mrp']); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
