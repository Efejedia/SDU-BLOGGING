<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog Dashboard</title>
<link rel="stylesheet" href="css/style.css">
<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f5f7fb;
}

/* Layout */
.container {
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 240px;
    background: #111827;
    color: white;
    min-height: 100vh;
    padding: 20px;
}

.logo {
    margin-bottom: 30px;
}

.menu {
    list-style: none;
}

.menu li {
    padding: 12px;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 5px;
}

.menu li:hover,
.menu .active {
    background: #1f2937;
}

/* Main */
.main {
    flex: 1;
    padding: 20px;
}

/* Topbar */
.topbar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.user {
    background: white;
    padding: 8px 12px;
    border-radius: 8px;
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.card h4 {
    color: #6b7280;
}

.card p {
    font-size: 24px;
    font-weight: bold;
}

/* Table Section */
.table-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
}

/* Header */
.table-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

/* Button */
.btn {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
}

thead {
    background: #f3f4f6;
}

/* Status */
.status {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
}

.published {
    background: #d1fae5;
    color: #065f46;
}

.draft {
    background: #fef3c7;
    color: #92400e;
}

/* Buttons */
.edit {
    background: #10b981;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
}

.delete {
    background: #ef4444;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo" style="background-color: white;width: 75px;height: 75px;"><img src="./logo.png" style="width: 100%;height: 75px;" alt=""></div>
        <ul class="menu">
            <li class="active">Dashboard</li>
            <li>Posts</li>
            <li>Create Post</li>
            <li>Comments</li>
            <li>Settings</li>
            <li>Logout</li>
        </ul>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Navbar -->
        <header class="topbar">
            <h1>Dashboard</h1>
            <div class="user">
                <span>👤 Admin</span>
            </div>
        </header>

        <!-- Stats Cards -->
        <section class="cards">

            <div class="card">
                <h4>Total Posts</h4>
                <p>24</p>
            </div>

            <div class="card">
                <h4>Comments</h4>
                <p>132</p>
            </div>

            <div class="card">
                <h4>Views</h4>
                <p>4,210</p>
            </div>

            <div class="card">
                <h4>Drafts</h4>
                <p>6</p>
            </div>

        </section>

        <!-- Posts Table -->
        <section class="table-section">

            <div class="table-header">
                <h2>Recent Posts</h2>
                <button class="btn">+ New Post</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>How to Learn JavaScript</td>
                        <td><span class="status published">Published</span></td>
                        <td>2026-03-01</td>
                        <td>
                            <button class="edit">Edit</button>
                            <button class="delete">Delete</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Understanding CSS Grid</td>
                        <td><span class="status draft">Draft</span></td>
                        <td>2026-03-10</td>
                        <td>
                            <button class="edit">Edit</button>
                            <button class="delete">Delete</button>
                        </td>
                    </tr>

                </tbody>
            </table>

        </section>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>