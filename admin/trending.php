<?php

require_once __DIR__ . '/config.php';

try {
    header('Content-Type: application/json; charset=utf-8');
    
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // Get trending blogs from database
        $stmt = $conn->prepare("SELECT * FROM blogs WHERE trending = 1 ORDER BY created_at DESC LIMIT 6");
        
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
            exit;
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $blogs = [];
        
        while ($row = $result->fetch_assoc()) {
            $blogs[] = $row;
        }
        
        http_response_code(200);
        echo json_encode(['status' => 'success', 'blogs' => $blogs]);
        $stmt->close();
    } else {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();

?>