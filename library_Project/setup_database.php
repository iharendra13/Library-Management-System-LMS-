<?php
/**
 * Database Setup and Diagnostic Script
 * This script will help you set up the database and diagnose connection issues
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - Library Management System</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 900px; margin: 0 auto; }
        .success { color: #10b981; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .warning { color: #f59e0b; font-weight: bold; }
        .info { color: #3b82f6; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb; }
        .code { background: #1f2937; color: #f9fafb; padding: 10px; border-radius: 4px; font-family: monospace; }
        button { padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #1e40af; }
    </style>
</head>
<body>
    <h1>🔧 Database Setup & Diagnostic Tool</h1>";

// Configuration
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'library_managment'; // Note: This matches the SQL file

// Step 1: Test MySQL Connection
echo "<div class='section'>";
echo "<h2>Step 1: Testing MySQL Connection</h2>";

try {
    $pdo = new PDO("mysql:host={$dbHost}", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Successfully connected to MySQL server</p>";
    $mysqlConnected = true;
} catch (PDOException $e) {
    echo "<p class='error'>✗ Cannot connect to MySQL: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p class='info'>Make sure MySQL is running in XAMPP Control Panel</p>";
    $mysqlConnected = false;
}
echo "</div>";

if (!$mysqlConnected) {
    echo "<div class='section'>";
    echo "<h2>❌ Cannot proceed without MySQL connection</h2>";
    echo "<p>Please:</p><ol><li>Open XAMPP Control Panel</li><li>Start MySQL service</li><li>Refresh this page</li></ol>";
    echo "</div></body></html>";
    exit;
}

// Step 2: Check if database exists
echo "<div class='section'>";
echo "<h2>Step 2: Checking Database</h2>";

try {
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbName}'");
    $dbExists = $stmt->rowCount() > 0;
    
    if ($dbExists) {
        echo "<p class='success'>✓ Database '{$dbName}' exists</p>";
    } else {
        echo "<p class='warning'>⚠ Database '{$dbName}' does not exist</p>";
        echo "<p>Creating database...</p>";
        
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p class='success'>✓ Database '{$dbName}' created successfully</p>";
        $dbExists = true;
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    $dbExists = false;
}
echo "</div>";

if (!$dbExists) {
    echo "</body></html>";
    exit;
}

// Step 3: Connect to the specific database
echo "<div class='section'>";
echo "<h2>Step 3: Connecting to Database</h2>";

try {
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Successfully connected to database '{$dbName}'</p>";
} catch (PDOException $e) {
    echo "<p class='error'>✗ Cannot connect to database: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</body></html>";
    exit;
}
echo "</div>";

// Step 4: Check existing tables
echo "<div class='section'>";
echo "<h2>Step 4: Checking Tables</h2>";

$requiredTables = ['admin', 'userdata', 'book', 'issuebook', 'requestbook'];
$existingTables = [];

try {
    $stmt = $pdo->query("SHOW TABLES");
    $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<p>Existing tables: " . (count($existingTables) > 0 ? implode(', ', $existingTables) : 'None') . "</p>";
    
    $missingTables = array_diff($requiredTables, $existingTables);
    
    if (empty($missingTables)) {
        echo "<p class='success'>✓ All required tables exist!</p>";
    } else {
        echo "<p class='warning'>⚠ Missing tables: " . implode(', ', $missingTables) . "</p>";
        echo "<p>You need to import the SQL file. Click the button below to import it automatically.</p>";
        
        if (isset($_POST['import_sql'])) {
            echo "<h3>Importing SQL file...</h3>";
            $sqlFile = __DIR__ . '/library_managment.sql';
            
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                
                // Remove comments and split by semicolons
                $sql = preg_replace('/--.*$/m', '', $sql);
                $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
                
                // Split into individual statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                
                $imported = 0;
                $errors = 0;
                
                // Disable foreign key checks for import
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
                
                foreach ($statements as $statement) {
                    if (!empty($statement) && strlen($statement) > 10) {
                        try {
                            $pdo->exec($statement);
                            $imported++;
                        } catch (PDOException $e) {
                            // Ignore errors for existing tables/constraints
                            if (strpos($e->getMessage(), 'already exists') === false && 
                                strpos($e->getMessage(), 'Duplicate') === false &&
                                strpos($e->getMessage(), 'Unknown database') === false) {
                                $errors++;
                                if ($errors <= 5) {
                                    echo "<p class='warning'>Warning: " . htmlspecialchars(substr($e->getMessage(), 0, 150)) . "</p>";
                                }
                            }
                        }
                    }
                }
                
                // Re-enable foreign key checks
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
                
                echo "<p class='success'>✓ Import completed! Executed {$imported} statements.</p>";
                
                // Verify tables again
                $stmt = $pdo->query("SHOW TABLES");
                $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $missingTables = array_diff($requiredTables, $existingTables);
                
                if (empty($missingTables)) {
                    echo "<p class='success'>✓ All tables created successfully!</p>";
                } else {
                    echo "<p class='error'>✗ Some tables are still missing: " . implode(', ', $missingTables) . "</p>";
                    echo "<p class='info'><strong>Quick Fix:</strong> <a href='create_tables.php' style='color: #2563eb; font-weight: bold;'>Click here to create missing tables automatically</a></p>";
                    echo "<p>Or import manually: Go to phpMyAdmin → Select database '{$dbName}' → Import → Choose library_managment.sql</p>";
                }
            } else {
                echo "<p class='error'>✗ SQL file not found at: {$sqlFile}</p>";
                echo "<p class='info'><strong>Quick Fix:</strong> <a href='create_tables.php' style='color: #2563eb; font-weight: bold;'>Click here to create tables automatically</a></p>";
            }
        } else {
            echo "<form method='post' style='display: inline-block; margin-right: 10px;'>";
            echo "<button type='submit' name='import_sql'>Import SQL File Automatically</button>";
            echo "</form>";
            echo "<a href='create_tables.php'><button style='background: #10b981;'>Create Tables Directly</button></a>";
            echo "<p class='info' style='margin-top: 10px;'>Or import manually: Go to phpMyAdmin → Select database '{$dbName}' → Import → Choose library_managment.sql</p>";
        }
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Error checking tables: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// Step 5: Verify table structure
if (in_array('userdata', $existingTables)) {
    echo "<div class='section'>";
    echo "<h2>Step 5: Verifying Table Structure</h2>";
    
    try {
        $stmt = $pdo->query("DESCRIBE userdata");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<p class='success'>✓ Table 'userdata' structure:</p>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td>{$col['Field']}</td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Check row count
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM userdata");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<p>Records in userdata table: <strong>{$count}</strong></p>";
        
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    echo "</div>";
}

// Final Summary
echo "<div class='section' style='background: #d1fae5; border-color: #10b981;'>";
echo "<h2>✅ Setup Complete!</h2>";

if (count($existingTables) >= count($requiredTables)) {
    echo "<p class='success'>Your database is ready to use!</p>";
    echo "<p><a href='test_connection.php' style='color: #2563eb;'>Run Connection Test</a> | <a href='index.php' style='color: #2563eb;'>Go to Login Page</a></p>";
} else {
    echo "<p class='warning'>Please complete the SQL import to finish setup.</p>";
}
echo "</div>";

echo "</body></html>";
?>

