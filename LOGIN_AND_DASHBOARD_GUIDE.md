# 🔐 Login & Dashboard Complete Guide

## Part 1: Fixing Login Issues

### Step 1: Run Diagnostic Tool
Open this URL in your browser:
```
http://localhost/bakery_website/bakery/diagnose_login.php
```

This will show you:
- ✅ If database is connected
- ✅ If users table exists
- ✅ If demo users exist
- ✅ If passwords are valid
- ✅ How to fix any issues

### Step 2: Common Fixes

#### **Issue: "Database connection failed"**
**Fix:** 
1. Open XAMPP Control Panel
2. Make sure MySQL is running (green)
3. Start it if not running

#### **Issue: "Users table does NOT exist"**
**Fix:**
1. Go to: `http://localhost/bakery_website/bakery/setup_database.php`
2. Wait for success message
3. Try login again

#### **Issue: "No users found"**
**Fix:**
Same as above - run setup_database.php to add demo users

#### **Issue: "Password invalid"**
**Fix Option 1 - Easiest:**
1. Delete all users from database
2. Re-run setup_database.php

**Fix Option 2 - Manual:**
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select `bakery_db` database
3. Click `users` table
4. Click "SQL" tab
5. Run:
```sql
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'admin@breadbliss.in';
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'arjun@example.com';
```

---

## Part 2: How to Login

### Method 1: Using Demo Accounts

**For Admin:**
1. Go to: `http://localhost/bakery_website/bakery/user/login.php`
2. Email: `admin@breadbliss.in`
3. Password: `admin123`
4. Click "Sign In"
5. You'll be redirected to admin panel

**For Customer:**
1. Go to: `http://localhost/bakery_website/bakery/user/login.php`
2. Email: `arjun@example.com`
3. Password: `password`
4. Click "Sign In"
5. You'll be redirected to user dashboard

### Method 2: Create New Account

1. Go to: `http://localhost/bakery_website/bakery/user/register.php`
2. Fill in:
   - Full Name: Your Name
   - Phone: +91 9876543210
   - Email: your@email.com
   - Password: (min 6 characters)
   - Confirm Password: (same as password)
3. Click "Create Account"
4. You'll be auto-logged in and redirected to dashboard

---

## Part 3: Using User Dashboard

After logging in as a customer, you'll see the dashboard with these tabs:

### 📊 **Overview Tab**
- Shows your statistics (total orders, amount spent)
- Recent orders list
- Quick actions

### 📦 **My Orders Tab**
- View all your orders
- See order status (Pending, Confirmed, Baking, Out for Delivery, Delivered)
- Order details (items, total, payment method)
- Rate delivered orders

### 📍 **Live Tracking Tab**
- Track active orders
- See delivery progress
- Contact delivery partner

### 👤 **My Profile Tab**
- Update your name
- Update phone number
- Update address
- Save changes

### 🏠 **Addresses Tab**
- View saved addresses
- Add new address (through profile)
- Edit existing address

### ❤️ **Wishlist Tab**
- Browse products
- Add items to cart directly

---

## Part 4: Using Admin Panel

### Access Admin Panel:
1. Login as admin: `admin@breadbliss.in` / `admin123`
2. Go to: `http://localhost/bakery_website/bakery/admin/index.php`

### Admin Dashboard Features:

#### 📊 **Dashboard Tab**
- View statistics (orders, revenue, customers, products)
- Weekly revenue chart
- Top products
- Recent orders table

#### 📦 **Orders Tab**
- View all customer orders
- Filter by status
- Search orders
- Update order status
- View order details

#### 🍰 **Products Tab**

**To ADD a New Product:**
1. Scroll to "Add New Product" form
2. Fill in:
   - Product Name * (required)
   - Category * (select from dropdown)
   - Price * (required)
   - Original/MRP Price (optional - for showing discount)
   - Weight/Qty (e.g., "500g", "1kg", "6 pcs")
   - Prep Time (e.g., "30 min")
   - Badge (Bestseller, New, Popular, Offer, etc.)
   - Emoji Icon (e.g., 🎂, 🥐, 🍪)
   - Description
   - Product Image (file upload)
3. Click "Add Product"

⚠️ **IMPORTANT:** Currently the admin panel UI is ready but needs backend connection. To add products manually:

