<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            redirect('index.php');
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Please fill in all fields";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Luxury Jewels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .luxury-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-black flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-10 rounded shadow-2xl">
        <div class="text-center mb-10">
            <h1 class="text-3xl luxury-font gold-text uppercase tracking-widest mb-2" style="color:#D4AF37;">Luxury Admin</h1>
            <p class="text-gray-400 text-sm">Please enter your credentials to continue</p>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-50 text-red-600 p-4 mb-6 rounded text-sm text-center">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-6">
                <label class="block text-xs uppercase tracking-widest font-bold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" class="w-full border-b-2 border-gray-200 focus:border-yellow-600 outline-none py-3 transition-all" required>
            </div>
            <div class="mb-10">
                <label class="block text-xs uppercase tracking-widest font-bold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full border-b-2 border-gray-200 focus:border-yellow-600 outline-none py-3 transition-all" required>
            </div>
            <button type="submit" class="w-full bg-black text-white py-4 font-bold uppercase tracking-widest hover:bg-yellow-600 transition-all">
                Login to Dashboard
            </button>
        </form>
    </div>
</body>
</html>
