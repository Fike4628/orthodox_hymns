<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/api_errors.log');

// Set headers
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database configuration
require_once __DIR__ . '/../config/database.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

try {
    // Get database connection
    $database = Database::getInstance();
    $db = $database->getConnection();
    
    switch ($method) {
        case 'GET':
            // Fetch all hymns with categories
            $query = "SELECT 
                        h.id,
                        h.title_om,
                        h.title_am,
                        h.title_en,
                        h.lyrics_om,
                        h.lyrics_am,
                        h.lyrics_en,
                        h.status,
                        h.play_count,
                        h.download_count,
                        h.created_at,
                        h.updated_at,
                        GROUP_CONCAT(c.name_am SEPARATOR ', ') as categories,
                        GROUP_CONCAT(c.id) as category_ids
                    FROM hymns h
                    LEFT JOIN hymn_categories hc ON h.id = hc.hymn_id
                    LEFT JOIN categories c ON hc.category_id = c.id
                    WHERE h.status = 'approved'
                    GROUP BY h.id
                    ORDER BY h.created_at DESC";
            
            $stmt = $db->query($query);
            $hymns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format response
            $response = [
                'success' => true,
                'count' => count($hymns),
                'data' => $hymns
            ];
            
            http_response_code(200);
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            break;
            
        case 'POST':
            // Create new hymn (handled by upload_handler.php)
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Use upload_handler.php for creating hymns'
            ]);
            break;
            
        case 'PUT':
            // Update hymn
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['id'])) {
                throw new Exception("Hymn ID is required");
            }
            
            $updateFields = [];
            $params = [':id' => $data['id']];
            
            if (isset($data['title_om'])) {
                $updateFields[] = "title_om = :title_om";
                $params[':title_om'] = $data['title_om'];
            }
            
            if (isset($data['lyrics_om'])) {
                $updateFields[] = "lyrics_om = :lyrics_om";
                $params[':lyrics_om'] = $data['lyrics_om'];
            }
            
            if (isset($data['status'])) {
                $updateFields[] = "status = :status";
                $params[':status'] = $data['status'];
            }
            
            if (empty($updateFields)) {
                throw new Exception("No fields to update");
            }
            
            $updateFields[] = "updated_at = NOW()";
            
            $query = "UPDATE hymns SET " . implode(', ', $updateFields) . " WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Hymn updated successfully'
            ]);
            break;
            
        case 'DELETE':
            // Delete hymn
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['id'])) {
                throw new Exception("Hymn ID is required");
            }
            
            $query = "DELETE FROM hymns WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Hymn deleted successfully'
            ]);
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
            break;
    }
    
} catch (PDOException $e) {
    error_log("Database error in hymns.php: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    
} catch (Exception $e) {
    error_log("Error in hymns.php: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
