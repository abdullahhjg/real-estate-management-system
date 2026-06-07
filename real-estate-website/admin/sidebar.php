<?php
// This sidebar file should be placed inside admin/ folder
?>

<div class="admin-sidebar">
    <h4 class="brand">⚙️ Admin Panel</h4>

    <a href="dashboard.php" class="sidebar-link <?= $active=='dashboard'?'active':'' ?>">
        🏠 Dashboard
    </a>

    <a href="buy_listings.php" class="sidebar-link <?= $active=='buy'?'active':'' ?>">
        🟢 Buy Listings
    </a>

   <a href="rent_listings.php" class="sidebar-link <?= $active=='rent'?'active':'' ?>">🔵 Rent Listings</a>


    <a href="project_listings.php" class="sidebar-link <?= $active=='project'?'active':'' ?>">
        🟣 Projects
    </a>

    <a href="messages.php" class="sidebar-link <?= $active=='messages'?'active':'' ?>">
        📩 Messages
    </a>

    <div class="logout">
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<style>
.admin-sidebar {
    width: 240px;
    min-height: 100vh;
    background: linear-gradient(180deg, #0f172a, #020617);
    padding: 20px;
    color: white;
}
.admin-sidebar .brand {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
}
.sidebar-link {
    display: block;
    padding: 12px 16px;
    margin-bottom: 10px;
    color: #cbd5f5;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.25s ease;
    font-weight: 500;
}
.sidebar-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}
.sidebar-link.active {
    background: linear-gradient(90deg, #2563eb, #1d4ed8);
    color: white;
    font-weight: 600;
    box-shadow: 0 8px 20px rgba(37,99,235,0.4);
}
.logout {
    margin-top: 40px;
}
.logout a {
    display: block;
    padding: 12px;
    text-align: center;
    background: #dc2626;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}
.logout a:hover {
    background: #b91c1c;
}
</style>
