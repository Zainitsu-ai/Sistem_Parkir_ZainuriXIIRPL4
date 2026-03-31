<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body>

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
    <div class="main-content">
        <div class="topbar">
            <span>Admin Dashboard</span>
        </div>

        <div class="content-box">
