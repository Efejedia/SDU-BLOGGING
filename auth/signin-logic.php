<?php
include '../backend/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 1. Check if user exists
    $stmt = $conn->prepare("SELECT id, names, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // 2. Verify password
        if (password_verify($password, $user['password'])) {

            // ✅ Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['names'];

            $_SESSION['msg'] = 'Login successful!';
            $_SESSION['status'] = 'success';

            header("Location: ../dashboard.php");
            exit();

        } else {
            // ❌ Wrong password
            $_SESSION['msg'] = 'Incorrect password!';
            $_SESSION['status'] = 'error';

            header("Location: ../login.php");
            exit();
        }

    } else {
        // ❌ User not found
        $_SESSION['msg'] = 'No account found with this email!';
        $_SESSION['status'] = 'error';

        header("Location: ../login.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>