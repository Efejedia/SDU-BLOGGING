const API_BASE_URL = './backend/blogs.php';
const NEWS_API_KEY = 'f22a5065e0ce449297d777f2cd12e335';
const signupForm = document.getElementById('signup-form');

// signup form submission
if (signupForm) {
    signupForm.addEventListener('submit', function(event) {
        event.preventDefault();
        
        // 1. Get the elements
        const usernameEl = document.getElementById('username');
        const emailEl = document.getElementById('email');
        const passwordEl = document.getElementById('password');
        const matNumberEl = document.getElementById('matNumber');

        // 2. Get the values
        const username = usernameEl.value.trim();
        const email = emailEl.value.trim();
        const password = passwordEl.value.trim();
        const matNumber = matNumberEl.value.trim();

        // 3. Basic Empty Check
        if (!username || !email || !password || !matNumber) {
            showNotification('Please fill in all fields', 'danger');
            return;
        }

        // 4. Email Validation
        if (!validateEmail(email)) {
            showNotification('Please enter a valid email address', 'danger');
            return;
        }

        // 5. Matric Number Logic
        const validPrefixes = ['FOC', 'FOE', 'FOS', 'FST', 'FAM', 'FOA', 'FMS', 'FES'];
        const parts = matNumber.toUpperCase().split('/'); 

        if (!validPrefixes.includes(parts[0])) {
            showNotification('Invalid Faculty Code', 'danger');
            return;
        }

        if (parts.length < 2) {
            showNotification('Please use slashes (e.g., FOC/23/001)', 'danger');
            return;
        }

        // 6. Password Length Check
        if (password.length < 6) {
            showNotification('Password must be at least 6 characters long', 'danger');
            return;
        }

        // 7. Success - Submit the form
        signupForm.submit();
    });
}



function validateEmail(email){
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' ? '#10b981' : type === 'danger' ? '#ef4444' : '#3b82f6';
    
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        font-weight: 600;
        animation: slideInRight 0.3s ease;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Auto remove
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}


let allBlogs = [];
let allNews = [];
let combinedContent = [];
let currentPage = 0;
const itemsPerPage = 10;
let isLoading = false;
let hasMoreContent = true;


// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadBlogsFromDatabase();
    setupFilters();
    setupNavbarScroll();
    setupInfiniteScroll();
});

// ============================================
// LOAD BLOGS FROM DATABASE
// ============================================
async function loadBlogsFromDatabase() {
    try {
        const response = await fetch(API_BASE_URL);
        
        if (!response.ok) {
            throw new Error('Failed to fetch blogs');
        }
        
        const text = await response.text();
        const result = JSON.parse(text);
        
        if (result.status === 'success' && result.blogs) {
            allBlogs = result.blogs.map(blog => ({
                id: blog.id,
                title: blog.title,
             /*    author: 'Admin', */
                category: blog.category,
                excerpt: blog.excerpt,
                content: blog.content,
                image: API_BASE_URL.replace('blogs.php', '') + blog.image,
                readTime: blog.read_time,
                views: blog.views || 0,
                comments: blog.comments || 0,
                trending: blog.trending === 1,
                date: blog.created_at,
                isLocal: true,
                type: 'blog'
            }));
            
            console.log('Loaded ' + allBlogs.length + ' blogs from database');
        }
        
        // Load sections
        loadTrendingBlogs();
        loadNewsSection();
        loadInitialContent();
        
    } catch (error) {
        console.error('Error loading blogs from database:', error);
        loadTrendingBlogs();
        loadNewsSection();
        loadInitialContent();
    }
}

// ============================================
// LOAD NEWS FROM API
// ============================================
async function loadNewsFromAPI() {
    try {
        const url = `https://newsapi.org/v2/top-headlines?sortBy=publishedAt&language=en&apiKey=${NEWS_API_KEY}`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.articles && data.articles.length > 0) {
            allNews = data.articles.map((article, index) => ({
                id: 'news_' + index,
                title: article.title,
                author: article.source.name,
                category: 'News',
                excerpt: article.description || 'No description available',
                content: article.content || article.description,
                image: article.urlToImage || 'https://via.placeholder.com/400x300?text=No+Image',
                readTime: Math.ceil((article.description || '').split(' ').length / 200) || 3,
                views: 0,
                comments: 0,
                trending: false,
                date: article.publishedAt,
                isLocal: false,
                type: 'news',
                url: article.url
            }));
            
            console.log('Loaded ' + allNews.length + ' news articles from API');
        }
        
        // Combine blogs and news
        combinedContent = [...allBlogs, ...allNews];
        // Shuffle to mix blogs and news
        combinedContent = combinedContent.sort(() => Math.random() - 0.5);
        
    } catch (error) {
        console.error('Error loading news from API:', error);
        combinedContent = allBlogs;
    }
}

