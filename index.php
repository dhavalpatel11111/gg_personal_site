<?php
include 'includes/header.php';

// Fetch active slides
$hero_slides = $pdo->query("SELECT * FROM hero_slides WHERE status = 'active' ORDER BY order_no ASC")->fetchAll();

// Fetch Featured Categories
$stmt = $pdo->query("SELECT * FROM categories WHERE status = 'active' LIMIT 5");
$categories = $stmt->fetchAll();

// Fetch Trending Products
$stmt = $pdo->query("SELECT p.*, pi.image_path FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.status = 'active' AND p.is_trending = 1 LIMIT 4");
$trending_products = $stmt->fetchAll();

// Fetch Best Seller Products (using featured as best seller for now)
$stmt = $pdo->query("SELECT p.*, pi.image_path FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.status = 'active' AND p.is_featured = 1 LIMIT 8");
$featured_products = $stmt->fetchAll();
?>

<!-- Hero Slider -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="swiper heroSwiper">
    <div class="swiper-wrapper">
        <?php if(empty($hero_slides)): ?>
            <!-- Fallback Slide if no slides in DB -->
            <div class="swiper-slide relative h-[80vh] flex items-center bg-black overflow-hidden">
                <div class="absolute inset-0 opacity-60">
                    <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Luxury Jewellery" class="w-full h-full object-cover">
                </div>
                <div class="container mx-auto px-4 relative z-10 text-center">
                    <h1 class="text-5xl md:text-7xl gold-text luxury-font mb-6 leading-tight uppercase tracking-widest"><?php echo getSetting($pdo, 'hero_text'); ?></h1>
                    <a href="products.php" class="bg-yellow-600 text-black px-10 py-4 font-bold uppercase tracking-widest hover:bg-yellow-500 transition-all">Shop Collection</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach($hero_slides as $slide): ?>
            <div class="swiper-slide relative h-[80vh] flex items-center bg-black overflow-hidden">
                <div class="absolute inset-0 opacity-60">
                    <img src="<?php echo $slide['image_path']; ?>" alt="<?php echo $slide['title']; ?>" class="w-full h-full object-cover">
                </div>
                <div class="container mx-auto px-4 relative z-10 text-center">
                    <p class="text-white uppercase tracking-[0.4em] text-xs mb-4 opacity-80"><?php echo $slide['subtitle']; ?></p>
                    <h1 class="text-5xl md:text-7xl gold-text luxury-font mb-8 leading-tight uppercase tracking-widest">
                        <?php echo $slide['title']; ?>
                    </h1>
                    <a href="<?php echo $slide['link_url'] ?: 'products.php'; ?>" class="bg-yellow-600 text-black px-10 py-4 font-bold uppercase tracking-widest hover:bg-yellow-500 transition-all">Explore Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next !text-white !opacity-50 hover:!opacity-100 transition"></div>
    <div class="swiper-button-prev !text-white !opacity-50 hover:!opacity-100 transition"></div>
</div>

<script>
    var swiper = new Swiper(".heroSwiper", {
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    });
</script>

<!-- Categories Section -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="gold-text uppercase tracking-[0.3em] text-[10px] font-bold block mb-3">Curated Collections</span>
            <h2 class="text-4xl md:text-5xl luxury-font uppercase tracking-widest">Shop By Category</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 md:gap-10">
            <?php foreach($categories as $cat): ?>
            <a href="products.php?category=<?php echo $cat['id']; ?>" class="group text-center">
                <div class="aspect-square bg-[#F9F9F9] rounded-full mb-6 flex items-center justify-center group-hover:bg-[#121212] group-hover:text-[#D4AF37] transition-all duration-500 shadow-sm group-hover:shadow-xl">
                    <i class="fa fa-gem text-2xl md:text-3xl"></i>
                </div>
                <h3 class="font-bold text-[11px] uppercase tracking-[0.2em] text-gray-500 group-hover:text-black transition-colors"><?php echo $cat['name']; ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php 
// Fetch active offers for homepage
$stmt = $pdo->query("SELECT * FROM offers WHERE status = 'active' LIMIT 2");
$featured_offers = $stmt->fetchAll();
?>

