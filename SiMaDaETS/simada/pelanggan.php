<?php
require 'functions.php';
require 'session_check.php';

// Menangkap form ketika tombol "Simpan Data" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengecek apakah input id_pelanggan kosong atau tidak
    if (empty($_POST['id_pelanggan'])) {
        
        // JIKA KOSONG = Berarti proses TAMBAH DATA BARU
        if (tambahPelanggan($_POST)) {
            setFlashMessage("Data pelanggan berhasil ditambahkan!", "success");
        } else {
            setFlashMessage("Gagal menambah pelanggan! Pastikan form terisi penuh.", "danger");
        }
        
    } else {
        
        // JIKA ADA ISINYA = Berarti proses EDIT DATA
        if (editPelanggan($_POST)) {
            setFlashMessage("Data pelanggan berhasil diperbarui!", "success");
        } else {
            setFlashMessage("Gagal memperbarui pelanggan! Pastikan form terisi penuh.", "danger");
        }
        
    }
    
    // Refresh halaman agar data terbaru langsung muncul
    header("Location: pelanggan.php");
    exit;
}

// Ambil semua data pelanggan dari database
$pelanggan = getSemuaPelanggan();
$kode_baru_pelanggan = generateKodePelanggan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - SiMaDa</title>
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
                <li><a href="barang.php"><i class="fas fa-box-open"></i> <span>Data Barang</span></a></li>
                <li><a href="pelanggan.php" class="active"><i class="fas fa-user-friends"></i> <span>Data Pelanggan</span></a></li>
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
                        <h1>Data Pelanggan</h1>
                        <p>Kelola direktori kontak pelanggan.</p>
                    </div>
                    <button class="btn-primary" onclick="openModal('formModal', 'tambah')">
                        <i class="fas fa-plus"></i> Tambah Pelanggan
                    </button>
                </div>

                <div class="card table-card">
                    <div class="table-header">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Cari kode atau nama pelanggan..." onkeyup="searchTable()">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pelanggan</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Alamat</th>
                                    <th>No. Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($pelanggan as $row) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['kode_pelanggan']; ?></td>
                                    <td><?= $row['nama_pelanggan']; ?></td>
                                    <td><?= $row['alamat']; ?></td>
                                    <td><?= $row['telepon']; ?></td>
                                    <td>
                                        <button class="action-btn edit-btn" onclick="openModal('formModal', 'edit', this, <?= $row['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn delete-btn" onclick="openDeleteModal('hapus_pelanggan.php?id=<?= $row['id']; ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($pelanggan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center" style="padding: 30px;">Belum ada data pelanggan.</td>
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
                <h2 id="modalTitle">Tambah Data Pelanggan</h2>
                <button class="close-btn" onclick="closeModal('formModal')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <form id="dataForm" method="POST" action="">
                    <input type="hidden" id="id_pelanggan" name="id_pelanggan">
                    
                    <div class="form-group row">
                        <div class="col">
                            <label for="kode">Kode Pelanggan</label>
                            <input type="text" id="kode" name="kode_pelanggan" class="form-control" value="<?= $kode_baru_pelanggan; ?>" readonly style="background-color: #f1f5f9; cursor: not-allowed; font-weight: bold;">
                        </div>
                        <div class="col">
                            <label for="telepon">No. Telepon</label>
                            <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="08xxx..." required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap..." style="resize: vertical;" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" onclick="closeModal('formModal')">Batal</button>
                        <button type="submit" name="submit" class="btn-primary" id="submitBtn">Simpan Data</button>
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