// ============================================
// LOAD INITIAL CONTENT (First 10)
// ============================================
async function loadInitialContent() {
    await loadNewsFromAPI();
    currentPage = 0;
    loadMoreContent();
}

// ============================================
// LOAD MORE CONTENT (Infinite Scroll)
// ============================================
function loadMoreContent() {
    if (isLoading || !hasMoreContent) return;
    
    isLoading = true;
    
    const blogsContainer = document.getElementById('blogs-container');
    
    const startIndex = currentPage * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    
    const contentToDisplay = combinedContent.slice(startIndex, endIndex);
    
    // Check if there's more content
    if (contentToDisplay.length === 0) {
        hasMoreContent = false;
        return;
    }
    
    // Add content to DOM
    contentToDisplay.forEach(item => {
        const card = createContentCard(item);
        blogsContainer.appendChild(card);
    });
    
    currentPage++;
    isLoading = false;
}

// ============================================
// CREATE CONTENT CARD (Blog or News)
// ============================================
function createContentCard(item) {
    const wrapper = document.createElement('div');
    wrapper.className = 'col-md-6 col-lg-4';
    
    const link = item.isLocal ? `blog-detail.php?id=${item.id}` : item.url;
    const target = item.isLocal ? '' : 'target="_blank" rel="noopener noreferrer"';
    
    wrapper.innerHTML = `
        <a href="${link}" style="text-decoration: none; color: inherit;" ${target}>
            <div class="blog-card ${item.type === 'news' ? 'news-card' : ''}">
                <div class="blog-card-image">
                    <img src="${item.image}" alt="${item.title}"
                         onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                    <span class="blog-category-badge">${item.category}</span>
                </div>
                <div class="blog-card-body">
                    <h5 class="blog-card-title">${item.title}</h5>
                    <p class="blog-card-excerpt">${item.excerpt}</p>
                    <div class="blog-card-meta">
                        <span>
                            <i class="fas fa-clock"></i>
                            ${item.readTime} min
                        </span>
                        <span>
                            <i class="fas fa-${item.type === 'news' ? 'newspaper' : 'eye'}"></i>
                            ${item.type === 'news' ? item.author : item.views + ' views'}
                        </span>
                        ${item.type === 'blog' ? `<span>
                            <i class="fas fa-comments"></i>
                            ${item.comments}
                        </span>` : ''}
                    </div>
                    <a href="${link}" class="blog-card-read-more" ${target}>
                        Read ${item.type === 'news' ? 'Story' : 'More'}
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </a>
    `;
    
    return wrapper;
}

// ============================================
// SETUP INFINITE SCROLL
// ============================================
function setupInfiniteScroll() {
    const blogsContainer = document.getElementById('blogs-container');
    
    if (!blogsContainer) return;
    
    // Create Intersection Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // When last card is visible, load more
            if (entry.isIntersecting && entry.target.classList.contains('last-card')) {
                loadMoreContent();
            }
        });
    }, {
        rootMargin: '100px' // Load before reaching the bottom
    });
    
    // Watch for the last card
    const mutationObserver = new MutationObserver(() => {
        const cards = blogsContainer.querySelectorAll('[class*="col-"]');
        if (cards.length > 0) {
            const lastCard = cards[cards.length - 1];
            lastCard.classList.add('last-card');
            observer.observe(lastCard);
        }
    });
    
    mutationObserver.observe(blogsContainer, { childList: true });
}

// ============================================
// LOAD TRENDING BLOGS FROM DATABASE
// ============================================
function loadTrendingBlogs() {
    const trendingContainer = document.getElementById('trending-blogs');
    trendingContainer.innerHTML = '<div class="col-12 text-center"><p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading trending articles...</p></div>';

    const trendingBlogs = allBlogs.filter(blog => blog.trending).slice(0, 3);
    
    if (trendingBlogs.length > 0) {
        displayLocalTrendingBlogs(trendingBlogs);
    } else {
        trendingContainer.innerHTML = '<div class="col-12 text-center"><p class="text-muted">No trending articles available.</p></div>';
    }
}

