const API_BASE_URL = '../backend/blogs.php';

// ============================================
// SETUP BLOG FORM
// ============================================
function setupBlogForm() {
    const form = document.getElementById('blogForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        
        try {
            // Use FormData for file upload
            const formData = new FormData();
            
            // Get file input
            const imageFile = document.getElementById('image').files[0];
            
            // Check if editing
            const blogId = form.dataset.blogId;
            
            // For new blog, image is required
            if (!blogId && !imageFile) {
                showNotification('❌ Please select an image', 'danger');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            // Validate file size if new file provided
            if (imageFile) {
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (imageFile.size > maxSize) {
                    showNotification('❌ Image size must be less than 5MB', 'danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(imageFile.type)) {
                    showNotification('❌ Invalid image format. Use JPG, PNG, GIF, or WebP', 'danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }
            }
            
            // Append all form data
            formData.append('title', document.getElementById('title').value.trim());
            formData.append('category', document.getElementById('category').value);
            formData.append('excerpt', document.getElementById('excerpt').value.trim());
            formData.append('content', document.getElementById('content').value.trim());
            formData.append('readTime', parseInt(document.getElementById('readTime').value));
            formData.append('trending', document.getElementById('trendingCheckbox').checked ? 1 : 0);
            
            // Add image if provided
            if (imageFile) {
                formData.append('image', imageFile);
            }
            
            // Add blog ID if editing
            if (blogId) {
                formData.append('id', blogId);
            }

            // Determine request method
            const method = blogId ? 'PUT' : 'POST';
            
            // Send request
            const response = await fetch(API_BASE_URL, {
                method: method,
                body: formData
            });

            const result = await response.json();

            if (result.status === 'success') {
                const message = blogId ? 'Blog updated successfully!' : 'Blog published successfully!';
                showNotification('✅ ' + message, 'success');
                
                // Reset form
                form.reset();
                delete form.dataset.blogId;
                
                // Reset button
                document.querySelector('#blogForm button[type="submit"]').innerHTML = '<i class="fas fa-rocket"></i> Publish Blog';
                
                // Reload data
                setTimeout(() => {
                    loadManagedBlogs();
                    updateAnalytics();
                }, 500);
            } else {
                showNotification('❌ ' + result.message, 'danger');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('❌ Error: ' + error.message, 'danger');
        } finally {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

// ============================================
// LOAD MANAGED BLOGS
// ============================================
async function loadManagedBlogs() {
    try {
        const response = await fetch(API_BASE_URL);
        const result = await response.json();

        const manageBlogsList = document.getElementById('manage-blogs-list');
        manageBlogsList.innerHTML = '';

        if (result.status !== 'success' || !result.blogs || result.blogs.length === 0) {
            manageBlogsList.innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-light); margin-bottom: 20px; display: block;"></i>
                    <p class="text-muted">No blogs yet. Create your first blog!</p>
                </div>
            `;
            return;
        }

        result.blogs.forEach(blog => {
            // Build full image URL
            const imageUrl = API_BASE_URL.replace('blogs.php', '') + blog.image;
            
            const blogItem = document.createElement('div');
            blogItem.className = 'blog-item';
            blogItem.innerHTML = `
                <div style="display: flex; gap: 15px; align-items: center; flex: 1;">
                    <img src="${imageUrl}" alt="${blog.title}" 
                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;"
                         onerror="this.src='https://via.placeholder.com/80x60?text=No+Image'">
                    <div class="blog-item-info">
                        <h5>${blog.title}</h5>
                        <small>${blog.category} • ${new Date(blog.created_at).toLocaleDateString()} • ${blog.views} views</small>
                    </div>
                </div>
                <div class="blog-item-actions">
                    <button class="btn btn-sm btn-info" onclick="editBlog(${blog.id})" style="border-radius: 8px;">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBlog(${blog.id})" style="border-radius: 8px;">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            `;
            manageBlogsList.appendChild(blogItem);
        });
    } catch (error) {
        console.error('Error loading blogs:', error);
        showNotification('❌ Failed to load blogs', 'danger');
    }
}

// ============================================
// EDIT BLOG
// ============================================
async function editBlog(id) {
    try {
        const response = await fetch(`${API_BASE_URL}?id=${id}`);
        const result = await response.json();

        if (result.status === 'success' && result.blog) {
            const blog = result.blog;
            
            // Populate form fields
            document.getElementById('title').value = blog.title;
            document.getElementById('category').value = blog.category;
            document.getElementById('excerpt').value = blog.excerpt;
            document.getElementById('content').value = blog.content;
            document.getElementById('readTime').value = blog.read_time;
            document.getElementById('trendingCheckbox').checked = blog.trending === 1;
            
            // Store current image info
            document.getElementById('image').dataset.currentImage = blog.image;
            
            // Show image preview
            const imageUrl = API_BASE_URL.replace('blogs.php', '') + blog.image;
            const imageInputParent = document.getElementById('image').parentElement;
            
            // Remove old preview if exists
            const oldPreview = imageInputParent.querySelector('.image-preview');
            if (oldPreview) oldPreview.remove();
            
            // Create new preview
            const previewDiv = document.createElement('div');
            previewDiv.className = 'image-preview';
            previewDiv.style.cssText = 'margin-top: 10px; padding: 10px; background: #f0f0f0; border-radius: 8px;';
            previewDiv.innerHTML = `
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 8px;">Current Image:</p>
                <img src="${imageUrl}" alt="Current" 
                     style="width: 120px; height: 90px; object-fit: cover; border-radius: 6px;"
                     onerror="this.src='https://via.placeholder.com/120x90?text=No+Image'">
                <p style="font-size: 0.85rem; color: #999; margin-top: 8px;">Select a new image to replace</p>
            `;
            imageInputParent.appendChild(previewDiv);
            
            // Set form state
            const form = document.getElementById('blogForm');
            form.dataset.blogId = id;
            
            // Update submit button
            const submitBtn = document.querySelector('#blogForm button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Blog';
            
            // Switch to create tab
            document.querySelector('[data-tab="create-blog"]').click();
            
            showNotification('📝 Edit mode enabled', 'info');
        } else {
            showNotification('❌ Failed to load blog', 'danger');
        }
    } catch (error) {
        console.error('Error editing blog:', error);
        showNotification('❌ Error: ' + error.message, 'danger');
    }
}

// ============================================
// DELETE BLOG
// ============================================
async function deleteBlog(id) {
    if (!confirm('Are you sure you want to delete this blog? This action cannot be undone.')) {
        return;
    }

    try {
        const response = await fetch(API_BASE_URL, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });

        const result = await response.json();

        if (result.status === 'success') {
            showNotification('✅ Blog deleted successfully!', 'success');
            loadManagedBlogs();
            updateAnalytics();
        } else {
            showNotification('❌ ' + result.message, 'danger');
        }
    } catch (error) {
        console.error('Error deleting blog:', error);
        showNotification('❌ Error: ' + error.message, 'danger');
    }
}

// ============================================
// UPDATE ANALYTICS
// ============================================
async function updateAnalytics() {
    try {
        const response = await fetch(API_BASE_URL);
        const result = await response.json();

        if (result.status === 'success') {
            const blogs = result.blogs || [];
            
            // Calculate totals
            const totalBlogs = blogs.length;
            let totalViews = 0;
            let totalComments = 0;
            
            blogs.forEach(blog => {
                totalViews += parseInt(blog.views) || 0;
                // Add comments count if available
                totalComments += parseInt(blog.comments) || 0;
            });
            
            // Update UI
            document.getElementById('totalBlogs').textContent = totalBlogs;
            document.getElementById('totalViews').textContent = totalViews;
            document.getElementById('totalComments').textContent = totalComments;
            
            // Update analytics list
            const analyticsList = document.getElementById('analytics-list');
            if (analyticsList) {
                analyticsList.innerHTML = '';
                
                blogs.forEach(blog => {
                    const item = document.createElement('div');
                    item.className = 'analytics-item';
                    item.style.cssText = 'padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;';
                    item.innerHTML = `
                        <div>
                            <strong>${blog.title}</strong>
                            <small style="display: block; color: #999; margin-top: 5px;">${new Date(blog.created_at).toLocaleDateString()}</small>
                        </div>
                        <div style="display: flex; gap: 20px; font-weight: 600;">
                            <span><i class="fas fa-eye"></i> ${blog.views || 0}</span>
                            <span><i class="fas fa-tag"></i> ${blog.category}</span>
                        </div>
                    `;
                    analyticsList.appendChild(item);
                });
            }
        }
    } catch (error) {
        console.error('Error updating analytics:', error);
    }
}

// ============================================
// SHOW NOTIFICATION
// ============================================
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

// ============================================
// SETUP TAB NAVIGATION
// ============================================
function setupTabNavigation() {
    document.querySelectorAll('[data-tab]').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs
            document.querySelectorAll('[data-tab]').forEach(el => {
                el.classList.remove('active');
            });
            
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('d-none');
            });
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show selected tab content
            const tabId = this.dataset.tab;
            document.getElementById(tabId).classList.remove('d-none');
        });
    });
}

// ============================================
// INITIALIZE ON PAGE LOAD
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    setupTabNavigation();
    setupBlogForm();
    loadManagedBlogs();
    updateAnalytics();
});