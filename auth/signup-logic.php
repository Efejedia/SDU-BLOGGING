<?php
include '../backend/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username  = $_POST['username'];
    $matNumber = $_POST['matNumber'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];

    // 1. Check if email already exists
    $select = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $select->bind_param('s', $email);
    $select->execute();
    $select->store_result(); // Needed for num_rows with prepared statements

    if ($select->num_rows > 0) {
       // Email taken, redirect back
       $_SESSION['msg'] = 'Email already exists!';
       $_SESSION['status'] = 'error';
       header('Location: ../signup.php');
       exit();
    }
    $select->close();

    // 2. Generate Unique ID and Hash Password
    $unique_id = 'UID_' . rand(1000000, 9999999);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 3. Complete the INSERT statement
    $stmt = $conn->prepare("INSERT INTO users (names, matNumber, email, password, unique_id) VALUES (?, ?, ?, ?, ?)");
    
    // 'sssss' means 5 strings
    $stmt->bind_param("sssss", $username, $matNumber, $email, $hashedPassword, $unique_id);

    if ($stmt->execute()) {
        // Success! Redirect to login or dashboard
        $_SESSION['msg'] = 'Registration successful!';
       $_SESSION['status'] = 'success';
        header('Location: ../signup.php');
    } else {
        // Database error
        $_SESSION['msg'] = 'An error occurred during registration!';
       $_SESSION['status'] = 'error';
        header('Location: ../signup.php');
    }

    $stmt->close();
    $conn->close();
}
?>