// ============================================
// DISPLAY LOCAL TRENDING BLOGS
// ============================================
function displayLocalTrendingBlogs(blogs) {
    const trendingContainer = document.getElementById('trending-blogs');
    trendingContainer.innerHTML = '';

    blogs.forEach((blog, index) => {
        const trendingCard = document.createElement('div');
        trendingCard.className = 'col-md-4';
        trendingCard.innerHTML = `
            <a href="blog-detail.php?id=${blog.id}" style="text-decoration: none; color: inherit;">
                <div class="trending-card">
                    <span class="trending-badge">#${index + 1} Trending</span>
                    <img src="${blog.image}" alt="${blog.title}" 
                         onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                    <div class="trending-overlay">
                        <div class="trending-title">${blog.title}</div>
                        <div class="trending-author">✍️ ${blog.author} • 📖 ${blog.readTime} min read</div>
                    </div>
                </div>
            </a>
        `;
        trendingContainer.appendChild(trendingCard);
    });
}

// ============================================
// LOAD NEWS SECTION FROM NEWSAPI
// ============================================
function loadNewsSection() {
    const newsContainer = document.getElementById('news-blogs');
    
    if (!newsContainer) {
        console.log('News container not found');
        return;
    }
    
    newsContainer.innerHTML = '<div class="col-12 text-center"><p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading news...</p></div>';

    const url = `https://newsapi.org/v2/top-headlines?sortBy=publishedAt&language=en&apiKey=${NEWS_API_KEY}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.articles && data.articles.length > 0) {
                displayNewsArticles(data.articles.slice(0, 6));
            } else {
                newsContainer.innerHTML = '<div class="col-12 text-center"><p class="text-muted">No news available.</p></div>';
            }
        })
        .catch(error => {
            console.error('Error fetching news:', error);
            newsContainer.innerHTML = '<div class="col-12 text-center"><p class="text-muted text-danger">Failed to load news.</p></div>';
        });
}

// ============================================
// DISPLAY NEWS ARTICLES
// ============================================
function displayNewsArticles(articles) {
    const newsContainer = document.getElementById('news-blogs');
    newsContainer.innerHTML = '';

    articles.forEach(article => {
        const readTime = Math.ceil((article.description || '').split(' ').length / 200) || 3;
        const articleUrl = article.url || '#';
        
        const newsCard = document.createElement('div');
        newsCard.className = 'col-md-6 col-lg-4';
        newsCard.innerHTML = `
            <a href="${articleUrl}" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: inherit;">
                <div class="blog-card news-card">
                    <div class="blog-card-image">
                        <img src="${article.urlToImage || 'https://via.placeholder.com/400x300?text=No+Image'}" alt="${article.title}">
                        <span class="blog-category-badge">NEWS</span>
                    </div>
                    <div class="blog-card-body">
                        <h5 class="blog-card-title">${article.title}</h5>
                        <p class="blog-card-excerpt">${article.description || 'No description available'}</p>
                        <div class="blog-card-meta">
                            <span>
                                <i class="fas fa-clock"></i>
                                ${readTime} min
                            </span>
                            <span>
                                <i class="fas fa-newspaper"></i>
                                ${article.source.name}
                            </span>
                        </div>
                        <a href="${articleUrl}" target="_blank" class="blog-card-read-more">
                            Read Full Story
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </a>
        `;
        newsContainer.appendChild(newsCard);
    });
}

// ============================================
// SETUP FILTERS
// ============================================
function setupFilters() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');

    if (searchInput) searchInput.addEventListener('keyup', applyFilters);
    if (categoryFilter) categoryFilter.addEventListener('change', applyFilters);
}

// ============================================
// APPLY FILTERS
// ============================================
function applyFilters() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const categoryValue = document.getElementById('categoryFilter').value;

    const filtered = combinedContent.filter(item => {
        const matchesSearch = item.title.toLowerCase().includes(searchValue) || 
                             item.excerpt.toLowerCase().includes(searchValue) ||
                             (item.author && item.author.toLowerCase().includes(searchValue));
        const matchesCategory = categoryValue === '' || item.category === categoryValue;

        return matchesSearch && matchesCategory;
    });

    // Reset pagination for filtered results
    const blogsContainer = document.getElementById('blogs-container');
    blogsContainer.innerHTML = '';
    
    // Display filtered results
    filtered.forEach(item => {
        const card = createContentCard(item);
        blogsContainer.appendChild(card);
    });
}

// ============================================
// NAVBAR SCROLL EFFECT
// ============================================
function setupNavbarScroll() {
    const navbar = document.querySelector('.navbar-custom');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}