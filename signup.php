<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDU - Modern Blogging Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold logo-text" href="index.php">
                <img src="./logo.png" style="width: 100%;height: 75px;" alt="">
                 
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars" style="color: rgb(0, 0, 0);"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active nav-link-animate" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="#trending">Trending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="#latest">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="form-section  d-flex justify-content-center align-items-center" style="height: 700px;">
        <div class="container py-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-lg fade-in">
                        <div class="card-body">
                            <h3 class="card-title text-center mb-4">Create Your Account</h3>
                            <form id="signup-form" action="auth/signup-logic.php" method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" placeholder="John Doe" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="matNumber" class="form-label">Mat Number</label>
                                    <input type="text" class="form-control" placeholder="foc/23/009675" id="matNumber" name="matNumber" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" placeholder="example@gmail.com" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" placeholder="******" id="password" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                            </form>
                            <p class="py-2">Already have an account? <a style="text-decoration: none;" class="ml-4" href="login.php">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Section -->
    

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <!-- <h5 class="logo-text"><img src="./logo1.jpg" style="width: 75px;height: 75px;" alt=""></h5> -->
                    <p class="text-muted">A modern platform for sharing ideas and inspiring stories.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#trending">Trending</a></li>
                        <li><a href="admin.php">Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h6>Follow Us</h6>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2026 BlogHub. Crafted with <i class="fas fa-heart text-danger"></i> by _DevLee.</p>
            </div>
        </div>
    </footer>

    <?php if (isset($_SESSION['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Use your existing showNotification function
        showNotification(
            "<?php echo $_SESSION['msg']; ?>", 
            "<?php echo ($_SESSION['status'] === 'error') ? 'danger' : 'success'; ?>"
        );
    });
</script>
<?php 
    // Clear the session so the message doesn't pop up again on refresh
    unset($_SESSION['msg']); 
    unset($_SESSION['status']); 
endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>

</body>
</html>