<?php
header("Content-Type: application/json");
include 'config.php';

/* ===============================
   GET SINGLE BLOG
================================ */
if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("
        SELECT id, title, category, excerpt, content, image, read_time, views, trending, created_at
        FROM blogs
        WHERE id = ?
        LIMIT 1
    ");

    if(!$stmt){
        echo json_encode([
            "status"=>"error",
            "message"=>"Prepare failed: ".$conn->error
        ]);
        exit;
    }

    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $blog = $result->fetch_assoc();

        echo json_encode([
            "status"=>"success",
            "blog"=>$blog
        ]);

    }else{

        echo json_encode([
            "status"=>"error",
            "message"=>"Blog not found"
        ]);
    }

    $stmt->close();
    exit;
}

/* ===============================
   GET ALL BLOGS (RELATED POSTS)
================================ */

$stmt = $conn->prepare("
    SELECT id, title, category, excerpt, content, image, read_time, views, trending, created_at
    FROM blogs
    ORDER BY created_at DESC
");

$stmt->execute();
$result = $stmt->get_result();

$blogs = [];

while($row = $result->fetch_assoc()){
    $blogs[] = $row;
}

echo json_encode([
    "status"=>"success",
    "blogs"=>$blogs
]);

$stmt->close();
$conn->close();