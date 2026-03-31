<?php

/**
 * Database Class
 * Handles all database operations with prepared statements
 */

class Database {
    private $conn;
    private $host;
    private $db_user;
    private $db_pass;
    private $db_name;

    public function __construct($host, $db_user, $db_pass, $db_name) {
        $this->host = $host;
        $this->db_user = $db_user;
        $this->db_pass = $db_pass;
        $this->db_name = $db_name;
        
        $this->connect();
    }

    /**
     * Connect to database
     */
   

    /**
     * Get connection
     */
    public function getConnection() {
        return $this->conn;
    }

    /**
     * Create blog with prepared statement
     */
    public function createBlog($title, $category, $excerpt, $content, $image, $readTime, $trending = 0) {
        try {
            // SQL query with placeholders
            $sql = "INSERT INTO blogs (title, category, excerpt, content, image, read_time, trending, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

            // Prepare statement
            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            // Bind parameters
            // i = integer, s = string, d = double
            $stmt->bind_param("sssssii", $title, $category, $excerpt, $content, $image, $readTime, $trending);

            // Execute statement
            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $insertId = $stmt->insert_id;
            $stmt->close();

            return [
                'status' => 'success',
                'message' => 'Blog created successfully',
                'blog_id' => $insertId
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get all blogs with pagination
     */
    public function getBlogs($limit = 10, $offset = 0) {
        try {
            $sql = "SELECT * FROM blogs ORDER BY created_at DESC LIMIT ? OFFSET ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("ii", $limit, $offset);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $result = $stmt->get_result();
            $blogs = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            return [
                'status' => 'success',
                'blogs' => $blogs,
                'count' => count($blogs)
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get blog by ID
     */
    public function getBlogById($id) {
        try {
            $sql = "SELECT * FROM blogs WHERE id = ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $result = $stmt->get_result();
            $blog = $result->fetch_assoc();
            $stmt->close();

            if (!$blog) {
                throw new Exception("Blog not found");
            }

            return [
                'status' => 'success',
                'blog' => $blog
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get blogs by category
     */
    public function getBlogsByCategory($category, $limit = 10, $offset = 0) {
        try {
            $sql = "SELECT * FROM blogs WHERE category = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("sii", $category, $limit, $offset);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $result = $stmt->get_result();
            $blogs = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            return [
                'status' => 'success',
                'blogs' => $blogs,
                'count' => count($blogs)
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get trending blogs
     */
    public function getTrendingBlogs($limit = 6) {
        try {
            $sql = "SELECT * FROM blogs WHERE trending = 1 ORDER BY created_at DESC LIMIT ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("i", $limit);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $result = $stmt->get_result();
            $blogs = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            return [
                'status' => 'success',
                'blogs' => $blogs,
                'count' => count($blogs)
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update blog with prepared statement
     */
    public function updateBlog($id, $title, $category, $excerpt, $content, $image, $readTime, $trending = 0) {
        try {
            $sql = "UPDATE blogs SET 
                    title = ?, 
                    category = ?, 
                    excerpt = ?, 
                    content = ?, 
                    image = ?, 
                    read_time = ?, 
                    trending = ?,
                    updated_at = NOW()
                    WHERE id = ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("sssssiiii", $title, $category, $excerpt, $content, $image, $readTime, $trending, $id);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $stmt->close();

            return [
                'status' => 'success',
                'message' => 'Blog updated successfully'
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete blog with prepared statement
     */
    public function deleteBlog($id) {
        try {
            $sql = "DELETE FROM blogs WHERE id = ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $stmt->close();

            return [
                'status' => 'success',
                'message' => 'Blog deleted successfully'
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Search blogs
     */
    public function searchBlogs($search, $limit = 10, $offset = 0) {
        try {
            $searchTerm = "%$search%";
            $sql = "SELECT * FROM blogs WHERE title LIKE ? OR excerpt LIKE ? OR content LIKE ? 
                    ORDER BY created_at DESC LIMIT ? OFFSET ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $result = $stmt->get_result();
            $blogs = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            return [
                'status' => 'success',
                'blogs' => $blogs,
                'count' => count($blogs)
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Increment views
     */
    public function incrementViews($id) {
        try {
            $sql = "UPDATE blogs SET views = views + 1 WHERE id = ?";

            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }

            $stmt->close();

            return [
                'status' => 'success',
                'message' => 'Views incremented'
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Close database connection
     */
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

?>