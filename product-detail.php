<?php
include 'includes/header.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
if (!$slug) redirect('products.php');

// Fetch Product Details
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 'active'");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) redirect('products.php');

// Fetch Product Images
$stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC");
$stmt->execute([$product['id']]);
$images = $stmt->fetchAll();

// NEW: Complete the Look (Manual Pairings)
$related_products = [];
if (!empty($product['related_product_ids'])) {
    $ids = array_map('intval', explode(',', $product['related_product_ids']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.id IN ($placeholders) AND p.status = 'active'");
    $stmt->execute($ids);
    $related_products = $stmt->fetchAll();
}

// Fallback: If no manual pairings, show category-based related products
if (empty($related_products)) {
    $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' LIMIT 4");
    $stmt->execute([$product['category_id'], $product['id']]);
    $related_products = $stmt->fetchAll();
}

$whatsapp_number = getSetting($pdo, 'whatsapp_number');
$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<style>
    .zoom-container { overflow: hidden; position: relative; cursor: zoom-in; }
    .zoom-container img { transition: transform 0.3s ease; }
    .zoom-container:hover img { transform: scale(1.5); }
    #lightbox { display: none; }
    #lightbox.active { display: flex; }
</style>

<!-- Lightbox -->
<div id="lightbox" class="fixed inset-0 z-[100] bg-black/95 flex-col items-center justify-center p-4 md:p-10">
    <button onclick="closeLightbox()" class="absolute top-10 right-10 text-white text-4xl hover:text-yellow-600 transition">&times;</button>
    <img id="lightbox-img" src="" class="max-w-full max-h-[80vh] object-contain shadow-2xl">
    <div class="mt-8 flex space-x-4 overflow-x-auto p-4 max-w-full">
        <?php foreach($images as $img): ?>
        <img src="<?php echo $img['image_path']; ?>" onclick="setLightboxImg('<?php echo $img['image_path']; ?>')" class="h-20 w-20 flex-shrink-0 object-cover rounded cursor-pointer border-2 border-transparent hover:border-yellow-600 transition">
        <?php endforeach; ?>
    </div>
</div>

<div class="bg-white py-12 md:py-24">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-16">
            <!-- Product Images -->
            <div class="w-full md:w-1/2">
                <div class="mb-6 bg-gray-50 rounded-lg overflow-hidden border border-gray-100 zoom-container relative group" onclick="openLightbox()">
                    <img id="main-image" src="<?php echo !empty($images) ? $images[0]['image_path'] : 'https://via.placeholder.com/600x800?text=Jewellery'; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-auto object-cover">
                    <div class="absolute bottom-4 right-4 bg-black/50 text-white p-2 rounded-full text-xs opacity-0 group-hover:opacity-100 transition">
                        <i class="fa fa-expand"></i>
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <?php foreach($images as $img): ?>
                    <div class="cursor-pointer border border-transparent hover:border-yellow-600 transition p-1" onclick="document.getElementById('main-image').src='<?php echo $img['image_path']; ?>'">
                        <img src="<?php echo $img['image_path']; ?>" alt="Thumbnail" class="w-full h-24 object-cover rounded">
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($product['video_url']): ?>
                <div class="mt-8">
                    <h4 class="text-xs uppercase tracking-widest font-bold mb-4">Product Video</h4>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden">
                        <?php 
                        $vid_url = $product['video_url'];
                        if (strpos($vid_url, 'youtube.com') !== false || strpos($vid_url, 'youtu.be') !== false) {
                            $vid_id = '';
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $vid_url, $match)) {
                                $vid_id = $match[1];
                            }
                            echo '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/'.$vid_id.'" frameborder="0" allowfullscreen></iframe>';
                        } else {
                            echo '<video src="'.$vid_url.'" controls class="w-full h-full"></video>';
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="w-full md:w-1/2">
                <div class="flex justify-between items-start mb-6">
                    <nav class="text-[10px] md:text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400">
                        <a href="index.php" class="hover:text-black transition">Home</a>
                        <span class="mx-2 opacity-30">/</span>
                        <a href="products.php?category=<?php echo $product['category_id']; ?>" class="hover:text-black transition"><?php echo $product['category_name']; ?></a>
                    </nav>
                    <button onclick="toggleWishlist(<?php echo $product['id']; ?>)" id="wishlist-btn" class="text-gray-200 hover:text-red-500 transition text-2xl">
                        <i class="fa fa-heart"></i>
                    </button>
                </div>
                
                <h1 class="text-3xl md:text-5xl luxury-font mb-6 uppercase tracking-wider leading-tight"><?php echo $product['name']; ?></h1>
                
                <div class="flex items-center space-x-4 mb-8">
                    <?php if ($product['custom_label']): ?>
                        <span class="bg-[#121212] text-[#D4AF37] px-4 py-1.5 text-[9px] font-bold uppercase tracking-[0.2em] shadow-lg"><?php echo $product['custom_label']; ?></span>
                    <?php endif; ?>
                    <span class="text-gray-400 text-[10px] font-bold tracking-[0.2em] uppercase">Ref: <?php echo $product['sku']; ?></span>
                </div>

                <!-- NEW: Scarcity Bar -->
                <?php if($product['stock_quantity'] > 0 && $product['stock_quantity'] < 10): ?>
                <div class="mb-10 bg-[#F9F9F9] p-6 rounded-2xl border border-gray-100">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-[10px] uppercase font-bold text-red-600 tracking-[0.2em] flex items-center">
                            <span class="relative flex h-2 w-2 mr-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                            High Demand
                        </span>
                        <span class="text-[11px] font-bold text-gray-900"><?php echo $product['stock_quantity']; ?> units remaining</span>
                    </div>
                    <div class="w-full bg-gray-200 h-1 rounded-full overflow-hidden">
                        <div class="bg-red-600 h-full rounded-full transition-all duration-1000" style="width: <?php echo ($product['stock_quantity'] / 10) * 100; ?>%"></div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="flex items-baseline space-x-6 mb-10">
                    <span class="text-4xl font-bold gold-text tracking-tighter"><?php echo formatCurrency($product['price']); ?></span>
                    <span class="text-xl text-gray-300 line-through font-light"><?php echo formatCurrency($product['mrp']); ?></span>
                </div>

                <div class="prose prose-sm max-w-none text-gray-500 leading-relaxed mb-10 border-b border-gray-100 pb-10">
                    <?php echo $product['short_description']; ?>
                </div>

                <div class="mb-12">
                    <div class="flex items-center space-x-6 mb-8">
                        <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Select Quantity</label>
                        <div class="flex items-center bg-gray-50 rounded-full px-2 py-1 border border-gray-100">
                            <button onclick="changeQty(-1)" class="w-10 h-10 flex items-center justify-center hover:text-yellow-600 transition text-lg">-</button>
                            <input type="number" id="quantity" value="1" min="1" class="w-12 bg-transparent text-center font-bold focus:outline-none" readonly>
                            <button onclick="changeQty(1)" class="w-10 h-10 flex items-center justify-center hover:text-yellow-600 transition text-lg">+</button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-5">
                        <button onclick="orderOnWhatsApp()" class="flex-[2] bg-[#25D366] text-white px-10 py-5 rounded-full font-bold uppercase text-[11px] tracking-[0.2em] hover:bg-[#128C7E] transition-all duration-300 flex items-center justify-center space-x-3 shadow-[0_15px_30px_rgba(37,211,102,0.2)]">
                            <i class="fab fa-whatsapp text-xl"></i>
                            <span>Order via WhatsApp</span>
                        </button>
                        
                        <?php if ($product['meesho_link']): ?>
                        <a href="<?php echo $product['meesho_link']; ?>" target="_blank" onclick="trackClick(<?php echo $product['id']; ?>, 'meesho')" class="flex-1 bg-black text-white px-10 py-5 rounded-full font-bold uppercase text-[11px] tracking-[0.2em] hover:bg-yellow-600 transition-all duration-300 flex items-center justify-center">
                            <span>Buy on Meesho</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="space-y-6 border-t pt-8">
                    <div class="flex items-center space-x-3 text-sm">
                        <i class="fa fa-truck gold-text w-6 text-center"></i>
                        <span class="text-gray-600">Free delivery on orders above ₹999</span>
                    </div>
                    <div class="flex items-center space-x-3 text-sm">
                        <i class="fa fa-sync gold-text w-6 text-center"></i>
                        <span class="text-gray-600">7 Days replacement policy</span>
                    </div>
                    <div class="flex items-center space-x-3 text-sm">
                        <i class="fa fa-medal gold-text w-6 text-center"></i>
                        <span class="text-gray-600">100% Premium quality assured</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="mt-24 border-t pt-12">
            <div class="flex space-x-12 border-b mb-8 overflow-x-auto pb-4">
                <button class="text-sm font-bold uppercase tracking-widest border-b-2 border-yellow-600 pb-4">Description</button>
                <button class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-black transition pb-4">Specifications</button>
                <button class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-black transition pb-4">Reviews</button>
            </div>
            <div class="prose max-w-none text-gray-600 leading-relaxed">
                <?php echo nl2br($product['long_description']); ?>
            </div>
        </div>

        <!-- Complete the Look -->
        <?php if (!empty($related_products)): ?>
        <div class="mt-32">
            <h2 class="text-3xl luxury-font mb-12 uppercase tracking-widest text-center">Complete the Look</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <?php foreach($related_products as $rp): ?>
                <div class="group">
                    <div class="relative overflow-hidden bg-gray-100 aspect-[4/5] mb-4">
                        <img src="<?php echo $rp['image_path'] ?: 'https://via.placeholder.com/400x500?text=Jewellery'; ?>" alt="<?php echo $rp['name']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <a href="product-detail.php?slug=<?php echo $rp['slug']; ?>" class="bg-white text-black px-6 py-3 uppercase text-xs font-bold tracking-widest hover:bg-black hover:text-white transition">View Details</a>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider mb-2 text-center truncate"><a href="product-detail.php?slug=<?php echo $rp['slug']; ?>"><?php echo $rp['name']; ?></a></h3>
                    <p class="text-center font-bold gold-text"><?php echo formatCurrency($rp['price']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Lightbox Logic
function openLightbox() {
    const mainImg = document.getElementById('main-image').src;
    document.getElementById('lightbox-img').src = mainImg;
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scroll
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = 'auto';
}
function setLightboxImg(src) {
    document.getElementById('lightbox-img').src = src;
}

function changeQty(amt) {
    const qty = document.getElementById('quantity');
    let val = parseInt(qty.value) + amt;
    if (val < 1) val = 1;
    qty.value = val;
}

function trackClick(productId, type) {
    fetch('track_click.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}&type=${type}`
    });
}

function orderOnWhatsApp() {
    trackClick(<?php echo $product['id']; ?>, 'whatsapp');
    const qty = document.getElementById('quantity').value;
    const productName = "<?php echo addslashes($product['name']); ?>";
    const price = "<?php echo formatCurrency($product['price']); ?>";
    const sku = "<?php echo $product['sku']; ?>";
    const link = "<?php echo $current_url; ?>";
    
    let message = `Hello, I want to order this product:\n\n`;
    message += `Product Name: ${productName}\n`;
    message += `Price: ${price}\n`;
    message += `Product Code: ${sku}\n`;
    message += `Quantity: ${qty}\n`;
    message += `Link: ${link}`;
    
    const encodedMessage = encodeURIComponent(message);
    const whatsappUrl = `https://wa.me/<?php echo $whatsapp_number; ?>?text=${encodedMessage}`;
    
    fetch('log_whatsapp.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=<?php echo $product['id']; ?>&quantity=${qty}&message=${encodedMessage}`
    });

    window.open(whatsappUrl, '_blank');
}

// Wishlist Logic
function getWishlist() {
    return JSON.parse(localStorage.getItem('wishlist') || '[]');
}

function updateWishlistUI() {
    const wishlist = getWishlist();
    const btn = document.getElementById('wishlist-btn');
    if (wishlist.includes(<?php echo $product['id']; ?>)) {
        btn.classList.add('text-red-500');
        btn.classList.remove('text-gray-300');
    } else {
        btn.classList.remove('text-red-500');
        btn.classList.add('text-gray-300');
    }
}

function toggleWishlist(id) {
    let wishlist = getWishlist();
    if (wishlist.includes(id)) {
        wishlist = wishlist.filter(item => item !== id);
    } else {
        wishlist.push(id);
    }
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateWishlistUI();
}

updateWishlistUI();
</script>

<?php include 'includes/footer.php'; ?>
