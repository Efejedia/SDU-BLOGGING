<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Detail - BlogHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold logo-text" href="index.html">
                <img src="./logo.png" style="width: 100%;height: 75px;" alt="">
            </a>
            <button class="navbar-toggler " type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars" style="color: rgb(0, 0, 0);"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="index.html#trending">Trending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animate" href="index.html#latest">Articles</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="blog-detail-container">
        <div class="container py-5 mt-5">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Blog Article -->
                    <article id="blog-article" class="blog-article fade-in">
                        <div class="text-center">
                            <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary-color);"></i>
                            <p class="text-muted">Loading blog...</p>
                        </div>
                    </article>

                    <!-- Share Section -->
                    <div class="share-section">
                        <h5>Share this article</h5>
                        <div class="share-buttons">
                            <a href="#" class="share-btn twitter" title="Share on Twitter" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="share-btn facebook" title="Share on Facebook" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="share-btn linkedin" title="Share on LinkedIn" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="share-btn copy" title="Copy link">
                                <i class="fas fa-link"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <section class="comments-section">
                        <h3 class="mb-4">
                            <i class="fas fa-comments"></i> Comments
                        </h3>

                        <!-- Add Comment Form -->
                        <div class="comment-form-card">
                            <h5>Leave a Comment</h5>
                            <form id="commentForm">
                                <div class="mb-3">
                                    <label class="form-label">Your Name</label>
                                    <input type="text" class="form-control form-control-custom" id="commentName" placeholder="Enter your name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Your Email</label>
                                    <input type="email" class="form-control form-control-custom" id="commentEmail" placeholder="Enter your email (not published)" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Your Comment</label>
                                    <textarea class="form-control form-control-custom" id="commentText" rows="4" placeholder="Share your thoughts..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-gradient">
                                    <i class="fas fa-send"></i> Post Comment
                                </button>
                            </form>
                        </div>

                        <!-- Comments Count -->
                        <div class="comments-count mb-4">
                            <p class="text-muted">
                                <i class="fas fa-comments"></i>
                                <span id="comment-count">0</span> Comments
                            </p>
                        </div>

                        <!-- Comments List -->
                        <div id="comments-list" class="comments-list mt-4">
                            <!-- Comments will load here -->
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- About Post -->
                    <div class="sidebar-card">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle"></i> About This Post
                        </h5>
                        <div id="sidebar-info" class="sidebar-info">
                            <div class="text-center">
                                <i class="fas fa-spinner fa-spin"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Related Posts -->
                    <div class="sidebar-card">
                        <h5 class="mb-3">
                            <i class="fas fa-link"></i> Related Articles
                        </h5>
                        <div id="related-posts" class="related-posts">
                            <p class="text-muted text-center">Loading...</p>
                        </div>
                    </div>

                    <!-- Newsletter CTA -->
                    <div class="sidebar-card newsletter-cta">
                        <h5>Never miss an update</h5>
                        <p class="text-muted small">Get notified when we publish new articles</p>
                        <form id="newsletterForm" class="newsletter-form">
                            <div class="mb-2">
                                <input type="email" class="form-control form-control-sm" id="newsletterEmail" placeholder="Your email" required>
                            </div>
                            <button type="submit" class="btn btn-light btn-sm w-100">
                                <i class="fas fa-envelope"></i> Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="logo-text"><img src="./logo.png" style="width: 100%;height: 75px;" alt=""></h5>
                    <p class="text-muted">A modern platform for sharing ideas and inspiring stories.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="index.html#trending">Trending</a></li>
                        <li><a href="index.html#latest">Articles</a></li>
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
                <p class="text-muted mb-0">&copy; 2026 BlogHub. Crafted with <i class="fas fa-heart text-danger"></i> by developers.</p>
            </div>
        </div>
    </footer>
    <script src="./js/blog-details.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="js/blog-detail.js"></script> -->
</body>
</html>