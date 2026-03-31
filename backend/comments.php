<?php

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? null;

try {
    // ============================================
    // GET COMMENTS FOR A BLOG
    // ============================================
    if ($method == 'GET' && $action == 'get') {
        $blogId = $_GET['blog_id'] ?? null;
        
        if (!$blogId) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Blog ID required']);
            exit;
        }
        
        $stmt = $conn->prepare("SELECT id, name, email, comment_text, created_at FROM comments WHERE blog_id = ? ORDER BY created_at DESC");
        
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        
        $stmt->bind_param("i", $blogId);
        $stmt->execute();
        $result = $stmt->get_result();
        $comments = [];
        
        while ($row = $result->fetch_assoc()) {
            $comments[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'text' => $row['comment_text'],
                'date' => $row['created_at']
            ];
        }
        
        http_response_code(200);
        echo json_encode(['status' => 'success', 'comments' => $comments]);
        $stmt->close();
    }
    
    // ============================================
    // CREATE COMMENT
    // ============================================
    else if ($method == 'POST' && $action == 'create') {
        $data = json_decode(file_get_contents("php://input"), true);
        
        $blogId = $data['blog_id'] ?? null;
        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $text = $data['text'] ?? null;
        
        if (!$blogId || !$name || !$email || !$text) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid email']);
            exit;
        }
        
        $name = trim(htmlspecialchars($name, ENT_QUOTES, 'UTF-8'));
        $email = trim(htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
        $text = trim(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
        
        $stmt = $conn->prepare("INSERT INTO comments (blog_id, name, email, comment_text, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
            exit;
        }
        
        $stmt->bind_param("isss", $blogId, $name, $email, $text);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Comment posted', 'id' => $stmt->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to save']);
        }
        
        $stmt->close();
    }
    
    // ============================================
    // INCREMENT VIEWS
    // ============================================
    else if ($method == 'POST' && $action == 'increment-views') {
        $blogId = $_POST['blog_id'] ?? null;
        
        if (!$blogId) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Blog ID required']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?");
        $stmt->bind_param("i", $blogId);
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Views incremented']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update']);
        }
        
        $stmt->close();
    }
    
    else {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();

?>