<?php
include 'includes/header.php';
?>

<div class="bg-white">
    <!-- Hero -->
    <section class="relative h-[50vh] flex items-center bg-black overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1573408302185-9127ff5f6133?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="About Luxury" class="w-full h-full object-cover">
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-5xl luxury-font gold-text mb-4 uppercase tracking-widest">Our Story</h1>
            <p class="text-white uppercase tracking-[0.3em] text-sm">Defining Elegance Since 2020</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="w-full md:w-1/2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1535633302704-b02923cfb602?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Craftsmanship" class="w-full h-auto shadow-2xl rounded">
                        <div class="absolute -bottom-8 -right-8 bg-yellow-600 text-black p-8 hidden md:block">
                            <span class="block text-4xl font-bold luxury-font">6+</span>
                            <span class="text-xs uppercase font-bold tracking-widest">Years of Trust</span>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-1/2">
                    <span class="gold-text uppercase tracking-widest text-sm font-bold block mb-4">The Legacy</span>
                    <h2 class="text-4xl luxury-font mb-8 uppercase tracking-wider">Crafting Dreams with Precision</h2>
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>At <?php echo getSetting($pdo, 'site_name'); ?>, we believe that every piece of jewellery tells a story. Our journey began with a simple vision: to bring luxury and elegance within reach of every woman who desires to shine.</p>
                        <p>Specializing in premium imitation jewellery, we meticulously curate collections that blend traditional artistry with modern design. Every necklace, earring, and ring is a testament to our commitment to quality and craftsmanship.</p>
                        <p>As a leading Meesho seller, we have earned the trust of thousands of customers across India through our dedication to authentic designs and exceptional service.</p>
                    </div>
                    <div class="mt-10 pt-10 border-t border-gray-100 grid grid-cols-2 gap-8">
                        <div>
                            <h4 class="luxury-font text-xl mb-2">Our Mission</h4>
                            <p class="text-gray-500 text-sm">To empower women with affordable luxury that enhances their natural grace.</p>
                        </div>
                        <div>
                            <h4 class="luxury-font text-xl mb-2">Our Vision</h4>
                            <p class="text-gray-500 text-sm">To become the world's most loved destination for premium imitation jewellery.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="py-20 bg-black text-white">
        <div class="container mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
            <div>
                <span class="block text-4xl font-bold gold-text mb-2">50k+</span>
                <span class="text-gray-400 uppercase tracking-widest text-xs font-bold">Happy Customers</span>
            </div>
            <div>
                <span class="block text-4xl font-bold gold-text mb-2">1000+</span>
                <span class="text-gray-400 uppercase tracking-widest text-xs font-bold">Unique Designs</span>
            </div>
            <div>
                <span class="block text-4xl font-bold gold-text mb-2">150+</span>
                <span class="text-gray-400 uppercase tracking-widest text-xs font-bold">Districts Reached</span>
            </div>
            <div>
                <span class="block text-4xl font-bold gold-text mb-2">4.8/5</span>
                <span class="text-gray-400 uppercase tracking-widest text-xs font-bold">Average Rating</span>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