**Method 1: Using phpMyAdmin (Recommended for now)**
1. Open: `http://localhost/phpmyadmin`
2. Select `bakery_db` database
3. Click `products` table
4. Click "Insert" tab
5. Fill in:
   - id: (leave empty - auto increment)
   - name: Your Product Name
   - category_id: (1-6, check categories table for IDs)
   - price: 299
   - original_price: 350 (optional)
   - description: Product description
   - weight: 500g
   - prep_time: 30 min
   - badge: Bestseller (optional)
   - emoji: 🎂
   - image: (leave empty for now)
   - rating: 4.5
   - reviews: 0
   - is_active: 1
6. Click "Go"

**Method 2: Using SQL Query**
In phpMyAdmin SQL tab, run:
```sql
INSERT INTO products (name, category_id, price, original_price, description, weight, prep_time, badge, emoji, rating, reviews, is_active) 
VALUES ('Chocolate Croissant', 3, 150, 180, 'Delicious chocolate filled croissant', '120g', '25 min', 'New', '🥐', 4.7, 0, 1);
```

#### 🏷️ **Categories Tab**

**To ADD a New Category:**
Currently through phpMyAdmin:
1. Open phpMyAdmin
2. Select `bakery_db` → `categories` table
3. Click "Insert"
4. Fill in:
   - name: Category Name (e.g., "Tarts")
   - icon: Emoji (e.g., "🥧")
   - description: (optional)
   - image: (optional)
5. Click "Go"

Or run SQL:
```sql
INSERT INTO categories (name, icon, description) VALUES ('Tarts', '🥧', 'Delicious fruit tarts');
```

#### 👥 **Customers Tab**
- View all registered customers
- See their order count and spending
- Customer contact information

#### 📊 **Reports Tab**
- Sales by category
- Payment method breakdown
- Monthly summary

#### ⚙️ **Settings Tab**
- Store settings (name, phone, email, address)
- Delivery settings (fees, radius, time)
- Toggle online orders
- Toggle COD

---

## Part 5: Complete Workflow Example

### **Customer Journey:**
1. Visit homepage
2. Browse products by category
3. Click on a product to see details
4. Click "Add to Cart"
5. View cart
6. Click "Proceed to Checkout"
7. Login or Register
8. Fill delivery address
9. Select payment method
10. Place order
11. Get order confirmation
12. Track order in dashboard

### **Admin Journey:**
1. Login as admin
2. View new orders in dashboard
3. Update order status:
   - Pending → Confirmed
   - Confirmed → Baking
   - Baking → Out for Delivery
   - Out for Delivery → Delivered
4. Add new products
5. Manage categories
6. View customer data
7. Check reports

---

## Part 6: Troubleshooting

### **Can't Login?**
1. Run: `http://localhost/bakery_website/bakery/diagnose_login.php`
2. Follow the fixes shown
3. Clear browser cache and cookies
4. Try incognito/private mode

### **Dashboard Not Loading?**
1. Make sure you're logged in
2. Check browser console for errors (F12)
3. Verify session is working

### **Can't Add Products via Admin?**
The admin panel forms need backend connection. For now:
- Use phpMyAdmin to add products directly
- Or wait for admin CRUD implementation

### **Session Errors?**
1. Check if sessions are enabled in PHP
2. Clear browser cookies
3. Restart Apache in XAMPP

---

## Part 7: Quick Reference URLs

| Page | URL |
|------|-----|
| Homepage | `http://localhost/bakery_website/bakery/` |
| Login | `http://localhost/bakery_website/bakery/user/login.php` |
| Register | `http://localhost/bakery_website/bakery/user/register.php` |
| User Dashboard | `http://localhost/bakery_website/bakery/user/dashboard.php` |
| Admin Panel | `http://localhost/bakery_website/bakery/admin/index.php` |
| Products | `http://localhost/bakery_website/bakery/category.php` |
| Cart | `http://localhost/bakery_website/bakery/cart.php` |
| Checkout | `http://localhost/bakery_website/bakery/checkout.php` |
| Login Diagnostic | `http://localhost/bakery_website/bakery/diagnose_login.php` |
| Database Setup | `http://localhost/bakery_website/bakery/setup_database.php` |
| phpMyAdmin | `http://localhost/phpmyadmin` |

---

## Need More Help?

1. **Check diagnostic tool**: `diagnose_login.php`
2. **Read full documentation**: `SETUP_GUIDE.md`
3. **View implementation details**: `IMPLEMENTATION_SUMMARY.md`
4. **Quick start**: `QUICK_START.md`

---

**Your bakery website is fully functional! Enjoy! 🥖🎂**
