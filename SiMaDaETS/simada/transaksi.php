<?php
require 'functions.php';
require 'session_check.php';
// Proses jika form Tambah Transaksi disubmit
if (isset($_POST['submit_transaksi'])) {
    $data_pelanggan = ['id_pelanggan' => $_POST['id_pelanggan']];
    
    $data_barang_dibeli = [];
    $id_barang_array = $_POST['id_barang'];
    $harga_array = $_POST['harga'];
    $jumlah_array = $_POST['jumlah'];

    for ($i = 0; $i < count($id_barang_array); $i++) {
        if (!empty($id_barang_array[$i])) {
            $data_barang_dibeli[] = [
                'id_barang' => $id_barang_array[$i],
                'harga' => $harga_array[$i],
                'jumlah' => $jumlah_array[$i]
            ];
        }
    }

    if (tambahTransaksi($data_pelanggan, $data_barang_dibeli)) {
        $_SESSION['flash_message'] = ["pesan" => "Transaksi Berhasil Disimpan!", "tipe" => "success"];
        header("Location: transaksi.php");
        exit;
    } else {
        $_SESSION['flash_message'] = ["pesan" => "Transaksi Gagal atau stok tidak mencukupi!", "tipe" => "error"];
    }
}

// Ambil semua data transaksi dari database
$transaksi = getSemuaTransaksi();

