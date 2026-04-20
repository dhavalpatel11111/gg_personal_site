<?php
include 'includes/header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $message = sanitize($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $message]);
    $msg = "Thank you for reaching out! We will contact you soon.";
}

$phone_site = getSetting($pdo, 'phone');
$email_site = getSetting($pdo, 'email');
$address_site = getSetting($pdo, 'address');
?>

<div class="bg-gray-50 py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto bg-white shadow-2xl overflow-hidden rounded-lg flex flex-col md:flex-row">
            <!-- Contact Info -->
            <div class="w-full md:w-2/5 bg-black text-white p-12">
                <h2 class="luxury-font text-3xl gold-text mb-8 uppercase tracking-widest">Contact Us</h2>
                <p class="text-gray-400 mb-12">Have a question? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                
                <div class="space-y-8">
                    <div class="flex items-start space-x-4">
                        <i class="fa fa-map-marker-alt mt-1 gold-text text-xl"></i>
                        <div>
                            <h4 class="font-bold uppercase tracking-wider text-sm mb-1">Our Studio</h4>
                            <p class="text-gray-400 text-sm"><?php echo $address_site; ?></p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <i class="fa fa-phone mt-1 gold-text text-xl"></i>
                        <div>
                            <h4 class="font-bold uppercase tracking-wider text-sm mb-1">Call Us</h4>
                            <p class="text-gray-400 text-sm"><?php echo $phone_site; ?></p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <i class="fa fa-envelope mt-1 gold-text text-xl"></i>
                        <div>
                            <h4 class="font-bold uppercase tracking-wider text-sm mb-1">Email Us</h4>
                            <p class="text-gray-400 text-sm"><?php echo $email_site; ?></p>
                        </div>
                    </div>
                </div>

                <div class="mt-16">
                    <h4 class="font-bold uppercase tracking-wider text-sm mb-6 gold-text">Follow Our Journey</h4>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="w-full md:w-3/5 p-12">
                <?php if ($msg): ?>
                <div class="bg-green-50 text-green-600 p-6 mb-8 rounded border border-green-100 font-bold uppercase tracking-widest text-xs">
                    <?php echo $msg; ?>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-bold text-gray-400 mb-2">Your Name</label>
                            <input type="text" name="name" class="w-full border-b-2 border-gray-100 focus:border-yellow-600 outline-none py-3 transition-all" required>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-bold text-gray-400 mb-2">Email Address</label>
                            <input type="email" name="email" class="w-full border-b-2 border-gray-100 focus:border-yellow-600 outline-none py-3 transition-all" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold text-gray-400 mb-2">Phone Number</label>
                        <input type="text" name="phone" class="w-full border-b-2 border-gray-100 focus:border-yellow-600 outline-none py-3 transition-all" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest font-bold text-gray-400 mb-2">Message</label>
                        <textarea name="message" rows="5" class="w-full border-b-2 border-gray-100 focus:border-yellow-600 outline-none py-3 transition-all resize-none" required></textarea>
                    </div>
                    <button type="submit" class="bg-black text-white px-12 py-5 font-bold uppercase tracking-widest hover:bg-yellow-600 transition-all shadow-lg">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="h-[450px] w-full bg-gray-200">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.8038580885!2d72.8633633!3d19.0272044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDAxJzM3LjkiTiA3MsKwNTEnNDguMSJF!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<?php include 'includes/footer.php'; ?>
