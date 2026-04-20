<?php
// admin/includes/header.php
ob_start();
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
checkAdminAuth();

$active_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Luxury Jewels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link.active { background-color: #D4AF37; color: black; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-black text-white flex-shrink-0 flex flex-col">
            <div class="p-6 text-center border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-widest text-yellow-500 uppercase">Jewels Admin</h2>
            </div>
            <nav class="flex-1 overflow-y-auto py-6">
                <ul class="space-y-2 px-4">
                    <li><a href="index.php" class="sidebar-link <?php echo $active_page == 'index' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li><a href="hero-slides.php" class="sidebar-link <?php echo $active_page == 'hero-slides' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-images"></i><span>Hero Slider</span></a></li>
                    <li><a href="categories.php" class="sidebar-link <?php echo $active_page == 'categories' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-th-list"></i><span>Categories</span></a></li>
                    <li><a href="products.php" class="sidebar-link <?php echo in_array($active_page, ['products', 'product-add', 'product-edit']) ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-gem"></i><span>Products</span></a></li>
                    <li><a href="import-csv.php" class="sidebar-link <?php echo $active_page == 'import-csv' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-upload"></i><span>Bulk Import</span></a></li>
                    <li><a href="orders.php" class="sidebar-link <?php echo $active_page == 'orders' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-whatsapp"></i><span>WA Orders</span></a></li>
                    <li><a href="coupons.php" class="sidebar-link <?php echo $active_page == 'coupons' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-ticket-alt"></i><span>Coupons</span></a></li>
                    <li><a href="offers.php" class="sidebar-link <?php echo $active_page == 'offers' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-gift"></i><span>Offers</span></a></li>
                    <li><a href="inquiries.php" class="sidebar-link <?php echo $active_page == 'inquiries' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-envelope"></i><span>Inquiries</span></a></li>
                    <li><a href="policies.php" class="sidebar-link <?php echo $active_page == 'policies' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-file-contract"></i><span>Policies</span></a></li>
                    <li class="pt-6 pb-2 text-xs uppercase tracking-widest text-gray-500 font-bold px-3">Settings</li>
                    <li><a href="settings.php" class="sidebar-link <?php echo $active_page == 'settings' ? 'active' : ''; ?> flex items-center space-x-3 p-3 rounded hover:bg-gray-800 transition">
                        <i class="fa fa-cog"></i><span>Site Settings</span></a></li>
                    <li><a href="logout.php" class="flex items-center space-x-3 p-3 rounded hover:bg-red-600 transition text-red-400 hover:text-white">
                        <i class="fa fa-sign-out-alt"></i><span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Nav -->
            <header class="bg-white border-b h-16 flex items-center justify-between px-8">
                <h1 class="font-semibold text-lg"><?php echo ucfirst($active_page); ?></h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500">Welcome, <b><?php echo $_SESSION['admin_name']; ?></b></span>
                    <a href="../index.php" target="_blank" class="bg-gray-100 p-2 rounded hover:bg-gray-200"><i class="fa fa-external-link-alt"></i></a>
                </div>
            </header>
            
            <main class="flex-1 overflow-y-auto p-8">
