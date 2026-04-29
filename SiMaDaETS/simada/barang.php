<?php
require 'functions.php';
require 'session_check.php';
// Ambil semua data barang dari database
$barang = getSemuaBarang();
$kode_baru_barang = generateKodeBarang();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - SiMaDa</title>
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
                <li><a href="index.php" style="padding-left: 18px;"><i class="fas fa-border-all"></i> <span style="padding-left: 3px;">Dashboard</span></a></li>
                <li><a href="barang.php" class="active"><i class="fas fa-box-open"></i> <span>Data Barang</span></a></li>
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
                    <img src="https://ui-avatars.com/api/?name=Admin&background=5c9dff&color=fff&rounded=true" alt="Avatar" class="avatar">
                </div>
            </header>

            <main class="content">
                <div class="page-header">
                    <div>
                        <h1>Data Barang</h1>
                        <p>Kelola inventaris barang.</p>
                    </div>
                    <button class="btn-primary" onclick="openModal('formModal', 'tambah')">
                        <i class="fas fa-plus"></i> Tambah Barang
                    </button>
                </div>

                <div class="card table-card">
                    <div class="table-header">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Cari kode atau nama barang..." onkeyup="searchTable()">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Harga (Rp)</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($barang as $row) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['kode_barang']; ?></td>
                                    <td><?= $row['nama_barang']; ?></td>
                                    <td><?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge badge-<?= $row['stok'] == 0 ? 'danger' : ($row['stok'] > 5 ? 'success' : 'warning'); ?>">
                                            <?= $row['stok']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit-btn" onclick="openModal('formModal', 'edit', this, <?= $row['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn delete-btn" onclick="openDeleteModal('hapus_barang.php?id=<?= $row['id']; ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($barang)): ?>
                                <tr>
                                    <td colspan="6" class="text-center" style="padding: 30px;">Belum ada data barang.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal-overlay" id="formModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Data Barang</h2>
                <button class="close-btn" onclick="closeModal('formModal')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <form id="dataForm" method="POST" action="">
                    <input type="hidden" id="id_barang" name="id_barang">
                    
                    <div class="form-group">
                        <label for="kode">Kode Barang</label>
                        <input type="text" id="kode" name="kode_barang" class="form-control" value="<?= $kode_baru_barang; ?>" readonly style="background-color: #f1f5f9; cursor: not-allowed; font-weight: bold;">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Barang</label>
                        <input type="text" id="nama" name="nama_barang" class="form-control" placeholder="Masukkan nama barang" required>
                    </div>
                    <div class="form-group row">
                        <div class="col">
                            <label for="harga">Harga</label>
                            <input type="number" id="harga" name="harga" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" onclick="closeModal('formModal')">Batal</button>
                        <button type="submit" class="btn-primary" id="submitBtn">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box modal-sm">
            <div class="modal-body text-center">
                <div class="warning-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <h2>Hapus Data?</h2>
                <p>Tindakan ini tidak dapat dibatalkan. Data akan dihapus secara permanen.</p>
                <div class="modal-footer justify-center mt-20">
                    <button class="btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
                    <a href="#" id="confirmDeleteBtn" class="btn-danger" style="text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600;">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <div id="toastBox"></div>
    <script src="js/script.js"></script>

    <?php if (isset($_SESSION['flash_message'])) : ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast("<?= $_SESSION['flash_message']['pesan']; ?>", "<?= $_SESSION['flash_message']['tipe']; ?>");
            });
        </script>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

</body>
</html>