<?php
include 'includes/header.php';

$offers = $pdo->query("SELECT * FROM offers WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
?>

<div class="bg-gray-50 py-24 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="text-center mb-20">
            <span class="gold-text uppercase tracking-[0.3em] text-sm font-bold block mb-4">Limited Time</span>
            <h1 class="luxury-font text-5xl md:text-6xl uppercase tracking-widest">Exclusive Offers</h1>
            <p class="text-gray-500 mt-6 max-w-2xl mx-auto">Discover our curated deals and bundles designed to bring more elegance to your collection at exceptional value.</p>
        </div>

        <?php if(empty($offers)): ?>
            <div class="text-center py-20 bg-white rounded-lg shadow-sm">
                <i class="fa fa-gift text-6xl text-gray-100 mb-6"></i>
                <p class="text-gray-400 uppercase tracking-widest text-sm">No active offers at the moment. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach($offers as $offer): ?>
                <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col">
                    <div class="relative h-64 overflow-hidden">
                        <?php if($offer['image_path']): ?>
                            <img src="<?php echo $offer['image_path']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <?php else: ?>
                            <div class="w-full h-full bg-black flex items-center justify-center">
                                <i class="fa fa-gem text-5xl gold-text opacity-20"></i>
                            </div>
                        <?php endif; ?>
                        <div class="absolute top-6 left-6">
                            <span class="bg-yellow-600 text-black px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-lg">
                                <?php echo $offer['offer_type']; ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <h3 class="luxury-font text-2xl mb-2 uppercase tracking-wide"><?php echo $offer['title']; ?></h3>
                        <p class="gold-text text-xs font-bold uppercase tracking-widest mb-4"><?php echo $offer['subtitle']; ?></p>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8 flex-1"><?php echo $offer['description']; ?></p>
                        
                        <a href="<?php echo $offer['link_url'] ?: 'products.php'; ?>" class="inline-block bg-black text-white text-center py-4 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-yellow-600 hover:text-black transition-all">
                            Claim This Offer
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
