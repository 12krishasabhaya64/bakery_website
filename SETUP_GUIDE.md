# BreadBliss Bakery - Complete PHP Website

A fully functional bakery e-commerce website built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

### Frontend Features
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Product catalog with categories
- ✅ Shopping cart functionality
- ✅ User registration and login
- ✅ Order placement and tracking
- ✅ User dashboard with order history
- ✅ Profile management
- ✅ Live search functionality
- ✅ Product details page
- ✅ Related products suggestions

### Backend Features
- ✅ Database integration (MySQL)
- ✅ Secure user authentication
- ✅ Password hashing (bcrypt)
- ✅ Session management
- ✅ Order processing system
- ✅ Admin panel (basic structure)
- ✅ SQL injection prevention (prepared statements)

## Tech Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache (XAMPP)
- **Icons:** Font Awesome 6.5

## Installation Instructions

### Prerequisites
- XAMPP installed (or any PHP + MySQL environment)
- Web browser

### Step-by-Step Setup

1. **Copy Files**
   - The project is already in: `d:\XAMPP\htdocs\bakery_website\bakery`

2. **Start XAMPP**
   - Start Apache server
   - Start MySQL server

3. **Setup Database**
   - Open your web browser
   - Navigate to: `http://localhost/bakery_website/bakery/setup_database.php`
   - This will automatically create the database and tables
   - You should see a success message

4. **Access the Website**
   - Homepage: `http://localhost/bakery_website/bakery/index.php`
   - Admin Panel: `http://localhost/bakery_website/bakery/admin/index.php`

### Demo Credentials

**Admin Account:**
- Email: admin@breadbliss.in
- Password: admin123

**User Account:**
- Email: arjun@example.com
- Password: password

## Project Structure

```
bakery/
├── includes/
│   ├── db.php              # Database connection & functions
│   ├── header.php          # Site header
│   ├── footer.php          # Site footer
│   └── functions.php       # Helper functions
├── user/
│   ├── login.php           # User login
│   ├── register.php        # User registration
│   ├── logout.php          # Logout handler
│   └── dashboard.php       # User dashboard
├── admin/
│   └── index.php           # Admin panel
├── assets/
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   └── js/
│       └── main.js         # JavaScript functions
├── index.php               # Homepage
├── category.php            # Product categories
├── product.php             # Product details
├── cart.php                # Shopping cart
├── cart_action.php         # Cart AJAX handler
├── checkout.php            # Checkout page
├── order_success.php       # Order confirmation
├── about.php               # About page
├── contact.php             # Contact page
├── database.sql            # Database schema
└── setup_database.php      # Database setup script
```

## Database Schema

### Tables
1. **categories** - Product categories
2. **products** - All bakery products
3. **users** - Customer accounts
4. **orders** - Customer orders
5. **order_items** - Items in each order

## Key Features Explained

### 1. User Authentication
- Secure registration with password hashing
- Login with session management
- Password verification using bcrypt
- Automatic session handling

### 2. Shopping Cart
- Session-based cart
- Add/remove/update quantities
- Real-time price calculation
- Persistent across pages

### 3. Order Processing
- Complete order workflow
- Order status tracking
- Multiple payment methods
- Order history in user dashboard

### 4. Product Management
- Categories and products from database
- Product filtering by category
- Search functionality
- Product badges (Bestseller, New, etc.)

### 5. Security Features
- SQL injection prevention (prepared statements)
- XSS protection (htmlspecialchars)
- Password hashing (bcrypt)
- Session security

## Usage Guide

### For Customers
1. Browse products by category
2. Add items to cart
3. Register/Login
4. Proceed to checkout
5. Fill delivery details
6. Place order
7. Track order in dashboard

### For Admins
1. Login with admin credentials
2. Access admin panel
3. Manage products (add/edit/delete)
4. Manage categories
5. View orders
6. Update order status
7. View customer data

## Customization

### Change Site Settings
Edit `includes/db.php`:
- Database credentials
- Site name
- Currency symbol

### Modify Styles
Edit `assets/css/style.css` for:
- Colors
- Layout
- Typography
- Responsive breakpoints

### Add New Products
Through admin panel or directly in database:
```sql
INSERT INTO products (name, category_id, price, description, emoji) 
VALUES ('New Product', 1, 299, 'Description', '🍰');
```

## Troubleshooting

### Database Connection Error
- Check if MySQL is running in XAMPP
- Verify database credentials in `includes/db.php`
- Ensure database exists

### Page Not Loading
- Check if Apache is running
- Verify file paths
- Check PHP error logs

### Cart Not Working
- Ensure sessions are enabled
- Check browser cookies are enabled
- Clear browser cache

## Future Enhancements

Potential features to add:
- [ ] Payment gateway integration (Razorpay, Stripe)
- [ ] Email notifications
- [ ] SMS alerts
- [ ] Advanced analytics
- [ ] Product reviews and ratings
- [ ] Wishlist functionality
- [ ] Coupon/discount system
- [ ] Inventory management
- [ ] Multi-language support

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review PHP error logs in XAMPP
3. Verify database connection

## License

This project is created for educational/demonstration purposes.

---

**Enjoy your BreadBliss Bakery website! 🥖🎂**
