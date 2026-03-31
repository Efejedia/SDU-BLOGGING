<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BlogHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold logo-text" href="index.html">
                <img src="./logo.png" style="width: 100%;height: 75px;" alt="">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active nav-link-animate" href="admin.html">Admin Panel</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="container-fluid mt-5 pt-3">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="admin-sidebar">
                        <div class="sidebar-header">
                            <h5><i class="fas fa-cog"></i> Admin Panel</h5>
                        </div>
                        <nav class="sidebar-nav">
                            <a href="index" class="sidebar-nav-item active" data-tab="create-blog">
                                <i class="fas fa-plus-circle"></i> Create Blog
                            </a>
                            <a href="manage-blog" class="sidebar-nav-item" data-tab="manage-blogs">
                                <i class="fas fa-list"></i> Manage Blogs
                            </a>
                            <a class="sidebar-nav-item" data-tab="analytics">
                                <i class="fas fa-chart-bar"></i> Analytics
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <!-- Create Blog Tab -->
                    <div id="create-blog" class="tab-content fade-in">
                        <div class="admin-card">
                            <div class="admin-card-header">
                                <h3><i class="fas fa-pen-fancy"></i> Create New Blog</h3>
                                <p class="text-muted">Share your thoughts with the world</p>
                            </div>

                            
                        </div>
                    </div>

                    <!-- Manage Blogs Tab -->
                    <div id="manage-blogs" class="tab-content d-none">
                        <div class="admin-card">
                            <div class="admin-card-header">
                                <h3><i class="fas fa-layer-group"></i> Manage Your Blogs</h3>
                                <p class="text-muted">View, edit, and delete your published articles</p>
                            </div>

                            <div id="manage-blogs-list" class="blogs-list">
                                <!-- Blogs will load here -->
                            </div>
                        </div>
                    </div>

                    <!-- Analytics Tab -->
                    <div id="analytics" class="tab-content d-none">
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="analytics-card">
                                    <div class="analytics-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <h5>Total Blogs</h5>
                                    <p class="analytics-number" id="totalBlogs">0</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="analytics-card">
                                    <div class="analytics-icon" style="background: rgba(52, 211, 153, 0.1); color: #10b981;">
                                        <i class="fas fa-comments"></i>
                                    </div>
                                    <h5>Total Comments</h5>
                                    <p class="analytics-number" id="totalComments">0</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="analytics-card">
                                    <div class="analytics-icon" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e;">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <h5>Total Views</h5>
                                    <p class="analytics-number" id="totalViews">0</p>
                                </div>
                            </div>
                        </div>

                        <div class="admin-card mt-4">
                            <h5 class="mb-4">Blog Performance</h5>
                            <div id="analytics-list">
                                <!-- Analytics data will load here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-section mt-5">
        <div class="container py-4">
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2026 BlogHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>