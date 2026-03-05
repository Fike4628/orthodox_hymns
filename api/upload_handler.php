<?php
// Enable comprehensive error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/upload_errors.log');

// Set headers
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Log all incoming requests
error_log("=== Upload Handler Called ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("POST Data: " . print_r($_POST, true));

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed. Use POST."
    ]);
    exit;
}

// Include database configuration
require_once __DIR__ . '/../config/database.php';

try {
    // Validate required fields
    if (empty($_POST['title'])) {
        throw new Exception("Title is required");
    }
    
    if (empty($_POST['lyrics'])) {
        throw new Exception("Lyrics are required");
    }
    
    if (empty($_POST['category'])) {
        throw new Exception("At least one category is required");
    }
    
    // Get database connection
    error_log("Attempting database connection...");
    $database = Database::getInstance();
    $db = $database->getConnection();
    error_log("Database connection successful");
    
    // Check for duplicate title
    $checkDuplicate = $db->prepare("SELECT id FROM hymns WHERE title_om = :title_om");
    $checkDuplicate->bindParam(':title_om', $title, PDO::PARAM_STR);
    $checkDuplicate->execute();
    
    if ($checkDuplicate->fetch()) {
        throw new Exception("A hymn with this title already exists. Please use a different title.");
    }
    
    // Prepare data
    $title = trim($_POST['title']);
    $lyrics = trim($_POST['lyrics']);
    $category = trim($_POST['category']);
    $uploaded_by = 1; // Default admin user ID
    $status = 'approved'; // Auto-approve for now
    
    error_log("Inserting hymn: Title=$title, Category=$category");
    
    // Start transaction
    $db->beginTransaction();
    error_log("Transaction started");
    
    // Insert hymn data (NO AUDIO)
    $query = "INSERT INTO hymns (
        title_om, 
        lyrics_om, 
        uploaded_by, 
        status, 
        created_at,
        updated_at,
        published_at
    ) VALUES (
        :title_om, 
        :lyrics_om, 
        :uploaded_by, 
        :status, 
        NOW(),
        NOW(),
        NOW()
    )";
    
    $stmt = $db->prepare($query);
    
    // Bind parameters
    $stmt->bindParam(':title_om', $title, PDO::PARAM_STR);
    $stmt->bindParam(':lyrics_om', $lyrics, PDO::PARAM_STR);
    $stmt->bindParam(':uploaded_by', $uploaded_by, PDO::PARAM_INT);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    
    // Execute insert
    $stmt->execute();
    $hymnId = $db->lastInsertId();
    
    error_log("Hymn inserted successfully with ID: $hymnId");
    
    // Handle category (single category for now)
    $categoryQuery = "INSERT INTO hymn_categories (hymn_id, category_id) VALUES (:hymn_id, :category_id)";
    $categoryStmt = $db->prepare($categoryQuery);
    $categoryStmt->bindParam(':hymn_id', $hymnId, PDO::PARAM_INT);
    $categoryStmt->bindParam(':category_id', $category, PDO::PARAM_INT);
    $categoryStmt->execute();
    
    error_log("Category linked successfully");
    
    // Commit transaction
    $db->commit();
    error_log("Transaction committed successfully");
    
    // Return success response
    $response = [
        "success" => true,
        "message" => "Faarfannaa siifameera! Hymn uploaded successfully!",
        "hymn_id" => $hymnId,
        "title" => $title,
        "category" => $category
    ];
    
    error_log("Success response: " . json_encode($response));
    
    http_response_code(201);
    echo json_encode($response);
    
} catch (PDOException $e) {
    // Rollback transaction on database error
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
        error_log("Transaction rolled back");
    }
    
    $errorMsg = "Database error: " . $e->getMessage();
    error_log("PDO Error: " . $errorMsg);
    error_log("Error Code: " . $e->getCode());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => $errorMsg,
        "error_code" => $e->getCode(),
        "error_details" => $e->getMessage()
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on general error
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
        error_log("Transaction rolled back");
    }
    
    $errorMsg = "Upload failed: " . $e->getMessage();
    error_log("General Error: " . $errorMsg);
    error_log("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => $errorMsg,
        "error_details" => $e->getMessage()
    ]);
}
?>
