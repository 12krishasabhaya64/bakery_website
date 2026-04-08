# 🥖 BreadBliss Bakery — PHP Website

A complete, full-featured PHP bakery website with all modern features.

## 📁 File Structure
```
bakery/
├── index.php              ← Home Page
├── category.php           ← Menu / Category Page
├── product.php            ← Product Detail Page
├── cart.php               ← Cart + Payment Gateway
├── about.php              ← About Page
├── contact.php            ← Contact Page
├── database.sql           ← MySQL Database Schema
├── includes/
│   ├── db.php             ← Database Config & Mock Data
│   ├── header.php         ← Navigation Header
│   └── footer.php         ← Site Footer
├── assets/
│   ├── css/style.css      ← Main Stylesheet
│   └── js/main.js         ← JavaScript (Cart, Toast, etc.)
├── user/
│   ├── login.php          ← User Login
│   ├── register.php       ← User Registration
│   ├── dashboard.php      ← User Dashboard + Order History + Live Tracking
│   └── logout.php         ← Logout
└── admin/
    └── index.php          ← Admin Panel (Orders, Products, Categories)
```

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.4+ (PHP 8+ recommended)
- MySQL 5.7+ or MariaDB
- Apache/Nginx with mod_rewrite
- XAMPP / WAMP / LAMP

### Installation
1. Copy the `bakery/` folder to your web root (e.g. `htdocs/` in XAMPP)
2. Import `database.sql` into phpMyAdmin
3. Edit `includes/db.php` and update DB credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'bakery_db');
   ```
4. Visit: `http://localhost/bakery/`

## 🔐 Demo Login Credentials
- **User:** any email + any password → logs in as user
- **Admin Panel:** `http://localhost/bakery/admin/`

## ✨ Features
- **Home Page** — Hero, categories, featured products, testimonials, offer banner
- **Category Page** — Filter by category, sort products, responsive grid
- **Product Page** — Detail view, quantity selector, related products, add to cart
- **Cart Page** — Live cart, quantity update, coupon codes, delivery address
- **Payment Gateway** — Card, UPI (GPay/Paytm/PhonePe), Net Banking, COD
- **About Page** — Story, team, values, awards
- **Contact Page** — Form, map, FAQ
- **User Dashboard** — Overview, orders, live GPS tracking, profile, addresses, wishlist
- **Admin Panel** — Dashboard stats, orders management, add/edit products & categories, customers, reports, settings
- **Live Search** — Real-time search overlay
- **Responsive** — Works on mobile, tablet, desktop
- **Cart persists** in localStorage across pages

## 💳 Payment Gateway (Demo)
The payment modal is fully functional as a demo:
- **Card:** Fill card details → Pay Now
- **UPI:** Choose GPay/Paytm/PhonePe or enter UPI ID
- **Net Banking:** Select bank
- **COD:** Cash on delivery
On submission, shows order confirmation with order number.

## 🗺️ Live GPS Tracking
Found in User Dashboard → Live Tracking tab:
- Animated delivery bike moving on map
- Progress bar updating in real-time
- 4-step status tracker (Confirmed → Baking → On the Way → Delivered)
- ETA countdown timer
- Delivery partner info with call button

## 🎨 Design
- Color: Warm amber & dark brown theme
- Fonts: Playfair Display (headings) + DM Sans (body)
- Responsive: Mobile-first design
- Animations: Smooth transitions, floating particles, bounce effects
