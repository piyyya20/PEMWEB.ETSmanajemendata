<?php
require 'functions.php';
require 'session_check.php';
// Ambil semua data
$semuaBarang = getSemuaBarang();
$semuaPelanggan = getSemuaPelanggan();

// Hitung total data
$totalBarang = count($semuaBarang);
$totalPelanggan = count($semuaPelanggan);

// Hitung total transaksi
$totalTransaksi = count(getSemuaTransaksi());
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama - SiMaDa</title>
    <link rel="icon" type="image/svg+xml" href="img/favicon.svg?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon"><i class="fas fa-layer-group"></i></div>
                <h2>SiMada</h2>
            </div>
            <ul class="sidebar-menu">
                <p class="menu-label">Menu</p>
                <li><a href="index.php" style="padding-left: 18px;" class="active"><i class="fas fa-border-all"></i> <span style="padding-left: 3px;">Dashboard</span></a></li>
                <li><a href="barang.php"><i class="fas fa-box-open"></i> <span>Data Barang</span></a></li>
                <li><a href="pelanggan.php"><i class="fas fa-user-friends"></i> <span>Data Pelanggan</span></a></li>
                <li><a href="transaksi.php"><i class="fas fa-shopping-cart"></i> <span>Transaksi</span></a></li>
                <li><a href="logout.php" style="color: #ff3939;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>

        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="toggle-btn" id="toggle-btn"><i class="fas fa-bars"></i></button>
          
                </div>
                <div class="user-profile">
                    <div class="user-info">
                        <span class="user-name">Admin</span>
                        <span class="user-role">Alifia Putri</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=5c9dff&color=fff&rounded=true" alt="User Avatar" class="avatar">
                </div>
            </header>

            <main class="content">
                <div class="page-header">
                    <div>
                        <h1>Overview Dashboard</h1>
                        <p>Ringkasan sistem manajemen data hari ini.</p>
                    </div>
                    <a href="barang.php" style="text-decoration: none;">
                        <button class="btn-primary-2"><i class="fas fa-arrow-right"></i> Kelola Barang</button>
                    </a>
                    <a href="pelanggan.php" style="text-decoration: none;">
                        <button class="btn-primary"><i class="fas fa-arrow-right"></i> Kelola Pelanggan</button>
                    </a>
                </div>

                <div class="dashboard-cards" style="margin-bottom: 30px;">
                    <div class="card">
                        <div class="card-info">
                            <p class="card-label">Total Barang</p>
                            <h2 class="card-value"><?= number_format($totalBarang, 0, ',', '.'); ?></h2>
                            <p class="card-trend positive"><i class="fas fa-check-circle"></i> Data Terkini</p>
                        </div>
                        <div class="card-icon icon-blue">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-info">
                            <p class="card-label">Total Pelanggan</p>
                            <h2 class="card-value"><?= number_format($totalPelanggan, 0, ',', '.'); ?></h2>
                            <p class="card-trend positive"><i class="fas fa-check-circle"></i> Data Terkini</p>
                        </div>
                        <div class="card-icon icon-blue">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-info">
                            <p class="card-label">Total Transaksi</p>
                            <h2 class="card-value"><?= number_format($totalTransaksi, 0, ',', '.'); ?></h2>
                            <p class="card-trend positive"><i class="fas fa-check-circle"></i> Data Terkini</p>
                        </div>
                        <div class="card-icon icon-blue">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>