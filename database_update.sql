-- Database Update Script for Bakery Website
-- This script updates the database with necessary fixes and improvements
-- Run this after the initial database.sql import

USE bakery_db;

-- Ensure the messages table has proper indexes for better performance
ALTER TABLE messages ADD INDEX idx_order_id (order_id);
ALTER TABLE messages ADD INDEX idx_sender_id (sender_id);
ALTER TABLE messages ADD INDEX idx_created_at (created_at);

-- Ensure orders table has proper indexes
ALTER TABLE orders ADD INDEX idx_user_id (user_id);
ALTER TABLE orders ADD INDEX idx_status (status);
ALTER TABLE orders ADD INDEX idx_created_at (created_at);

-- Ensure order_items table has proper indexes
ALTER TABLE order_items ADD INDEX idx_order_id (order_id);
ALTER TABLE order_items ADD INDEX idx_product_id (product_id);

-- Add any missing columns if they don't exist (safe to run multiple times)
-- Check if admin-specific columns exist in users table (we're using the same table with role column)

-- Insert sample admin user if not exists (password: admin123)
INSERT INTO users (name, email, phone, password, role) 
SELECT 'Admin User', 'admin@breadbliss.in', '+919876543210', SHA2('admin123', 256), 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@breadbliss.in');

-- Insert sample customer if not exists (password: password)
INSERT INTO users (name, email, phone, password, role) 
SELECT 'Arjun Sharma', 'arjun@example.com', '+919876543211', SHA2('password', 256), 'user'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'arjun@example.com');

-- Create a view for easier order management (optional but helpful)
CREATE OR REPLACE VIEW order_summary AS
SELECT 
    o.id as order_id,
    o.user_id,
    u.name as customer_name,
    u.email as customer_email,
    u.phone as customer_phone,
    o.total,
    o.delivery_fee,
    o.status,
    o.payment_method,
    o.payment_status,
    o.address,
    o.notes,
    o.created_at,
    o.updated_at,
    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count,
    (SELECT GROUP_CONCAT(CONCAT(oi.product_name, ' x', oi.quantity) SEPARATOR ', ') 
     FROM order_items oi WHERE oi.order_id = o.id) as items_summary
FROM orders o
LEFT JOIN users u ON o.user_id = u.id;

-- Show success message
SELECT 'Database update completed successfully!' as status;
