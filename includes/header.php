<?php
// includes/header.php
require_once 'config/db.php';
require_once 'includes/functions.php';

$site_name = getSetting($pdo, 'site_name');
$meta_title = getSetting($pdo, 'meta_title');
$meta_desc = getSetting($pdo, 'meta_description');
$whatsapp_no = getSetting($pdo, 'whatsapp_number');
$announcement_text = getSetting($pdo, 'announcement_text');
$announcement_status = getSetting($pdo, 'announcement_status');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $meta_title; ?></title>
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #ffffff; }
        h1, h2, h3, .luxury-font { font-family: 'Playfair Display', serif; }
        .gold-text { color: #D4AF37; }
        .gold-bg { background-color: #D4AF37; }
        .gold-border { border-color: #D4AF37; }
        .bg-luxury-black { background-color: #121212; }
        
        /* Premium Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #D4AF37; border-radius: 10px; }

        /* Elegant Inputs */
        input, select, textarea { border-color: #e5e7eb; transition: all 0.3s ease; }
        input:focus { border-color: #D4AF37 !important; outline: none; ring: 0; }

        /* Search Box Refinement */
        .search-results-box { 
            max-height: 450px; 
            overflow-y: auto; 
            display: none; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid #f3f4f6;
        }
        
        .nav-link { position: relative; }
        .nav-link::after { 
            content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 1px; 
            background: #D4AF37; transition: width 0.3s ease; 
        }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="bg-white text-gray-900 overflow-x-hidden">
    <!-- Announcement Bar -->
    <?php if ($announcement_status == 'active'): ?>
    <div class="bg-[#121212] text-[#D4AF37] py-2.5 px-4 text-center text-[9px] md:text-[11px] font-semibold uppercase tracking-[0.3em] border-b border-[#D4AF37]/20">
        <?php echo $announcement_text; ?>
    </div>
    <?php endif; ?>

    <!-- Navbar -->
    <nav class="bg-black text-white sticky top-0 z-50 border-b border-white/5 backdrop-blur-md bg-black/95">
        <div class="container mx-auto px-4 py-5 flex justify-between items-center">
            <a href="index.php" class="text-2xl md:text-3xl font-bold luxury-font tracking-[0.2em] gold-text uppercase">
                <?php echo $site_name; ?>
            </a>
            
            <div class="hidden lg:flex space-x-10 text-[11px] font-bold uppercase tracking-[0.2em]">
                <a href="index.php" class="nav-link text-white/70 hover:text-white transition">Home</a>
                <a href="products.php" class="nav-link text-white/70 hover:text-white transition">Collections</a>
                <a href="offers.php" class="nav-link text-white/70 hover:text-white transition">Offers</a>
                <a href="about.php" class="nav-link text-white/70 hover:text-white transition">Our Story</a>
                <a href="contact.php" class="nav-link text-white/70 hover:text-white transition">Contact</a>
            </div>

            <div class="flex items-center space-x-6">
                <div class="relative hidden md:block">
                    <div class="flex items-center bg-white/5 border border-white/10 rounded-full px-4 py-1.5 focus-within:border-[#D4AF37] transition-all">
                        <i class="fa fa-search text-xs text-gray-500 mr-2"></i>
                        <input type="text" id="smart-search" placeholder="Search..." class="bg-transparent border-none text-white text-xs w-32 focus:w-48 transition-all outline-none">
                    </div>
                    <div id="search-results" class="absolute top-full right-0 w-80 bg-white text-black mt-4 rounded-xl overflow-hidden z-[60] search-results-box"></div>
                </div>
                <a href="wishlist.php" class="hover:text-[#D4AF37] transition text-lg relative group">
                    <i class="fa-regular fa-heart"></i>
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-[#D4AF37] rounded-full opacity-0 group-hover:opacity-100 transition"></span>
                </a>
                <button class="lg:hidden text-white hover:text-[#D4AF37] transition" id="mobile-menu-btn">
                    <i class="fa fa-bars-staggered text-xl"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-luxury-black border-t border-white/5 px-6 py-8 animate-slide-up">
            <div class="flex flex-col space-y-6 text-sm font-bold uppercase tracking-[0.2em]">
                <a href="index.php" class="hover:text-[#D4AF37]">Home</a>
                <a href="products.php" class="hover:text-[#D4AF37]">Collections</a>
                <a href="offers.php" class="hover:text-[#D4AF37]">Offers</a>
                <a href="about.php" class="hover:text-[#D4AF37]">Our Story</a>
                <a href="contact.php" class="hover:text-[#D4AF37]">Contact</a>
            </div>
        </div>
    </nav>

    <script>
        // Smart Search Logic
        const searchInput = document.getElementById('smart-search');
        const resultsBox = document.getElementById('search-results');

        searchInput.addEventListener('input', async (e) => {
            const q = e.target.value;
            if (q.length < 2) {
                resultsBox.style.display = 'none';
                return;
            }

            const res = await fetch(`api_search.php?q=${q}`);
            const products = await res.json();

            if (products.length > 0) {
                resultsBox.innerHTML = products.map(p => `
                    <a href="product-detail.php?slug=${p.slug}" class="flex items-center p-4 hover:bg-gray-50 border-b border-gray-100 transition">
                        <img src="${p.image_path || 'https://via.placeholder.com/50x50'}" class="w-12 h-12 object-cover rounded mr-4">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider">${p.name}</div>
                            <div class="text-yellow-600 text-[10px] font-bold mt-1">₹${p.price}</div>
                        </div>
                    </a>
                `).join('');
                resultsBox.style.display = 'block';
            } else {
                resultsBox.innerHTML = '<div class="p-4 text-xs text-gray-400 text-center">No products found</div>';
                resultsBox.style.display = 'block';
            }
        });

        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.style.display = 'none';
            }
        });
    </script>
