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
                        <a class="nav-link nav-link-animate"  href="signup.php">Signup</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="gradient-orb gradient-orb-1"></div>
            <div class="gradient-orb gradient-orb-2"></div>
            <div class="gradient-orb gradient-orb-3"></div>
        </div>
        
        <div class="hero-content">
            <h1 class="hero-title fade-in-up">
                Discover Inspiring <span class="gradient-text">Stories</span>
            </h1>
            <p class="hero-subtitle fade-in-up">
                Explore thoughtfully curated articles from writers around the world
            </p>
            <div class="hero-buttons fade-in-up">
                <button class="btn btn-gradient" onclick="document.getElementById('latest').scrollIntoView({ behavior: 'smooth' })">
                    Start Reading <i class="fas fa-arrow-right ms-2"></i>
                </button>
                <a href="signup.php" class="btn btn-outline-light">
                    Create Blog <i class="fas fa-pen ms-2"></i>
                </a>
            </div>
        </div>

        <div class="scroll-indicator" onclick="document.getElementById('trending').scrollIntoView({ behavior: 'smooth' })">
            <span>Scroll to explore</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- Trending Section -->
    <section id="trending" class="trending-section py-5">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-fire"></i> Trending Now
                </h2>
                <p class="section-subtitle">Most popular stories this week</p>
            </div>

            <div id="trending-blogs" class="row g-4 trending-grid">
                <!-- Trending blogs will load here -->
            </div>
        </div>
    </section>

    <!-- Latest Articles Section -->
    <section id="latest" class="latest-section py-5">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-newspaper"></i> Latest Articles
                </h2>
                <p class="section-subtitle">Fresh content delivered daily</p>
            </div>

            <!-- Search & Filter -->
            <div class="filter-section mb-5">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" class="form-control" placeholder="Search articles...">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <select id="categoryFilter" class="form-select category-select">
                            <option value="">All Categories</option>
                            <option value="Technology">Technology</option>
                            <option value="Travel">Travel</option>
                            <option value="Food">Food</option>
                            <option value="Lifestyle">Lifestyle</option>
                            <option value="Business">Business</option>
                            <option value="Health">Health</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="blogs-container" class="row g-4 blogs-grid">
                <!-- Blog cards will load here -->
            </div>
        </div>
    </section>
    <!-- News Section (From API) -->
<section id="news" class="news-section py-5">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-newspaper"></i> Latest News
            </h2>
            <p class="section-subtitle">Breaking news from around the world</p>
        </div>

        <div id="news-blogs" class="row g-4 news-grid">
            <!-- News articles will load here -->
        </div>
    </div>
</section>
    <!-- Newsletter Section -->
    <section class="newsletter-section py-5">
        <div class="container">
            <div class="newsletter-card">
                <h2>Stay Updated</h2>
                <p>Get the latest articles delivered to your inbox</p>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-gradient">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="logo-text"><img src="./logo1.jpg" style="width: 75px;height: 75px;" alt=""></h5>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>