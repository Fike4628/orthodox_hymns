<?php
// Enable comprehensive error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in API response
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/title_check_errors.log');

// Set headers
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Log incoming requests
error_log("=== Title Check Called ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "Method not allowed. Use GET."
    ]);
    exit;
}

// Get title from query parameter
if (empty($_GET['title'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "Title parameter is required"
    ]);
    exit;
}

$title = trim($_GET['title']);

if (strlen($title) < 3) {
    echo json_encode([
        "success" => true,
        "exists" => false,
        "message" => "Title too short to check"
    ]);
    exit;
}

// Include database configuration
require_once __DIR__ . '/../config/database.php';

try {
    // Get database connection
    error_log("Checking title: $title");
    $database = Database::getInstance();
    $db = $database->getConnection();
    
    // Check for duplicate title (case-insensitive)
    $checkDuplicate = $db->prepare("SELECT id, title_om FROM hymns WHERE LOWER(title_om) = LOWER(:title_om) LIMIT 1");
    $checkDuplicate->bindParam(':title_om', $title, PDO::PARAM_STR);
    $checkDuplicate->execute();
    
    $result = $checkDuplicate->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        error_log("Duplicate found: ID={$result['id']}, Title={$result['title_om']}");
        echo json_encode([
            "success" => true,
            "exists" => true,
            "message" => "A hymn with this title already exists",
            "existing_title" => $result['title_om']
        ]);
    } else {
        error_log("No duplicate found for: $title");
        echo json_encode([
            "success" => true,
            "exists" => false,
            "message" => "Title is available"
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "Database error occurred"
    ]);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "An error occurred"
    ]);
}
?>