// Ambil data untuk Dropdown Modal
global $koneksi;
$pelanggan = mysqli_query($koneksi, "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$barang_db = mysqli_query($koneksi, "SELECT id, kode_barang, nama_barang, harga, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
$data_barang_js = [];
while ($row = mysqli_fetch_assoc($barang_db)) {
    $data_barang_js[] = $row;
}
// Ambil semua data transaksi dari database
$transaksi = getSemuaTransaksi();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - SiMaDa</title>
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
                <li><a href="pelanggan.php"><i class="fas fa-user-friends"></i> <span>Data Pelanggan</span></a></li>
                <li><a href="transaksi.php" class="active"><i class="fas fa-shopping-cart"></i> <span>Transaksi</span></a></li>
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
                        <h1>Data Transaksi</h1>
                        <p>Kelola transaksi pelanggan.</p>
                    </div>
                    <button class="btn-primary" onclick="openModal('formModal', 'tambah')">
                        <i class="fas fa-plus"></i> Tambah Transaksi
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
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Total Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($transaksi as $row) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($row['tanggal_transaksi'])); ?></td>
                                    <td><?= $row['nama_pelanggan']; ?></td>
                                    <td style="font-weight: 600; color: var(--primary);">
                                        Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <!-- Tombol untuk memicu Modal -->
                                        <button class="action-btn" onclick="openDetailTransaksi(<?= $row['id']; ?>)" style="background-color: #0ea5e9; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($transaksi)): ?>
                                <tr>
                                    <td colspan="6" class="text-center" style="padding: 30px;">Belum ada data transaksi.</td>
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
        <!-- Tambahan inline style agar modalnya sedikit lebih lebar untuk tabel keranjang -->
        <div class="modal-box" style="max-width: 800px; width: 90%;">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Transaksi Baru</h2>
                <button class="close-btn" onclick="closeModal('formModal')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <form id="dataForm" method="POST" action="">
                    <!-- Penanda agar ditangkap oleh blok PHP di atas -->
                    <input type="hidden" name="submit_transaksi" value="1">
                    
                    <div class="form-group row">
                        <div class="col">
                            <label>Pilih Pelanggan <span style="color:red;">*</span></label>
                            <select name="id_pelanggan" class="form-control" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach($pelanggan as $p) : ?>
                                    <option value="<?= $p['id']; ?>"><?= $p['nama_pelanggan']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col">
                            <label>Tanggal Transaksi</label>
                            <input type="text" class="form-control" value="<?= date('d F Y'); ?>" readonly style="background-color: #f1f5f9; cursor: not-allowed;">
                        </div>
                    </div>

                    <h3 style="font-size: 16px; margin: 20px 0 10px; color: var(--primary); border-bottom: 2px solid var(--primary); display: inline-block; padding-bottom: 5px;">Keranjang Belanja</h3>
                    
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                            <thead>
                                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0; text-align: left;">
                                    <th style="padding: 10px;">Barang</th>
                                    <th style="padding: 10px;">Harga</th>
                                    <th style="padding: 10px; text-align: center;">Qty</th>
                                    <th style="padding: 10px; text-align: right;">Subtotal</th>
                                    <th style="padding: 10px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tempatBarisBarang">
                                <!-- Baris keranjang akan masuk ke sini via JS -->
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 15px; border-top: 1px dashed #cbd5e1;">
                        <button type="button" onclick="tambahBaris()" style="background-color: #0ea5e9; color: white; padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </button>
                        <div style="text-align: right; font-size: 18px;">
                            <span style="font-size: 14px; color: #64748b;">Total:</span> <strong id="labelTotalHarga" style="color: var(--primary);">Rp 0</strong>
                        </div>
                    </div>

                    <div class="modal-footer" style="margin-top: 25px;">
                        <button type="button" class="btn-secondary" onclick="closeModal('formModal')">Batal</button>
                        <button type="button" class="btn-primary" onclick="bukaKonfirmasiTransaksi()">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <template id="templateBaris">
        <tr style="border-bottom: 1px solid #e2e8f0;">
            <td style="padding: 8px;">
                <select name="id_barang[]" class="form-control select-barang" onchange="updateHarga(this)" required>
                    <option value="" data-harga="0" data-stok="0">-- Pilih --</option>
                    <?php foreach ($data_barang_js as $b) : ?>
                        <option value="<?= $b['id']; ?>" data-harga="<?= $b['harga']; ?>" data-stok="<?= $b['stok']; ?>">
                            <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td style="padding: 8px;">
                <input type="text" class="form-control display-harga" readonly value="Rp 0" style="background-color: #f8fafc;">
                <input type="hidden" name="harga[]" class="input-harga" value="0">
            </td>
            <td style="padding: 8px; width: 80px;">
                <input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" oninput="hitungSubtotal(this)" required style="text-align: center;">
            </td>
            <td style="padding: 8px;">
                <input type="text" class="form-control display-subtotal" readonly value="Rp 0" style="background-color: #f8fafc; text-align: right; font-weight: bold; color: var(--primary);">
                <input type="hidden" class="input-subtotal" value="0">
            </td>
            <td style="padding: 8px; text-align: center;">
                <button type="button" onclick="hapusBaris(this)" style="background-color: #ef4444; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        </tr>
    </template>

    <div id="toastBox"></div>
    

    <?php if (isset($_SESSION['flash_message'])) : ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast("<?= $_SESSION['flash_message']['pesan']; ?>", "<?= $_SESSION['flash_message']['tipe']; ?>");
            });
        </script>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>


    <!-- Modal Detail Transaksi -->
    <div id="modalDetailTransaksi" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
        <div class="modal-content" style="background-color: #fff; margin: auto; padding: 25px; border-radius: 8px; width: 90%; max-width: 600px; position: relative; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            
            <!-- Header Modal -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <h3 style="margin: 0; color: #0f172a;">Rincian Transaksi</h3>
                <span onclick="closeDetailTransaksi()" style="cursor: pointer; font-size: 24px; color: #94a3b8; font-weight: bold;">&times;</span>
            </div>

            <!-- Wadah untuk menampilkan data dari AJAX -->
            <div id="tempatDataDetail">
                <!-- Animasi Loading bawaan -->
                <div style="text-align: center; padding: 30px; color: #64748b;">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top: 10px;">Memuat data...</p>
                </div>
            </div>

        </div>
    </div>
    <!-- Modal Konfirmasi Simpan Transaksi -->
    <div class="modal-overlay" id="konfirmasiTransaksiModal">
        <div class="modal-box modal-sm">
            <div class="modal-body text-center">
                <!-- Ikon centang biru -->
                <div class="warning-icon" style="color: var(--primary);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Konfirmasi Pesanan</h2>
                <p>Apakah Anda yakin semua data pesanan pelanggan dan keranjang belanja sudah benar?</p>
                <div class="modal-footer justify-center mt-20">
                    <button type="button" class="btn-secondary" onclick="closeModal('konfirmasiTransaksiModal')">Cek Lagi</button>
                    <button type="button" id="btnSimpanFinal" class="btn-primary" style="padding: 10px 20px; border-radius: 8px; font-weight: 600;">Ya, Simpan Transaksi</button>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>