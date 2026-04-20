# Luxury Jewellery Ecommerce Catalog (Meesho Seller)

A premium, luxury-themed ecommerce catalog website built with PHP, MySQL, and Tailwind CSS. Designed specifically for imitation jewellery businesses to showcase products and drive sales via WhatsApp and Meesho.

## 🔥 Features
- **Luxury UI:** Black & Gold theme with elegant typography.
- **Product Catalog:** Responsive grid with filters (Category, Search, Sort).
- **WhatsApp Ordering:** Automatic pre-filled messages with product details.
- **Meesho Integration:** Direct "Buy on Meesho" button on product pages.
- **Admin Panel:** Full CRUD for Products, Categories, and Coupons.
- **Order Tracking:** Logs WhatsApp clicks for administrative tracking.
- **SEO Optimized:** Meta titles and descriptions editable from admin.

## 🛠 Tech Stack
- **Frontend:** HTML5, Tailwind CSS (CDN), Vanilla JavaScript.
- **Backend:** Core PHP (PDO for security).
- **Database:** MySQL.

## 🚀 Installation Instructions

### 1. Database Setup
1. Create a new database named `jewellery_db` in your MySQL server (e.g., via phpMyAdmin).
2. Import the `database/database.sql` file into the database.

### 2. Configuration
1. Open `config/db.php`.
2. Update the `$host`, `$db`, `$user`, and `$pass` variables to match your local environment credentials.

### 3. Folder Permissions
1. Ensure the `uploads/products/` folder has write permissions for image uploads.

### 4. Admin Access
- **Login URL:** `http://your-domain/admin/login.php`
- **Default Username:** `admin`
- **Default Password:** `admin123`
*(Change the password immediately after logging in for security).*

## 📁 Folder Structure
- `/admin` - Administrative dashboard and management files.
- `/assets` - CSS, JS, and static images.
- `/config` - Database connection settings.
- `/database` - SQL schema file.
- `/includes` - Reusable frontend components (Header, Footer, Functions).
- `/pages` - Logical views for various pages.
- `/uploads` - Dynamic storage for product images.
- `index.php` - Homepage.

## 📱 WhatsApp Configuration
Update your WhatsApp number in **Admin Panel > Site Settings**. Use the format `919876543210` (Country Code + Number, no '+').

---
*Built with ❤️ for Luxury Jewellery Businesses.*
