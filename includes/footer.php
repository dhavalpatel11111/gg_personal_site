<?php
// includes/footer.php
$footer_text = getSetting($pdo, 'footer_text');
$phone = getSetting($pdo, 'phone');
$email = getSetting($pdo, 'email');
$address = getSetting($pdo, 'address');
$whatsapp_no = getSetting($pdo, 'whatsapp_number');
?>
    <!-- Footer -->
    <footer class="bg-black text-white pt-16 pb-8 border-t border-gray-800">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div>
                <h3 class="luxury-font text-2xl gold-text mb-6 uppercase tracking-widest"><?php echo getSetting($pdo, 'site_name'); ?></h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Elevating your style with our premium collection of imitation jewellery. Quality and elegance at your fingertips.
                </p>
                <div class="mt-6 flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-youtube text-xl"></i></a>
                </div>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold mb-6 uppercase tracking-wider">Quick Links</h4>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li><a href="index.php" class="hover:text-yellow-500">Home</a></li>
                    <li><a href="products.php" class="hover:text-yellow-500">Shop All</a></li>
                    <li><a href="about.php" class="hover:text-yellow-500">About Us</a></li>
                    <li><a href="contact.php" class="hover:text-yellow-500">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-6 uppercase tracking-wider">Customer Care</h4>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li><a href="policy.php?type=terms" class="hover:text-yellow-500">Terms & Conditions</a></li>
                    <li><a href="policy.php?type=privacy" class="hover:text-yellow-500">Privacy Policy</a></li>
                    <li><a href="policy.php?type=shipping" class="hover:text-yellow-500">Shipping Policy</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-6 uppercase tracking-wider">Contact Us</h4>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li class="flex items-start space-x-3">
                        <i class="fa fa-map-marker-alt mt-1 gold-text"></i>
                        <span><?php echo $address; ?></span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa fa-phone gold-text"></i>
                        <span><?php echo $phone; ?></span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa fa-envelope gold-text"></i>
                        <span><?php echo $email; ?></span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="container mx-auto px-4 mt-16 pt-8 border-t border-gray-800 text-center text-gray-500 text-xs">
            <?php echo $footer_text; ?>
        </div>
    </footer>

    <!-- WhatsApp Concierge Widget -->
    <div id="wa-widget" class="fixed bottom-6 right-6 z-50">
        <div id="wa-card" class="hidden bg-white rounded-2xl shadow-2xl w-80 mb-4 overflow-hidden border border-gray-100 animate-slide-up">
            <div class="bg-black p-4 flex items-center space-x-3">
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name=Support&background=D4AF37&color=fff" class="w-10 h-10 rounded-full">
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                </div>
                <div>
                    <h5 class="text-white text-sm font-bold">Luxury Concierge</h5>
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest">Online | Replies in mins</p>
                </div>
            </div>
            <div class="p-6 bg-gray-50">
                <p class="text-xs text-gray-600 leading-relaxed mb-4">Hello! ✨ How can I help you find the perfect jewellery today?</p>
                <a href="https://wa.me/<?php echo $whatsapp_no; ?>?text=Hello, I need some help with your collection." target="_blank" class="block bg-green-600 text-white text-center py-3 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-green-700 transition">Start Chat</a>
            </div>
        </div>
        <button onclick="toggleWACard()" class="bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition-all ml-auto">
            <i class="fab fa-whatsapp text-3xl"></i>
        </button>
    </div>

    <!-- FOMO Notification -->
    <div id="fomo-box" class="fixed bottom-6 left-6 z-40 hidden md:flex bg-white p-4 rounded-lg shadow-xl border border-gray-100 items-center space-x-4 animate-slide-right max-w-xs transition-opacity duration-500">
        <div class="w-12 h-12 flex-shrink-0 bg-yellow-50 rounded flex items-center justify-center">
            <i class="fa fa-shopping-bag gold-text"></i>
        </div>
        <div>
            <p id="fomo-text" class="text-[11px] text-gray-600 leading-tight">Someone from <b>Mumbai</b> just ordered a <b>Bridal Necklace Set!</b></p>
            <p class="text-[9px] text-gray-400 mt-1 uppercase tracking-tighter">2 minutes ago</p>
        </div>
    </div>

    <style>
        @keyframes slide-up { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slide-right { from { transform: translateX(-20px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .animate-slide-up { animation: slide-up 0.3s ease forwards; }
        .animate-slide-right { animation: slide-right 0.5s ease forwards; }
    </style>

    <script>
        function toggleWACard() {
            document.getElementById('wa-card').classList.toggle('hidden');
        }

        // FOMO Logic
        const fomoLocations = ["Delhi", "Mumbai", "Bangalore", "Pune", "Chennai", "Kolkata", "Surat", "Ahmedabad", "Jaipur"];
        const fomoProducts = ["Gold Plated Necklace", "Kundan Earrings", "Bridal Combo Set", "Diamond Studs", "Antique Bracelet", "Silver Anklets", "Choker Set"];
        const fomoBox = document.getElementById('fomo-box');
        const fomoText = document.getElementById('fomo-text');

        function showFOMO() {
            const loc = fomoLocations[Math.floor(Math.random() * fomoLocations.length)];
            const prod = fomoProducts[Math.floor(Math.random() * fomoProducts.length)];
            fomoText.innerHTML = `Someone from <b>${loc}</b> just ordered a <b>${prod}!</b>`;
            
            fomoBox.classList.remove('hidden');
            setTimeout(() => {
                fomoBox.classList.add('opacity-0');
                setTimeout(() => {
                    fomoBox.classList.add('hidden');
                    fomoBox.classList.remove('opacity-0');
                }, 500);
            }, 5000);
        }

        // Show FOMO every 20-40 seconds
        setTimeout(() => {
            showFOMO();
            setInterval(showFOMO, Math.floor(Math.random() * 20000) + 20000);
        }, 5000);
    </script>
</body>
</html>
