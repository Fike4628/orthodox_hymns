<?php
// Performance monitoring script
$start_time = microtime(true);
$memory_start = memory_get_usage();

// Check system performance
function checkPerformance() {
    $metrics = [];
    
    // Memory usage
    $metrics['memory_usage'] = [
        'current' => round(memory_get_usage() / 1024 / 1024, 2) . ' MB',
        'peak' => round(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB'
    ];
    
    // Execution time
    $metrics['execution_time'] = round((microtime(true) - $GLOBALS['start_time']) * 1000, 2) . ' ms';
    
    // Database connection test
    try {
        require_once 'config/database.php';
        $db = Database::getInstance();
        $conn = $db->getConnection();
        $metrics['database'] = 'Connected';
    } catch (Exception $e) {
        $metrics['database'] = 'Error: ' . $e->getMessage();
    }
    
    // File sizes
    $files = [
        'index.html' => filesize('index.html'),
        'js/script.js' => filesize('js/script.js'),
        'css/style.css' => filesize('css/style.css'),
        'admin.html' => filesize('admin.html')
    ];
    
    $metrics['file_sizes'] = [];
    foreach ($files as $file => $size) {
        $metrics['file_sizes'][$file] = round($size / 1024, 2) . ' KB';
    }
    
    // Recommendations
    $metrics['recommendations'] = [];
    
    if ($metrics['memory_usage']['current'] > 50) {
        $metrics['recommendations'][] = "High memory usage detected";
    }
    
    if ($metrics['execution_time'] > 1000) {
        $metrics['recommendations'][] = "Slow execution time detected";
    }
    
    foreach ($metrics['file_sizes'] as $file => $size) {
        if (floatval($size) > 100) {
            $metrics['recommendations'][] = "Large file size: $file ($size)";
        }
    }
    
    return $metrics;
}

// Output results
header('Content-Type: application/json');
echo json_encode(checkPerformance(), JSON_PRETTY_PRINT);
?>
