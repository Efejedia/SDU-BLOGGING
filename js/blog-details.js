const API_BASE_URL = './backend/blog-details.php';
const COMMENTS_API = './backend/comments.php';

let currentBlogId = null;
let currentBlog = null;

console.log("JS FILE LOADED");
/* ===============================
   GET BLOG ID FROM URL
================================ */
function getBlogIdFromUrl() {

    const params = new URLSearchParams(window.location.search);

    const id = parseInt(params.get('id'));

    return isNaN(id) ? null : id;

}


/* ===============================
   INITIALIZE PAGE
================================ */
document.addEventListener('DOMContentLoaded', async () => {

    currentBlogId = getBlogIdFromUrl();

    if (!currentBlogId) {

        const article = document.getElementById('blog-article');
        

        if(article){
            article.innerHTML =
            `<div class="alert alert-danger">
                Invalid Blog ID
            </div>`;
        }

        return;
    }

    try {

        await fetchBlogDetails(currentBlogId);

        await loadCommentsFromDB(currentBlogId);

        setupCommentForm(currentBlogId);

        setupNewsletterForm();

        setupShareButtons();

        if(currentBlog){
            await loadRelatedPosts(currentBlog.category, currentBlogId);
        }

        incrementViews(currentBlogId);

    } catch(error){

        console.error(error);

        const article = document.getElementById('blog-article');

        if(article){
            article.innerHTML = `
                <div class="alert alert-danger">
                    Error loading blog
                </div>
            `;
        }
    }

});


