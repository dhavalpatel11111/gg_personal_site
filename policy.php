<?php
include 'includes/header.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'terms';
$title = "Terms & Conditions";
$content_key = 'terms_content';

if ($type == 'privacy') {
    $title = "Privacy Policy";
    $content_key = 'privacy_content';
} elseif ($type == 'shipping') {
    $title = "Shipping Policy";
    $content_key = 'shipping_content';
}

$content = getSetting($pdo, $content_key);
?>

<div class="bg-gray-50 py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white p-12 shadow-sm rounded-lg">
            <h1 class="luxury-font text-4xl mb-8 uppercase tracking-widest gold-text"><?php echo $title; ?></h1>
            <div class="prose max-w-none text-gray-600 leading-relaxed">
                <?php echo $content ? $content : "<p>Content coming soon...</p>"; ?>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-100">
                <a href="index.php" class="text-xs font-bold uppercase tracking-widest hover:text-yellow-600 transition">
                    <i class="fa fa-arrow-left mr-2"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
