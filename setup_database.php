<?php
/**
 * Database Setup Script for BreadBliss Bakery
 * Run this file once to set up the database
 */

require_once 'includes/db.php';

echo "<h1>BreadBliss Bakery - Database Setup</h1>";
echo "<p>Setting up database...</p>";

// Read SQL file
$sqlFile = __DIR__ . '/database.sql';
if (!file_exists($sqlFile)) {
    die("Error: database.sql file not found!");
}

$sql = file_get_contents($sqlFile);

// Split SQL into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

$conn = getDBConnection();
$errors = [];
$success = 0;

foreach ($statements as $statement) {
    if (empty($statement)) continue;
    
    if ($conn->query($statement)) {
        $success++;
    } else {
        $errors[] = "Error: " . $conn->error . " - Statement: " . substr($statement, 0, 100);
    }
}

if (empty($errors)) {
    echo "<h2 style='color: green;'>✅ Database setup completed successfully!</h2>";
    echo "<p>Executed {$success} SQL statements.</p>";
    echo "<hr>";
    echo "<h3>Database Information:</h3>";
    echo "<ul>";
    echo "<li><strong>Database Name:</strong> bakery_db</li>";
    echo "<li><strong>Tables Created:</strong> categories, products, users, orders, order_items</li>";
    echo "</ul>";
    
    echo "<h3>Demo Login Credentials:</h3>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@breadbliss.in / admin123</li>";
    echo "<li><strong>User:</strong> arjun@example.com / password</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<p><a href='index.php' style='background: #D4850A; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; display: inline-block;'>Go to Website</a></p>";
} else {
    echo "<h2 style='color: red;'>❌ Some errors occurred:</h2>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li style='color: red;'>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";
}

?>
