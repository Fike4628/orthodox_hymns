<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Verification</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .test-item {
            background: #f8f9fa;
            border-left: 4px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .test-item.success {
            border-left-color: #28a745;
            background: #d4edda;
        }
        .test-item.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        .test-item.warning {
            border-left-color: #ffc107;
            background: #fff3cd;
        }
        .test-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .test-details {
            color: #666;
            line-height: 1.6;
        }
        .icon {
            font-size: 1.5rem;
        }
        .icon.success { color: #28a745; }
        .icon.error { color: #dc3545; }
        .icon.warning { color: #ffc107; }
        .summary {
            background: #2c1810;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.2rem;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #d4af37;
            color: #2c1810;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin: 10px 5px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #c19b2a;
            transform: translateY(-2px);
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 0.9rem;
        }
        .progress-bar {
            height: 30px;
            background: #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            transition: width 0.5s;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Setup Verification</h1>
            <p>Ethiopian Orthodox Hymns Database System</p>
        </div>
        
        <div class="content">
            <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            
            $tests = [];
            $passed = 0;
            $total = 0;
            
            // Test 1: PHP Version
            $total++;
            $phpVersion = phpversion();
            if (version_compare($phpVersion, '7.4.0', '>=')) {
                $tests[] = [
                    'status' => 'success',
                    'title' => 'PHP Version',
                    'details' => "✅ PHP $phpVersion (Required: 7.4+)"
                ];
                $passed++;
            } else {
                $tests[] = [
                    'status' => 'error',
                    'title' => 'PHP Version',
                    'details' => "❌ PHP $phpVersion (Required: 7.4+)"
                ];
            }
            
            // Test 2: PDO Extension
            $total++;
            if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
                $tests[] = [
                    'status' => 'success',
                    'title' => 'PDO MySQL Extension',
                    'details' => '✅ PDO and PDO_MySQL extensions are loaded'
                ];
                $passed++;
            } else {
                $tests[] = [
                    'status' => 'error',
                    'title' => 'PDO MySQL Extension',
                    'details' => '❌ PDO or PDO_MySQL extension is missing'
                ];
            }
            
            // Test 3: Database Connection
            $total++;
            try {
                require_once 'config/database.php';
                $database = Database::getInstance();
                $conn = $database->getConnection();
                
                $tests[] = [
                    'status' => 'success',
                    'title' => 'Database Connection',
                    'details' => '✅ Successfully connected to ethiopian_orthodox_hymns database'
                ];
                $passed++;
                
                // Test 4: Hymns Table
                $total++;
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as count FROM hymns");
                    $result = $stmt->fetch();
                    $hymnCount = $result['count'];
                    
                    $tests[] = [
                        'status' => 'success',
                        'title' => 'Hymns Table',
                        'details' => "✅ Hymns table exists with $hymnCount records"
                    ];
                    $passed++;
                } catch (Exception $e) {
                    $tests[] = [
                        'status' => 'error',
                        'title' => 'Hymns Table',
                        'details' => '❌ Hymns table not found. Run database/schema.sql'
                    ];
                }
                
                // Test 5: Categories Table
                $total++;
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as count FROM categories");
                    $result = $stmt->fetch();
                    $catCount = $result['count'];
                    
                    $tests[] = [
                        'status' => 'success',
                        'title' => 'Categories Table',
                        'details' => "✅ Categories table exists with $catCount categories"
                    ];
                    $passed++;
                } catch (Exception $e) {
                    $tests[] = [
                        'status' => 'error',
                        'title' => 'Categories Table',
                        'details' => '❌ Categories table not found. Run database/schema.sql'
                    ];
                }
                
                // Test 6: Audio Path Column
                $total++;
                try {
                    $stmt = $conn->query("SHOW COLUMNS FROM hymns LIKE 'audio_path'");
                    $column = $stmt->fetch();
                    
                    if ($column && $column['Null'] === 'YES') {
                        $tests[] = [
                            'status' => 'success',
                            'title' => 'Audio Path Column',
                            'details' => '✅ audio_path column is optional (NULL allowed)'
                        ];
                        $passed++;
                    } else {
                        $tests[] = [
                            'status' => 'warning',
                            'title' => 'Audio Path Column',
                            'details' => '⚠️ audio_path is NOT NULL. Run database/schema_updated.sql'
                        ];
                    }
                } catch (Exception $e) {
                    $tests[] = [
                        'status' => 'error',
                        'title' => 'Audio Path Column',
                        'details' => '❌ Could not check audio_path column'
                    ];
                }
                
            } catch (Exception $e) {
                $tests[] = [
                    'status' => 'error',
                    'title' => 'Database Connection',
                    'details' => '❌ ' . $e->getMessage()
                ];
            }
            
            // Test 7: Logs Directory
            $total++;
            $logsDir = __DIR__ . '/logs';
            if (!is_dir($logsDir)) {
                mkdir($logsDir, 0755, true);
            }
            
            if (is_dir($logsDir) && is_writable($logsDir)) {
                $tests[] = [
                    'status' => 'success',
                    'title' => 'Logs Directory',
                    'details' => '✅ Logs directory exists and is writable'
                ];
                $passed++;
            } else {
                $tests[] = [
                    'status' => 'warning',
                    'title' => 'Logs Directory',
                    'details' => '⚠️ Logs directory is not writable'
                ];
            }
            
            // Test 8: Upload Handler
            $total++;
            if (file_exists('api/upload_handler.php')) {
                $tests[] = [
                    'status' => 'success',
                    'title' => 'Upload Handler',
                    'details' => '✅ api/upload_handler.php exists'
                ];
                $passed++;
            } else {
                $tests[] = [
                    'status' => 'error',
                    'title' => 'Upload Handler',
                    'details' => '❌ api/upload_handler.php not found'
                ];
            }
            
            // Test 9: Upload Form
            $total++;
            if (file_exists('upload.php')) {
                $tests[] = [
                    'status' => 'success',
                    'title' => 'Upload Form',
                    'details' => '✅ upload.php exists'
                ];
                $passed++;
            } else {
                $tests[] = [
                    'status' => 'error',
                    'title' => 'Upload Form',
                    'details' => '❌ upload.php not found'
                ];
            }
            
            // Calculate percentage
            $percentage = ($passed / $total) * 100;
            
            // Display progress bar
            echo '<div class="progress-bar">';
            echo '<div class="progress-fill" style="width: ' . $percentage . '%">';
            echo round($percentage) . '% Complete';
            echo '</div>';
            echo '</div>';
            
            // Display tests
            foreach ($tests as $test) {
                echo '<div class="test-item ' . $test['status'] . '">';
                echo '<div class="test-title">';
                echo '<span class="icon ' . $test['status'] . '">';
                if ($test['status'] === 'success') echo '✅';
                elseif ($test['status'] === 'error') echo '❌';
                else echo '⚠️';
                echo '</span>';
                echo $test['title'];
                echo '</div>';
                echo '<div class="test-details">' . $test['details'] . '</div>';
                echo '</div>';
            }
            ?>
        </div>
        
        <div class="summary">
            <?php
            echo "<p>Tests Passed: $passed / $total</p>";
            
            if ($passed === $total) {
                echo '<p style="color: #d4af37; margin-top: 10px;">🎉 All tests passed! Your system is ready to use.</p>';
                echo '<a href="upload.php" class="btn">Go to Upload Form</a>';
                echo '<a href="admin.html" class="btn">Go to Admin Dashboard</a>';
            } elseif ($passed >= $total * 0.7) {
                echo '<p style="color: #ffc107; margin-top: 10px;">⚠️ Most tests passed. Review warnings above.</p>';
                echo '<a href="test-db-connection.php" class="btn">Detailed Test</a>';
            } else {
                echo '<p style="color: #dc3545; margin-top: 10px;">❌ Setup incomplete. Please fix errors above.</p>';
                echo '<a href="SETUP_INSTRUCTIONS.md" class="btn">View Setup Guide</a>';
            }
            ?>
        </div>
    </div>
</body>
</html>
