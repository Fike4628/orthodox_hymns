<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #155724;
            background: #d4edda;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            color: #721c24;
            background: #f8d7da;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .info {
            color: #004085;
            background: #cce5ff;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        h1 {
            color: #2c1810;
        }
        .test-section {
            margin: 20px 0;
            padding: 15px;
            border-left: 4px solid #d4af37;
            background: #fafafa;
        }
    </style>
</head>
<body>
    <div class="test-box">
        <h1>🔍 Database Connection Test</h1>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        echo "<div class='test-section'>";
        echo "<h2>1. PHP Configuration</h2>";
        echo "<div class='info'>";
        echo "PHP Version: " . phpversion() . "<br>";
        echo "PDO Available: " . (extension_loaded('pdo') ? '✅ Yes' : '❌ No') . "<br>";
        echo "PDO MySQL Available: " . (extension_loaded('pdo_mysql') ? '✅ Yes' : '❌ No') . "<br>";
        echo "</div>";
        echo "</div>";
        
        echo "<div class='test-section'>";
        echo "<h2>2. Database Connection Test</h2>";
        
        require_once 'config/database.php';
        
        try {
            $database = Database::getInstance();
            $conn = $database->getConnection();
            
            echo "<div class='success'>";
            echo "✅ Database connection successful!<br>";
            echo "Connected to: ethiopian_orthodox_hymns";
            echo "</div>";
            
            // Test query
            echo "<h3>Testing Database Query</h3>";
            $stmt = $conn->query("SELECT COUNT(*) as count FROM hymns");
            $result = $stmt->fetch();
            
            echo "<div class='success'>";
            echo "✅ Query successful!<br>";
            echo "Total hymns in database: " . $result['count'];
            echo "</div>";
            
            // Show table structure
            echo "<h3>Hymns Table Structure</h3>";
            $stmt = $conn->query("DESCRIBE hymns");
            $columns = $stmt->fetchAll();
            
            echo "<pre>";
            foreach ($columns as $col) {
                echo sprintf("%-20s %-20s %-10s %-10s\n", 
                    $col['Field'], 
                    $col['Type'], 
                    $col['Null'], 
                    $col['Key']
                );
            }
            echo "</pre>";
            
            // Show recent hymns
            echo "<h3>Recent Hymns (Last 5)</h3>";
            $stmt = $conn->query("SELECT id, title_om, title_am, title_en, status, created_at FROM hymns ORDER BY created_at DESC LIMIT 5");
            $hymns = $stmt->fetchAll();
            
            if (count($hymns) > 0) {
                echo "<table border='1' cellpadding='10' style='width:100%; border-collapse: collapse;'>";
                echo "<tr><th>ID</th><th>Title (Oromo)</th><th>Title (Amharic)</th><th>Status</th><th>Created</th></tr>";
                foreach ($hymns as $hymn) {
                    echo "<tr>";
                    echo "<td>" . $hymn['id'] . "</td>";
                    echo "<td>" . ($hymn['title_om'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($hymn['title_am'] ?? 'N/A') . "</td>";
                    echo "<td>" . $hymn['status'] . "</td>";
                    echo "<td>" . $hymn['created_at'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='info'>No hymns found in database yet.</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>";
            echo "❌ Database connection failed!<br>";
            echo "Error: " . $e->getMessage();
            echo "</div>";
            
            echo "<div class='info'>";
            echo "<h3>Troubleshooting Steps:</h3>";
            echo "<ol>";
            echo "<li>Make sure XAMPP MySQL is running</li>";
            echo "<li>Check if database 'ethiopian_orthodox_hymns' exists in phpMyAdmin</li>";
            echo "<li>Verify database credentials in config/database.php</li>";
            echo "<li>Run the schema.sql file to create the database and tables</li>";
            echo "</ol>";
            echo "</div>";
        }
        echo "</div>";
        
        echo "<div class='test-section'>";
        echo "<h2>3. Users Table Check</h2>";
        
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE id = 1");
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                echo "<div class='success'>✅ Admin user (ID=1) exists</div>";
                
                $stmt = $conn->query("SELECT username, email, role FROM users WHERE id = 1");
                $user = $stmt->fetch();
                echo "<div class='info'>";
                echo "Username: " . $user['username'] . "<br>";
                echo "Email: " . $user['email'] . "<br>";
                echo "Role: " . $user['role'];
                echo "</div>";
            } else {
                echo "<div class='error'>";
                echo "❌ Admin user (ID=1) does NOT exist!<br>";
                echo "<strong>This will cause upload errors!</strong><br>";
                echo "Solution: Run database/fix_users_and_categories.sql in phpMyAdmin";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error checking users: " . $e->getMessage() . "</div>";
        }
        echo "</div>";
        
        echo "<div class='test-section'>";
        echo "<h2>4. Categories Check</h2>";
        
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM categories");
            $result = $stmt->fetch();
            $catCount = $result['count'];
            
            if ($catCount >= 11) {
                echo "<div class='success'>✅ All 11 categories exist ($catCount total)</div>";
            } else {
                echo "<div class='error'>";
                echo "❌ Only $catCount categories found (need 11)<br>";
                echo "<strong>Solution:</strong> Run database/fix_users_and_categories.sql in phpMyAdmin";
                echo "</div>";
            }
            
            // Show categories
            echo "<h3>Available Categories:</h3>";
            $stmt = $conn->query("SELECT id, name_om, name_am FROM categories ORDER BY sort_order");
            $categories = $stmt->fetchAll();
            
            if (count($categories) > 0) {
                echo "<table border='1' cellpadding='10' style='width:100%; border-collapse: collapse;'>";
                echo "<tr><th>ID</th><th>Oromo Name</th><th>Amharic Name</th></tr>";
                foreach ($categories as $cat) {
                    echo "<tr>";
                    echo "<td>" . $cat['id'] . "</td>";
                    echo "<td>" . ($cat['name_om'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($cat['name_am'] ?? 'N/A') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error checking categories: " . $e->getMessage() . "</div>";
        }
        echo "</div>";
        
        echo "<div class='test-section'>";
        echo "<h2>5. File Permissions</h2>";
        $logsDir = __DIR__ . '/logs';
        if (!is_dir($logsDir)) {
            mkdir($logsDir, 0755, true);
            echo "<div class='info'>✅ Created logs directory</div>";
        } else {
            echo "<div class='success'>✅ Logs directory exists</div>";
        }
        
        if (is_writable($logsDir)) {
            echo "<div class='success'>✅ Logs directory is writable</div>";
        } else {
            echo "<div class='error'>❌ Logs directory is not writable</div>";
        }
        echo "</div>";
        
        echo "<div class='test-section'>";
        echo "<h2>6. Next Steps</h2>";
        echo "<div class='info'>";
        echo "<ol>";
        echo "<li><strong>If you see errors above:</strong> Run <code>database/fix_users_and_categories.sql</code> in phpMyAdmin</li>";
        echo "<li>If all checks pass, go to <a href='upload.php'>upload.php</a> to test uploading</li>";
        echo "<li>Check <a href='admin.html'>admin.html</a> to view uploaded hymns</li>";
        echo "<li>Monitor logs/php_errors.log and logs/upload_errors.log for any errors</li>";
        echo "</ol>";
        echo "</div>";
        echo "</div>";
        ?>
    </div>
</body>
</html>
