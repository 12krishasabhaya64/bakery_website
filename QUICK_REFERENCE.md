# Quick Reference - Orders & Chat Features

## 🚀 Quick Start

### 1. Update Database (Required)
```bash
# Option A: Using phpMyAdmin
1. Open http://localhost/phpmyadmin
2. Select bakery_db database
3. Go to SQL tab
4. Import database_update.sql

# Option B: Using Command Line
mysql -u root bakery_db < bakery/database_update.sql
```

### 2. Login Credentials
```
Admin:
- URL: http://localhost/bakery_website/bakery/admin/login.php
- Email: admin@breadbliss.in
- Password: admin123

Customer:
- URL: http://localhost/bakery_website/bakery/user/login.php
- Email: arjun@example.com
- Password: password
```

---

## 📋 Key Features

### Admin Panel Features
| Feature | Location | How to Use |
|---------|----------|------------|
| View Orders | Admin > Orders Tab | All orders displayed automatically |
| Order Details | Click "View" button | Modal shows complete order info |
| Chat with Customer | Click "💬 Chat" button | Real-time messaging interface |
| Update Status | Status dropdown | Select new status, auto-saves |

### Customer Features
| Feature | Location | How to Use |
|---------|----------|------------|
| View Orders | Dashboard > My Orders | Complete order history |
| Track Order | Dashboard > Live Tracking | Live map and status updates |
| Chat with Admin | Click "Chat" button | Message about your order |

---

## 🔧 Troubleshooting

### Orders Not Showing?
```sql
-- Check if orders exist
SELECT * FROM orders;

-- Check if linked to users
SELECT o.id, u.name FROM orders o LEFT JOIN users u ON o.user_id = u.id;
```

### Chat Not Working?
1. Verify you're logged in
2. Check browser console (F12)
3. Ensure order exists
4. Test API endpoint: `/user/chat_api.php?action=get_messages&order_id=YOUR_ORDER_ID`

### Database Errors?
```sql
-- Verify tables exist
SHOW TABLES;

-- Check messages table structure
DESCRIBE messages;

-- Rebuild indexes
ALTER TABLE messages DROP INDEX idx_order_id;
ALTER TABLE messages ADD INDEX idx_order_id (order_id);
```

---

## 💡 Pro Tips

### For Admins
1. **Quick Status Updates**: Use dropdown in orders table - no need to open details
2. **Chat Shortcuts**: Press Enter to send messages quickly
3. **Order Search**: Use browser search (Ctrl+F) to find specific order IDs
4. **Multi-tab**: Keep multiple order chats open in different tabs

### For Customers
1. **Real-time Updates**: Chat refreshes every 3 seconds automatically
2. **Order Tracking**: Active orders show live tracking map
3. **Message History**: All conversations saved for future reference
4. **Quick Reorder**: Use "Reorder" button on past orders

---

## 🎨 Customization

### Change Chat Colors
Edit `admin/panel.php` or `user/dashboard.php`:
```javascript
// Admin messages (currently dark brown)
const bgColor = isAdmin ? '#3D1C00' : 'white';

// Customer messages (currently amber)
const bgColor = isCustomer ? 'var(--amber)' : 'white';
```

### Adjust Auto-refresh Rate
Edit refresh interval (default: 3000ms = 3 seconds):
```javascript
chatRefreshInterval = setInterval(() => loadMessages(orderId), 3000);
```

---

## 📊 Database Tables Quick Reference

### Key Tables
- `users` - Admin and customer accounts
- `orders` - All order information
- `order_items` - Items in each order
- `messages` - Chat messages
- `products` - Product catalog
- `categories` - Product categories

### Important Views
- `order_summary` - Pre-joined order data for reporting

### Useful Queries
```sql
-- Get all orders with customer names
SELECT * FROM order_summary;

-- Count messages per order
SELECT order_id, COUNT(*) as msg_count 
FROM messages 
GROUP BY order_id;

-- Find orders by status
SELECT * FROM orders WHERE status = 'pending';

-- Get unread messages for admin
SELECT * FROM messages 
WHERE sender_type != 'admin' AND is_read = 0;
```

---

## 🔐 Security Checklist

- [x] Admin functions require admin role
- [x] Users can only see their own orders
- [x] SQL injection prevented (prepared statements)
- [x] XSS prevented (htmlspecialchars)
- [x] Session validation on all requests
- [x] Order ownership verification

---

## 📱 File Structure

```
bakery/
├── admin/
│   └── panel.php              ← Admin dashboard with orders & chat
├── user/
│   ├── dashboard.php          ← Customer dashboard with chat
│   └── chat_api.php           ← Chat API endpoints
├── includes/
│   └── db.php                 ← Database functions (FIXED)
├── database.sql               ← Main database schema (UPDATED)
└── database_update.sql        ← Migration script (NEW)
```

---

## 🆘 Emergency Fixes

### If Everything Breaks
```bash
# 1. Backup current database
mysqldump -u root bakery_db > backup.sql

# 2. Drop and recreate
mysql -u root -e "DROP DATABASE bakery_db;"
mysql -u root -e "CREATE DATABASE bakery_db;"

# 3. Import fresh schema
mysql -u root bakery_db < bakery/database.sql

# 4. Apply updates
mysql -u root bakery_db < bakery/database_update.sql
```

### Clear Cache
```bash
# Browser cache
Ctrl + Shift + Delete (Chrome/Firefox)

# PHP OPcache (if enabled)
Restart Apache in XAMPP
```

---

## 📞 Need Help?

1. Check full documentation: `ORDERS_AND_CHAT_SETUP.md`
2. Review implementation details: `IMPLEMENTATION_SUMMARY_ORDERS_CHAT.md`
3. Inspect browser console for errors (F12)
4. Check PHP error logs in XAMPP
5. Verify database structure matches schema

---

**Last Updated:** April 4, 2026  
**Version:** 1.0  
**Status:** Production Ready ✅
