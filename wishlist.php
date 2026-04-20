<?php
include 'includes/header.php';
?>

<div class="bg-gray-50 py-24 min-h-screen">
    <div class="container mx-auto px-4">
        <h1 class="luxury-font text-4xl mb-12 uppercase tracking-widest text-center">My Wishlist</h1>
        
        <div id="wishlist-container" class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Wishlist items will be loaded here via JS -->
            <div class="col-span-full text-center py-20" id="empty-wishlist">
                <i class="fa fa-heart text-6xl text-gray-200 mb-6"></i>
                <p class="text-gray-500 uppercase tracking-widest text-sm">Your wishlist is empty</p>
                <a href="products.php" class="inline-block mt-8 bg-black text-white px-10 py-4 font-bold uppercase tracking-widest hover:bg-yellow-600 transition">Go Shopping</a>
            </div>
        </div>
    </div>
</div>

<script>
async function loadWishlist() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const container = document.getElementById('wishlist-container');
    
    if (wishlist.length === 0) return;

    // Fetch product details for all IDs in wishlist
    const response = await fetch('api_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ids: wishlist })
    });
    
    const products = await response.json();
    
    if (products.length > 0) {
        document.getElementById('empty-wishlist').style.display = 'none';
        container.innerHTML = products.map(p => `
            <div class="group bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition relative">
                <button onclick="removeFromWishlist(${p.id})" class="absolute top-6 right-6 z-20 text-red-500 bg-white/80 w-8 h-8 rounded-full shadow hover:bg-red-500 hover:text-white transition">
                    <i class="fa fa-times"></i>
                </button>
                <div class="relative overflow-hidden bg-gray-100 aspect-[4/5] mb-4">
                    <img src="${p.image_path || 'https://via.placeholder.com/400x500?text=Jewellery'}" alt="${p.name}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <a href="product-detail.php?slug=${p.slug}" class="bg-white text-black px-6 py-3 uppercase text-xs font-bold tracking-widest hover:bg-black hover:text-white transition">View Details</a>
                    </div>
                </div>
                <h3 class="text-sm font-semibold uppercase tracking-wider mb-2 truncate">${p.name}</h3>
                <p class="font-bold gold-text">₹${p.price}</p>
            </div>
        `).join('');
    }
}

function removeFromWishlist(id) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    wishlist = wishlist.filter(item => item !== id);
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    location.reload();
}

loadWishlist();
</script>

<?php include 'includes/footer.php'; ?>
