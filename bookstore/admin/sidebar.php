<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<style>
.sidebar {
    width: 280px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: linear-gradient(180deg, #1b5e20 0%, #2e7d32 100%);
    z-index: 1000;
    overflow-y: auto;
}
.content {
    margin-left: 280px;
    padding: 20px;
}
@media (max-width: 768px) {
    .sidebar { left: -280px; }
    .sidebar.active { left: 0; }
    .content { margin-left: 0; }
}
.sidebar-toggle {
    display: none;
    position: fixed;
    left: 10px;
    top: 10px;
    z-index: 1100;
    background: #2e7d32;
    border: none;
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    cursor: pointer;
}
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999;
}
@media (max-width: 768px) {
    .sidebar-toggle { display: block; }
    .sidebar-overlay.active { display: block; }
}
</style>

<button class="sidebar-toggle" id="sidebarToggleBtn">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo" style="padding: 20px; text-align: center;">
        <h3 style="color: white;">📚 BookStore</h3>
        <p style="color: #a5d6a7;">Admin Panel</p>
    </div>
    <ul style="list-style: none; padding: 0;">
        <li><a href="dashboard.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
        <li><a href="kategori.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🏷️ Kategori</a></li>
        <li><a href="buku.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📖 Buku</a></li>
        <li><a href="user.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👥 User</a></li>
        <li><a href="pesanan.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🛒 Pesanan</a></li>
        <li><a href="logout.php" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🚪 Logout</a></li>
    </ul>
</div>

<script>
var sidebar = document.getElementById('sidebar');
var toggleBtn = document.getElementById('sidebarToggleBtn');
var overlay = document.getElementById('sidebarOverlay');
if(toggleBtn){
    toggleBtn.onclick = function(){
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
}
if(overlay){
    overlay.onclick = function(){
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }
}
</script>