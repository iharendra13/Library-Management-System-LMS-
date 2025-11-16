<?php
require_once __DIR__ . '/config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .test-item { margin: 10px 0; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Library Management System - Connection Test</h1>";

$tests = [];
$allPassed = true;

// Test 1: Database Connection
echo "<div class='test-item'>";
echo "<h3>Test 1: Database Connection</h3>";
try {
    $db = new Database();
    $conn = $db->connect();
    if ($conn) {
        echo "<p class='success'>✓ Database connection successful</p>";
        $tests[] = true;
    } else {
        echo "<p class='error'>✗ Database connection failed</p>";
        $tests[] = false;
        $allPassed = false;
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection error: " . htmlspecialchars($e->getMessage()) . "</p>";
    $tests[] = false;
    $allPassed = false;
}
echo "</div>";

// Test 2: Check Tables
if ($allPassed) {
    echo "<div class='test-item'>";
    echo "<h3>Test 2: Database Tables</h3>";
    try {
        $tables = ['admin', 'userdata', 'book', 'issuebook', 'requestbook'];
        $conn = $db->getConnection();
        $stmt = $conn->query("SHOW TABLES");
        $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($tables as $table) {
            if (in_array($table, $existingTables)) {
                echo "<p class='success'>✓ Table '{$table}' exists</p>";
            } else {
                echo "<p class='error'>✗ Table '{$table}' not found</p>";
                $allPassed = false;
            }
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error checking tables: " . htmlspecialchars($e->getMessage()) . "</p>";
        $allPassed = false;
    }
    echo "</div>";
}

// Test 3: Check Admin Account
if ($allPassed) {
    echo "<div class='test-item'>";
    echo "<h3>Test 3: Admin Account</h3>";
    try {
        require_once __DIR__ . '/models/LibraryModel.php';
        $model = new LibraryModel();
        $model->connect();
        $admin = $model->getAdminByEmail('idno1@gmail.com');
        if ($admin) {
            echo "<p class='success'>✓ Admin account found</p>";
        } else {
            echo "<p class='error'>✗ Admin account not found</p>";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error checking admin: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    echo "</div>";
}

// Final Result
echo "<div class='test-item' style='background: " . ($allPassed ? "#d4edda" : "#f8d7da") . ";'>";
echo "<h2>" . ($allPassed ? "✓ All Tests Passed!" : "✗ Some Tests Failed") . "</h2>";
if ($allPassed) {
    echo "<p>Your system is ready to use. <a href='index.php'>Go to Login Page</a></p>";
} else {
    echo "<p>Please check your database configuration and ensure the database is imported correctly.</p>";
}
echo "</div>";

echo "</body></html>";
?>