<!-- Featured Offers Section -->
<?php if(!empty($featured_offers)): ?>
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach($featured_offers as $off): ?>
            <div class="relative group h-80 overflow-hidden rounded-lg bg-black flex items-center">
                <?php if($off['image_path']): ?>
                    <img src="<?php echo $off['image_path']; ?>" class="absolute inset-0 w-full h-full object-cover opacity-60 transition-transform duration-700 group-hover:scale-110">
                <?php endif; ?>
                <div class="relative z-10 p-12 w-full">
                    <span class="bg-yellow-600 text-black px-4 py-1 text-[10px] font-bold uppercase tracking-widest mb-4 inline-block"><?php echo $off['offer_type']; ?></span>
                    <h3 class="text-3xl text-white luxury-font uppercase tracking-widest mb-2"><?php echo $off['title']; ?></h3>
                    <p class="text-gray-300 text-sm mb-6 uppercase tracking-wider"><?php echo $off['subtitle']; ?></p>
                    <a href="<?php echo $off['link_url'] ?: 'products.php'; ?>" class="text-white border-b-2 border-yellow-600 pb-1 text-xs font-bold uppercase tracking-widest hover:text-yellow-500 transition">View Details</a>
                </div>
                <div class="absolute inset-0 border-[15px] border-white/5 pointer-events-none"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trending Products -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="gold-text uppercase tracking-widest text-sm font-semibold">Most Wanted</span>
                <h2 class="text-4xl luxury-font mt-2 uppercase">Trending Now</h2>
            </div>
            <a href="products.php" class="border-b-2 border-yellow-600 pb-1 uppercase tracking-widest text-xs font-bold hover:text-yellow-600">View All</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php foreach($trending_products as $product): ?>
            <div class="group">
                <div class="relative overflow-hidden bg-gray-200 aspect-[4/5] mb-4">
                    <img src="<?php echo $product['image_path'] ?: 'https://via.placeholder.com/400x500?text=Jewellery'; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <?php if ($product['custom_label']): ?>
                    <div class="absolute top-4 left-4 bg-yellow-600 text-black px-3 py-1 text-[10px] font-bold uppercase tracking-widest shadow-lg z-10"><?php echo $product['custom_label']; ?></div>
                    <?php else: ?>
                    <div class="absolute top-4 left-4 bg-black text-white px-3 py-1 text-xs uppercase tracking-tighter">Trending</div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <a href="product-detail.php?slug=<?php echo $product['slug']; ?>" class="bg-white text-black px-6 py-3 uppercase text-xs font-bold tracking-widest hover:bg-black hover:text-white transition">Quick View</a>
                    </div>
                </div>
                <h3 class="text-sm font-semibold uppercase tracking-wider mb-2"><a href="product-detail.php?slug=<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h3>
                <div class="flex items-center space-x-3">
                    <span class="text-lg font-bold"><?php echo formatCurrency($product['price']); ?></span>
                    <span class="text-gray-400 line-through text-sm"><?php echo formatCurrency($product['mrp']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Promo Section -->
<section class="py-20 bg-black text-white relative overflow-hidden">
    <div class="container mx-auto px-4 text-center relative z-10">
        <span class="gold-text uppercase tracking-widest text-sm font-semibold mb-4 block">Exclusive Offer</span>
        <h2 class="text-4xl luxury-font mb-6 uppercase tracking-widest">Special Discount For You</h2>
        <p class="text-gray-400 max-w-xl mx-auto mb-10">Use the code below on your WhatsApp inquiry to get an extra discount on your first order.</p>
        <div class="inline-block border-2 border-dashed border-yellow-600 px-8 py-4 mb-10">
            <span class="text-3xl font-bold tracking-[0.5em] gold-text uppercase">GOLD10</span>
        </div>
        <div>
            <a href="products.php" class="bg-yellow-600 text-black px-12 py-4 font-bold uppercase tracking-widest hover:bg-yellow-500 transition">Shop Now</a>
        </div>
    </div>
    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-yellow-900 opacity-20 rounded-full blur-3xl"></div>
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-yellow-900 opacity-20 rounded-full blur-3xl"></div>
</section>

<!-- Features Section -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12 text-center">
        <div>
            <i class="fa fa-medal text-4xl gold-text mb-6"></i>
            <h4 class="luxury-font text-xl uppercase mb-3">Premium Quality</h4>
            <p class="text-gray-500 text-sm">Finest materials used for long lasting shine.</p>
        </div>
        <div>
            <i class="fa fa-shipping-fast text-4xl gold-text mb-6"></i>
            <h4 class="luxury-font text-xl uppercase mb-3">Fast Delivery</h4>
            <p class="text-gray-500 text-sm">Safe and secure delivery across the nation.</p>
        </div>
        <div>
            <i class="fa fa-headset text-4xl gold-text mb-6"></i>
            <h4 class="luxury-font text-xl uppercase mb-3">Expert Support</h4>
            <p class="text-gray-500 text-sm">Dedicated WhatsApp support for all queries.</p>
        </div>
        <div>
            <i class="fa fa-shield-alt text-4xl gold-text mb-6"></i>
            <h4 class="luxury-font text-xl uppercase mb-3">Secure Payments</h4>
            <p class="text-gray-500 text-sm">Trusted by thousands of customers via Meesho.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
