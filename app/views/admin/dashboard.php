
<link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">

<div class="admin-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
             <li><a href="<?= BASE_URL ?>/index.php?url=AdminController">Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/index.php?url=AdminController/user">Kelola User</a></li>
            <li><a href="<?= BASE_URL ?>/index.php?url=AdminController/tarif">Kelola Tarif Parkir</a></li>
            <li><a href="<?= BASE_URL ?>/index.php?url=AdminController/area">Kelola Area Parkir</a></li>
            <li><a href="<?= BASE_URL ?>/index.php?url=AdminController/kendaraan">Kelola Kendaraan</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div style="flex:1;">
        
        <!-- Topbar -->
        <div class="topbar">
            <span>Dashboard Admin</span>
            <a href="<?= BASE_URL ?>/AuthController/logout" class="logout-btn">Logout</a>
        </div>

        <div class="content">
            <div class="dashboard-card">
                <h3>Dashboard Admin</h3>
                <p>Silakan pilih menu di bawah untuk mengelola sistem parkir.</p>

                <div class="menu-grid">
                    <div class="menu-item">Kelola User</div>
                    <div class="menu-item">Kelola Tarif Parkir</div>
                    <div class="menu-item">Kelola Area Parkir</div>
                    <div class="menu-item">Kelola Kendaraan</div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php require_once 'app/views/admin/layout/footer.php'; ?>
