# 🚀 Quick Start Guide - BreadBliss Bakery

## Get Started in 3 Steps!

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Click "Start" for **Apache**
3. Click "Start" for **MySQL**
4. Wait for both to turn green

### Step 2: Setup Database
1. Open your web browser
2. Go to: `http://localhost/bakery_website/bakery/setup_database.php`
3. You should see: "✅ Database setup completed successfully!"
4. That's it! Database is ready.

### Step 3: Visit Website
1. Go to: `http://localhost/bakery_website/bakery/index.php`
2. Browse products, add to cart, and place orders!

---

## 🎮 Test the Website

### As a Customer:
1. **Browse Products**: Click on categories or view all products
2. **Add to Cart**: Click "Add" button on any product
3. **Register**: Click "Sign In" → "Register free"
   - Name: Your Name
   - Email: test@example.com
   - Phone: +91 9876543210
   - Password: test123
4. **Checkout**: Go to cart → Proceed to checkout
5. **Place Order**: Fill details and click "Place Order"
6. **View Orders**: Go to Dashboard → My Orders

### Using Demo Accounts:

**Admin Login:**
- URL: `http://localhost/bakery_website/bakery/user/login.php`
- Email: `admin@breadbliss.in`
- Password: `admin123`

**Customer Login:**
- URL: `http://localhost/bakery_website/bakery/user/login.php`
- Email: `arjun@example.com`
- Password: `password`

---

## 🔍 Verify Everything Works

Run the test page:
`http://localhost/bakery_website/bakery/test_connection.php`

You should see all green checkmarks ✅

---

## 📱 Pages Available

- **Homepage**: `/index.php`
- **Products**: `/category.php`
- **Product Details**: `/product.php?id=1`
- **Cart**: `/cart.php`
- **Checkout**: `/checkout.php` (requires login)
- **Login**: `/user/login.php`
- **Register**: `/user/register.php`
- **Dashboard**: `/user/dashboard.php` (requires login)
- **Admin**: `/admin/index.php`

---

## ⚡ Quick Tips

### If Database Setup Fails:
1. Make sure MySQL is running in XAMPP
2. Check if port 3306 is available
3. Try accessing phpMyAdmin: `http://localhost/phpmyadmin`
4. Manually import `database.sql` file

### If Page Doesn't Load:
1. Check if Apache is running
2. Clear browser cache
3. Check file path is correct
4. Look for errors in XAMPP logs

### If Cart Not Working:
1. Enable cookies in browser
2. Clear browser cache
3. Try incognito/private mode

---

## 🎯 What You Can Do Now

✅ Browse products by category
✅ View product details
✅ Add items to cart
✅ Create user account
✅ Place orders
✅ Track order status
✅ View order history
✅ Update profile
✅ Access admin panel

---

## 🛠️ Need Help?

1. **Check Documentation**: Read `SETUP_GUIDE.md`
2. **Run Tests**: Use `test_connection.php`
3. **Review Summary**: See `IMPLEMENTATION_SUMMARY.md`

---

## 🎉 You're All Set!

Your fully functional bakery website is ready. Enjoy! 🥖🎂

**Website URL**: `http://localhost/bakery_website/bakery/`
