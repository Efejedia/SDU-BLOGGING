<?php

// Must be first - no output before this
ob_start();

require_once __DIR__ . '/config.php';

// Clean output buffer
ob_end_clean();

// Set headers
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

// ============================================
// CREATE BLOG
// ============================================
if ($method == 'POST') {
    
    try {
        // Get form data
        $title = $_POST['title'] ?? null;
        $category = $_POST['category'] ?? null;
        $excerpt = $_POST['excerpt'] ?? null;
        $content = $_POST['content'] ?? null;
        $readTime = $_POST['readTime'] ?? null;
        $trending = $_POST['trending'] ?? 0;
        
        // Validate required fields
        if (!$title || !$category || !$excerpt || !$content || !$readTime) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            exit;
        }
        
        // Handle file upload
        $imagePath = null;
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            
            // Validate file type
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($fileExt, $allowedExts)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
                exit;
            }
            
            // Validate file size
            $maxSize = 5 * 1024 * 1024;
            if ($file['size'] > $maxSize) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'File too large']);
                exit;
            }
            
            // Create uploads directory
            $uploadDir = __DIR__ . '/uploaded_img/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Create unique filename
            $newFileName = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
            $uploadPath = $uploadDir . $newFileName;
            
            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
                exit;
            }
            
            $imagePath = 'uploaded_img/' . $newFileName;
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'No image uploaded']);
            exit;
        }
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO blogs (title, category, excerpt, content, image, read_time, trending, views, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())");
        
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
            exit;
        }
        
        $stmt->bind_param("sssssii", $title, $category, $excerpt, $content, $imagePath, $readTime, $trending);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'Blog created',
                'id' => $stmt->insert_id,
                'image' => $imagePath
            ]);
        } else {
            if (file_exists($uploadPath)) {
                unlink($uploadPath);
            }
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to save blog']);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ============================================
// GET BLOGS
// ============================================
else if ($method == 'GET') {
    
    try {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            // Get single blog
            $stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $blog = $result->fetch_assoc();
            
            if ($blog) {
                http_response_code(200);
                echo json_encode(['status' => 'success', 'blog' => $blog]);
            } else {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Blog not found']);
            }
            
            $stmt->close();
        } else {
            // Get all blogs
            $stmt = $conn->prepare("SELECT * FROM blogs ORDER BY created_at DESC");
            $stmt->execute();
            $result = $stmt->get_result();
            $blogs = [];
            
            while ($row = $result->fetch_assoc()) {
                $blogs[] = $row;
            }
            
            http_response_code(200);
            echo json_encode(['status' => 'success', 'blogs' => $blogs]);
            $stmt->close();
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ============================================
// UPDATE BLOG
// ============================================
else if ($method == 'PUT') {
    
    try {
        // Get PUT data
        parse_str(file_get_contents("php://input"), $putData);
        
        $id = $putData['id'] ?? null;
        $title = $putData['title'] ?? null;
        $category = $putData['category'] ?? null;
        $excerpt = $putData['excerpt'] ?? null;
        $content = $putData['content'] ?? null;
        $readTime = $putData['readTime'] ?? null;
        $trending = $putData['trending'] ?? 0;
        
        if (!$id || !$title || !$category || !$excerpt || !$content || !$readTime) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            exit;
        }
        
        // Get current blog
        $stmt = $conn->prepare("SELECT image FROM blogs WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $blog = $result->fetch_assoc();
        $stmt->close();
        
        if (!$blog) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Blog not found']);
            exit;
        }
        
        $imagePath = $blog['image'];
        
        // Handle new image if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($fileExt, $allowedExts)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
                exit;
            }
            
            $maxSize = 5 * 1024 * 1024;
            if ($file['size'] > $maxSize) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'File too large']);
                exit;
            }
            
            // Delete old image
            $oldPath = __DIR__ . '/' . $blog['image'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            
            // Upload new image
            $uploadDir = __DIR__ . '/uploaded_img/';
            $newFileName = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
            $uploadPath = $uploadDir . $newFileName;
            
            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
                exit;
            }
            
            $imagePath = 'uploaded_img/' . $newFileName;
        }
        
        // Update blog
        $stmt = $conn->prepare("UPDATE blogs SET 
                               title = ?, 
                               category = ?, 
                               excerpt = ?, 
                               content = ?, 
                               image = ?, 
                               read_time = ?, 
                               trending = ?,
                               updated_at = NOW()
                               WHERE id = ?");
        
        $stmt->bind_param("sssssi ii", $title, $category, $excerpt, $content, $imagePath, $readTime, $trending, $id);
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Blog updated']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update']);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ============================================
// DELETE BLOG
// ============================================
else if ($method == 'DELETE') {
    
    try {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? null;
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Blog ID required']);
            exit;
        }
        
        // Get blog
        $stmt = $conn->prepare("SELECT image FROM blogs WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $blog = $result->fetch_assoc();
        $stmt->close();
        
        if (!$blog) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Blog not found']);
            exit;
        }
        
        // Delete image file
        $imagePath = __DIR__ . '/' . $blog['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Blog deleted']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete']);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ============================================
// INVALID METHOD
// ============================================
else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}

$conn->close();

?>