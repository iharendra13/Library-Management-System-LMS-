<?php
/**
 * Quick Table Creation Script
 * Creates all required tables if they don't exist
 */

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'library_managment';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Create Tables - Library Management System</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 900px; margin: 0 auto; }
        .success { color: #10b981; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .info { color: #3b82f6; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb; }
    </style>
</head>
<body>
    <h1>🔧 Create Database Tables</h1>";

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host={$dbHost}", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='section'><p class='success'>✓ Database '{$dbName}' ready</p></div>";
    
    // Connect to the database
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Disable foreign key checks temporarily
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    echo "<div class='section'><h2>Creating Tables...</h2>";
    
    // 1. Create admin table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `email` varchar(191) NOT NULL,
        `pass` varchar(255) NOT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_admin_email` (`email`),
        KEY `idx_admin_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<p class='success'>✓ Table 'admin' created</p>";
    
    // 2. Create userdata table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `userdata` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `email` varchar(191) NOT NULL,
        `pass` varchar(255) NOT NULL,
        `type` varchar(50) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_user_email` (`email`),
        KEY `idx_email` (`email`),
        KEY `idx_type` (`type`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<p class='success'>✓ Table 'userdata' created</p>";
    
    // 3. Create book table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `book` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `bookpic` varchar(255) NOT NULL,
        `bookname` varchar(255) NOT NULL,
        `bookdetail` text NOT NULL,
        `bookaudor` varchar(255) NOT NULL,
        `bookpub` varchar(255) NOT NULL,
        `branch` varchar(255) NOT NULL,
        `bookprice` decimal(10,2) NOT NULL,
        `bookquantity` int(11) NOT NULL,
        `bookava` int(11) NOT NULL DEFAULT 0,
        `bookrent` int(11) NOT NULL DEFAULT 0,
        PRIMARY KEY (`id`),
        KEY `idx_bookname` (`bookname`),
        KEY `idx_branch` (`branch`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<p class='success'>✓ Table 'book' created</p>";
    
    // 4. Create issuebook table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `issuebook` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `userid` int(11) NOT NULL,
        `issuename` varchar(255) NOT NULL,
        `issuebook` varchar(255) NOT NULL,
        `issuetype` varchar(50) NOT NULL,
        `issuedays` int(11) NOT NULL,
        `issuedate` varchar(25) NOT NULL,
        `issuereturn` varchar(25) NOT NULL,
        `fine` decimal(10,2) NOT NULL DEFAULT 0.00,
        PRIMARY KEY (`id`),
        KEY `pk_fk` (`userid`),
        KEY `idx_userid` (`userid`),
        KEY `idx_issuereturn` (`issuereturn`),
        CONSTRAINT `fk_issuebook_user` FOREIGN KEY (`userid`) REFERENCES `userdata` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<p class='success'>✓ Table 'issuebook' created</p>";
    
    // 5. Create requestbook table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `requestbook` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `userid` int(11) NOT NULL,
        `bookid` int(11) NOT NULL,
        `username` varchar(255) NOT NULL,
        `usertype` varchar(50) NOT NULL,
        `bookname` varchar(255) NOT NULL,
        `issuedays` varchar(25) NOT NULL,
        `requestdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `pk_fk_book` (`bookid`),
        KEY `pk_fk_users` (`userid`),
        KEY `idx_userid` (`userid`),
        KEY `idx_bookid` (`bookid`),
        CONSTRAINT `fk_requestbook_user` FOREIGN KEY (`userid`) REFERENCES `userdata` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_requestbook_book` FOREIGN KEY (`bookid`) REFERENCES `book` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<p class='success'>✓ Table 'requestbook' created</p>";
    
    // Re-enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "</div>";
    
    // Insert default admin if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO `admin` (`email`, `pass`) VALUES ('idno22381@gmail.com', '123')");
        echo "<div class='section'><p class='success'>✓ Default admin account created</p></div>";
    }
    
    // Insert default user if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM userdata");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO `userdata` (`name`, `email`, `pass`, `type`) VALUES 
            ('salman', 'idno22382@gmail.com', '123', 'student')");
        echo "<div class='section'><p class='success'>✓ Default student account created</p></div>";
    }
    
    // Verify all tables
    echo "<div class='section'><h2>Verification</h2>";
    $requiredTables = ['admin', 'userdata', 'book', 'issuebook', 'requestbook'];
    $stmt = $pdo->query("SHOW TABLES");
    $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $allExist = true;
    foreach ($requiredTables as $table) {
        if (in_array($table, $existingTables)) {
            echo "<p class='success'>✓ Table '{$table}' exists</p>";
        } else {
            echo "<p class='error'>✗ Table '{$table}' missing</p>";
            $allExist = false;
        }
    }
    
    if ($allExist) {
        echo "<div class='section' style='background: #d1fae5; border-color: #10b981;'>";
        echo "<h2 class='success'>✅ All Tables Created Successfully!</h2>";
        echo "<p><a href='test_connection.php'>Run Connection Test</a> | <a href='index.php'>Go to Login Page</a></p>";
        echo "</div>";
    }
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='section' style='background: #fee2e2; border-color: #ef4444;'>";
    echo "<h2 class='error'>✗ Error</h2>";
    echo "<p class='error'>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p class='info'>Make sure MySQL is running in XAMPP Control Panel</p>";
    echo "</div>";
}

echo "</body></html>";
?>

