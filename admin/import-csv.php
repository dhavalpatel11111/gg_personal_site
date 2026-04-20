<?php
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, "r");
    $header = fgetcsv($handle); // Skip header row

    $count = 0;
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $name = sanitize($data[0]);
        $sku = sanitize($data[1]);
        $category_id = (int)$data[2];
        $price = (float)$data[3];
        $mrp = (float)$data[4];
        $stock = (int)$data[5];
        $meesho_link = sanitize($data[6]);
        $slug = slugify($name);

        $stmt = $pdo->prepare("INSERT INTO products (name, sku, category_id, price, mrp, stock_quantity, meesho_link, slug, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')");
        if ($stmt->execute([$name, $sku, $category_id, $price, $mrp, $stock, $meesho_link, $slug])) {
            $count++;
        }
    }
    fclose($handle);
    redirect("import-csv.php?msg=$count products imported successfully");
}
?>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded shadow-sm p-8">
        <h2 class="text-2xl font-bold uppercase tracking-widest mb-4">Bulk Import Products</h2>
        <p class="text-gray-500 text-sm mb-8">Upload a CSV file to add multiple products at once.</p>

        <?php if (isset($_GET['msg'])): ?>
        <div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-xs text-yellow-800 flex justify-between items-center">
            <div>
                <h4 class="font-bold mb-2 uppercase">CSV Format Guide:</h4>
                <p>Your CSV should have these columns in order:</p>
                <p class="font-mono mt-1">name, sku, category_id, price, mrp, stock, meesho_link</p>
            </div>
            <a href="csv-template.php" class="bg-yellow-600 text-white px-3 py-2 rounded font-bold uppercase tracking-widest hover:bg-yellow-700 transition">Download Template</a>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-6">
                <label class="block text-xs uppercase tracking-widest font-bold mb-2">Choose CSV File</label>
                <input type="file" name="csv_file" accept=".csv" class="w-full border p-3 rounded" required>
            </div>
            <button type="submit" class="bg-black text-white px-10 py-4 rounded font-bold uppercase tracking-widest hover:bg-yellow-600 transition w-full">Start Import</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