/* ===============================
   FETCH BLOG FROM DATABASE
================================ */
async function fetchAbout(blogId) {
    // Target the specific container where the spinner is
    const aboutContainer = document.getElementById('about'); 
    
    try {
        const response = await fetch(`${API_BASE_URL}?id=${blogId}`);
        const result = await response.json();

        if (result.status === 'success') {
            const blog = result.blog;
            const date = new Date(blog.created_at).toLocaleDateString();

            // Inject the actual data (this replaces the spinner)
            aboutContainer.innerHTML = `
                <div class="text-start">
                    <div class="mb-3">
                        <small class="text-muted d-block">AUTHOR</small>
                        <span class="fw-bold"><i class="fas fa-user-circle me-1 text-primary"></i> Admin User</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">PUBLISHED</small>
                        <span class="fw-bold"><i class="fas fa-calendar-alt me-1 text-primary"></i> ${date}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">CATEGORY</small>
                        <span class="badge bg-soft-primary text-primary">${blog.category}</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-3">
                        <div class="text-center">
                            <span class="d-block fw-bold">${blog.read_time}</span>
                            <small class="text-muted">Mins</small>
                        </div>
                        <div class="text-center">
                            <span class="d-block fw-bold">${blog.views}</span>
                            <small class="text-muted">Views</small>
                        </div>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        console.error("Sidebar Error:", error);
        aboutContainer.innerHTML = `<p class="text-danger">Info failed to load</p>`;
    }
}

async function fetchBlogDetails(blogId){

    const response = await fetch(`${API_BASE_URL}?id=${blogId}`);

    if(!response.ok){
        throw new Error("Failed to load blog");
    }

    const result = await response.json();

    if(result.status !== 'success'){
        throw new Error(result.message);
    }

    const blog = result.blog;

    currentBlog = {

        id: blog.id,
        title: blog.title,
        author: "User",
        category: blog.category,
        excerpt: blog.excerpt,
        content: blog.content || "",
        image: `./backend/${blog.image}`,
        readTime: blog.read_time || 5,
        views: blog.views || 0,
        trending: blog.trending === 1,
        date: blog.created_at ? blog.created_at.replace(" ", "T") : new Date()

    };

    displayBlog(currentBlog);

}


/* ===============================
   DISPLAY BLOG
================================ */
function displayBlog(blog){

    const article = document.getElementById('blog-article');
    const about = document.getElementById('blog-article');

    if(!article) return;

    const formattedDate = new Date(blog.date).toLocaleDateString('en-US',{
        year:'numeric',
        month:'long',
        day:'numeric'
    });

    const formattedContent = blog.content
        .split(/\r?\n\r?\n/)
        .filter(p => p.trim())
        .map(p => `<p>${p.trim()}</p>`)
        .join("");

    document.title = `${blog.title} - BlogHub`;

    article.innerHTML = `

           <!-- Featured Image with Shadow -->
    <div class="blog-hero-wrapper mb-5">
        <img src="${blog.image}" class="img-fluid rounded-4 shadow-lg main-blog-img" alt="${blog.title}">
    </div>

    <!-- Title with strong typography -->
    <h1 class="display-4 fw-bold mb-4 text-dark lh-sm">${blog.title}</h1>

    <!-- Meta Bar with Glass Effect -->
    <div class="article-meta-wrapper p-4 d-flex flex-wrap align-items-center gap-4 py-3 mb-5 border-top border-bottom">
        <div class="meta-item">
            <i class="fas fa-user-circle text-primary me-2"></i>
            <span class="fw-semibold">${blog.author}</span>
        </div>
        <div class="meta-item">
            <i class="fas fa-calendar-alt text-muted me-2"></i>
            <span>${formattedDate}</span>
        </div>
        <div class="meta-item">
            <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill">
                <i class="fas fa-tag me-1"></i> ${blog.category}
            </span>
        </div>
        <div class="meta-item ms-md-auto d-flex gap-3 text-muted small">
            <span><i class="fas fa-clock me-1"></i> ${blog.readTime} min</span>
            <span><i class="fas fa-eye me-1"></i> ${blog.views.toLocaleString()}</span>
        </div>
    </div>

    <!-- Main Body Text -->
    <div class="blog-content-body fs-5 leading-relaxed text-secondary">
        ${formattedContent}
    </div>

    `;

}


/* ===============================
   LOAD COMMENTS
================================ */
async function loadCommentsFromDB(blogId){

    try{

        const response = await fetch(`${COMMENTS_API}?action=get&blog_id=${blogId}`);

        const result = await response.json();

        if(result.status === "success"){
            displayComments(result.comments);
        }

    }catch(error){
        console.error(error);
    }

}


/* ===============================
   DISPLAY COMMENTS
================================ */
function displayComments(comments){

    const list = document.getElementById("comments-list");

    const count = document.getElementById("comment-count");

    if(!list) return;

    count.textContent = comments.length;

    list.innerHTML = "";

    if(comments.length === 0){

        list.innerHTML = `<p class="text-muted">No comments yet</p>`;

        return;
    }

    comments.forEach(comment=>{

        const date = new Date(comment.date || comment.created_at).toLocaleDateString();

        const div = document.createElement("div");

        div.className = "comment";

        div.innerHTML = `

            <div class="comment-header">

                <strong>${escapeHtml(comment.name)}</strong>

                <span class="text-muted">${date}</span>

            </div>

            <div class="comment-text">

                ${escapeHtml(comment.text)}

            </div>
        `;

        list.appendChild(div);

    });

}


/* ===============================
   COMMENT FORM
================================ */
function setupCommentForm(blogId){

    const form = document.getElementById("commentForm");

    if(!form) return;

    form.addEventListener("submit", async e=>{

        e.preventDefault();

        const name = document.getElementById("commentName").value.trim();

        const email = document.getElementById("commentEmail").value.trim();

        const text = document.getElementById("commentText").value.trim();

        if(!name || !email || !text){

            showNotification("Fill all fields","danger");

            return;
        }

        try{

            const response = await fetch(`${COMMENTS_API}?action=create`,{

                method:"POST",

                headers:{
                    "Content-Type":"application/json"
                },

                body:JSON.stringify({
                    blog_id:blogId,
                    name,
                    email,
                    text
                })

            });

            const result = await response.json();

            if(result.status === "success"){

                form.reset();

                await loadCommentsFromDB(blogId);

                showNotification("Comment posted","success");

            }

        }catch(error){

            showNotification("Error posting comment","danger");

        }

    });

}


/* ===============================
   RELATED POSTS
================================ */
async function loadRelatedPosts(category,currentId){

    const response = await fetch(API_BASE_URL);

    const result = await response.json();

    if(result.status !== "success") return;

    const related = result.blogs
        .filter(b=>b.category === category && b.id !== currentId)
        .slice(0,3);

    const container = document.getElementById("related-posts");

    if(!container) return;

    container.innerHTML = "";

    related.forEach(blog=>{

        const link = document.createElement("a");

        link.href = `blog-detail.php?id=${blog.id}`;

        link.className = "related-post";

        link.innerHTML = `

               <div class="related-post-card d-flex align-items-center gap-3 p-2 mb-3">
        <div class="related-img-wrapper">
            <img src="./backend/${blog.image}" class="rounded shadow-sm" alt="${blog.title}">
        </div>
        <div class="related-content">
            <h6 class="mb-1 fw-bold text-dark line-clamp-1">${blog.title}</h6>
            <p class="small text-muted mb-0 line-clamp-2">
                ${blog.excerpt.substring(0, 60)}...
            </p>
        </div>
    </div>
        `;

        container.appendChild(link);

    });

}


/* ===============================
   SHARE BUTTONS
================================ */
function setupShareButtons(){

    const url = encodeURIComponent(window.location.href);

    const twitter = document.querySelector(".share-btn.twitter");

    const facebook = document.querySelector(".share-btn.facebook");

    const linkedin = document.querySelector(".share-btn.linkedin");

    const copy = document.querySelector(".share-btn.copy");

    if(twitter)
        twitter.href=`https://twitter.com/intent/tweet?url=${url}`;

    if(facebook)
        facebook.href=`https://facebook.com/sharer/sharer.php?u=${url}`;

    if(linkedin)
        linkedin.href=`https://www.linkedin.com/sharing/share-offsite/?url=${url}`;

    if(copy){

        copy.addEventListener("click",e=>{

            e.preventDefault();

            navigator.clipboard.writeText(window.location.href);

            showNotification("Link copied","success");

        });

    }

}


/* ===============================
   INCREMENT VIEWS
================================ */
async function incrementViews(blogId){

    try{

        const form = new FormData();

        form.append("action","increment-views");

        form.append("blog_id",blogId);

        await fetch(COMMENTS_API,{
            method:"POST",
            body:form
        });

    }catch(error){

        console.log("view error");

    }

}


/* ===============================
   UTILITIES
================================ */

function escapeHtml(text){

    const map={
        "&":"&amp;",
        "<":"&lt;",
        ">":"&gt;",
        '"':"&quot;",
        "'":"&#039;"
    };

    return text.replace(/[&<>"']/g,m=>map[m]);

}


function showNotification(message,type="info"){

    const div=document.createElement("div");

    const color=
        type==="success"?"#10b981":
        type==="danger"?"#ef4444":
        "#3b82f6";

    div.style=`
        position:fixed;
        top:90px;
        right:20px;
        background:${color};
        color:white;
        padding:14px 20px;
        border-radius:8px;
        z-index:9999;
    `;

    div.textContent=message;

    document.body.appendChild(div);

    setTimeout(()=>div.remove(),3000);

}


/* ===============================
   NEWSLETTER
================================ */
function setupNewsletterForm(){

    const form=document.getElementById("newsletterForm");

    if(!form) return;

    form.addEventListener("submit",e=>{

        e.preventDefault();

        const email=document.getElementById("newsletterEmail").value;

        if(!email.includes("@")){

            showNotification("Invalid email","danger");

            return;

        }

        showNotification("Subscribed","success");

        form.reset();

    });

}