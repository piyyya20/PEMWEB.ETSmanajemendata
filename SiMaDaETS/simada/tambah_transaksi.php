<?php
require 'session_check.php';
require 'functions.php';

global $koneksi;

// 1. Mengambil Data Pelanggan untuk Dropdown
$query_pelanggan = "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC";
$result_pelanggan = mysqli_query($koneksi, $query_pelanggan);

// 2. Mengambil Data Barang (Hanya yang stoknya lebih dari 0) untuk Dropdown
$query_barang = "SELECT id, kode_barang, nama_barang, harga, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC";
$result_barang = mysqli_query($koneksi, $query_barang);
// Menyimpan data barang ke dalam array untuk dirender di JavaScript/HTML
$data_barang_db = [];
while ($row = mysqli_fetch_assoc($result_barang)) {
    $data_barang_db[] = $row;
}

// 3. Proses Jika Form Disubmit (Tombol Simpan Ditekan)
if (isset($_POST['submit'])) {
    $data_pelanggan = ['id_pelanggan' => $_POST['id_pelanggan']];
    
    // Merakit array data barang dari input dinamis HTML
    $data_barang_dibeli = [];
    $id_barang_array = $_POST['id_barang'];
    $harga_array = $_POST['harga'];
    $jumlah_array = $_POST['jumlah'];

    for ($i = 0; $i < count($id_barang_array); $i++) {
        // Pastikan barang benar-benar dipilih (tidak kosong)
        if (!empty($id_barang_array[$i])) {
            $data_barang_dibeli[] = [
                'id_barang' => $id_barang_array[$i],
                'harga' => $harga_array[$i],
                'jumlah' => $jumlah_array[$i]
            ];
        }
    }

    // Jika berhasil memanggil fungsi tambahTransaksi dari functions.php
    if (tambahTransaksi($data_pelanggan, $data_barang_dibeli)) {
        echo "<script>alert('Transaksi Berhasil Disimpan!'); window.location='transaksi.php';</script>";
    } else {
        echo "<script>alert('Transaksi Gagal! Terjadi kesalahan atau stok tidak cukup.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Sistem Admin</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary);
        }
        .form-control[readonly] {
            background-color: #f1f5f9;
            color: #475569;
            cursor: not-allowed;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-layer-group"></i> Sistem Admin
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="barang.php"><i class="fas fa-box"></i> <span>Data Barang</span></a></li>
            <li><a href="pelanggan.php"><i class="fas fa-users"></i> <span>Data Pelanggan</span></a></li>
            <li><a href="transaksi.php" class="active"><i class="fas fa-shopping-cart"></i> <span>Transaksi</span></a></li>
            <li style="margin-top: 50px;"><a href="logout.php" style="color: #ff3939;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="topbar">
            <h2>Tambah Transaksi Baru</h2>
            <div class="user-profile">
                <span>Halo, <?= $_SESSION['username']; ?></span>
                <i class="fas fa-user-circle" style="font-size: 24px; color: var(--primary);"></i>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
                    <h3>Form Penjualan</h3>
                    <a href="transaksi.php" class="btn btn-secondary" style="background-color: #64748b; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 14px;">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>

                <form action="" method="POST" id="formTransaksi">
                    <!-- Kotak Informasi Pelanggan -->
                    <div style="background-color: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 30px;">
                        <h4 style="font-size: 12px; color: #64748b; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">Data Pelanggan</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Pilih Pelanggan <span style="color:red;">*</span></label>
                                <select name="id_pelanggan" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    <?php while ($p = mysqli_fetch_assoc($result_pelanggan)) : ?>
                                        <option value="<?= $p['id']; ?>"><?= $p['nama_pelanggan']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tanggal Transaksi</label>
                                <input type="text" class="form-control" value="<?= date('d F Y'); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Input Keranjang Barang -->
                    <h3 style="font-size: 16px; color: #0f172a; margin-bottom: 15px; border-bottom: 2px solid var(--primary); display: inline-block; padding-bottom: 5px;">Keranjang Belanja</h3>
                    
                    <div class="table-responsive" style="overflow: visible;">
                        <table class="table" id="tabelBarang">
                            <thead>
                                <tr>
                                    <th style="width: 35%; background-color: #f1f5f9;">Pilih Barang</th>
                                    <th style="width: 20%; background-color: #f1f5f9; text-align: right;">Harga Satuan</th>
                                    <th style="width: 15%; background-color: #f1f5f9; text-align: center;">Jumlah (Qty)</th>
                                    <th style="width: 20%; background-color: #f1f5f9; text-align: right;">Subtotal</th>
                                    <th style="width: 10%; background-color: #f1f5f9; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tempatBarisBarang">
                                <!-- Baris keranjang akan di-generate oleh JavaScript di sini -->
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                        <button type="button" class="btn btn-info" onclick="tambahBaris()" style="background-color: #0ea5e9; color: white; padding: 10px 15px; border-radius: 6px; border: none; cursor: pointer;">
                            <i class="fas fa-plus"></i> Tambah Barang Lagi
                        </button>

                        <div style="background-color: #f8fafc; padding: 15px 25px; border-radius: 8px; border: 1px dashed var(--primary); text-align: right;">
                            <span style="font-size: 14px; color: #64748b; font-weight: 600;">TOTAL PEMBAYARAN</span><br>
                            <span id="labelTotalHarga" style="font-size: 24px; font-weight: 700; color: var(--primary);">Rp 0</span>
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 30px 0;">

                    <div style="text-align: right;">
                        <button type="submit" name="submit" class="btn btn-primary" style="padding: 12px 25px; font-size: 16px; border-radius: 6px;" onclick="return confirm('Apakah semua data pesanan sudah benar?');">
                            <i class="fas fa-save"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- TEMPLATE HTML UNTUK BARIS BARU (DISEMBUNYIKAN) -->
    <template id="templateBaris">
        <tr>
            <td>
                <!-- Tag name menggunakan Array [] agar terbaca banyak di PHP -->
                <select name="id_barang[]" class="form-control select-barang" onchange="updateHarga(this)" required>
                    <option value="" data-harga="0" data-stok="0">-- Pilih Barang --</option>
                    <?php foreach ($data_barang_db as $b) : ?>
                        <option value="<?= $b['id']; ?>" data-harga="<?= $b['harga']; ?>" data-stok="<?= $b['stok']; ?>">
                            <?= $b['kode_barang']; ?> - <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="text" class="form-control display-harga" readonly value="Rp 0" style="text-align: right;">
                <input type="hidden" name="harga[]" class="input-harga" value="0">
            </td>
            <td>
                <input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" oninput="hitungSubtotal(this)" required style="text-align: center;">
            </td>
            <td>
                <input type="text" class="form-control display-subtotal" readonly value="Rp 0" style="text-align: right; font-weight: 700; color: var(--primary);">
                <input type="hidden" class="input-subtotal" value="0">
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn btn-danger" onclick="hapusBaris(this)" style="background-color: #ef4444; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;" title="Hapus Baris">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        </tr>
    </template>

    <!-- LOGIKA JAVASCRIPT KERANJANG BELANJA -->
    <script>
        // Fungsi memanggil form baris kosong baru dari <template>
        function tambahBaris() {
            const template = document.getElementById('templateBaris');
            const tbody = document.getElementById('tempatBarisBarang');
            const clone = template.content.cloneNode(true);
            tbody.appendChild(clone);
        }

        // Fungsi mengubah harga otomatis saat barang dipilih
        function updateHarga(elemenSelect) {
            const tr = elemenSelect.closest('tr');
            const opsiTerpilih = elemenSelect.options[elemenSelect.selectedIndex];
            
            const harga = opsiTerpilih.getAttribute('data-harga');
            const stok = opsiTerpilih.getAttribute('data-stok');

            // Masukkan data harga ke kotak input (Yang asli disembunyikan, yang rapi ditampilkan)
            tr.querySelector('.input-harga').value = harga;
            tr.querySelector('.display-harga').value = formatRupiah(harga);

            // Batasi maksimal jumlah pesanan tidak boleh melebihi stok yang ada
            const inputJumlah = tr.querySelector('.input-jumlah');
            inputJumlah.max = stok;
            inputJumlah.value = 1; // Reset jumlah ke 1 tiap ganti barang

            // Langsung hitung subtotal
            hitungSubtotal(inputJumlah);
        }

        // Fungsi menghitung Subtotal per baris (Harga x Qty)
        function hitungSubtotal(elemenInputJumlah) {
            const tr = elemenInputJumlah.closest('tr');
            const harga = tr.querySelector('.input-harga').value;
            let jumlah = elemenInputJumlah.value;

            // Mencegah input minus atau 0
            if(jumlah < 1) { jumlah = 1; elemenInputJumlah.value = 1; }
            
            const subtotal = parseInt(harga) * parseInt(jumlah);

            tr.querySelector('.input-subtotal').value = subtotal;
            tr.querySelector('.display-subtotal').value = formatRupiah(subtotal);

            // Setalah subtotal baris berubah, hitung Grand Total bawah
            hitungGrandTotal();
        }

        // Fungsi menjumlahkan semua subtotal
        function hitungGrandTotal() {
            let total = 0;
            const semuaSubtotal = document.querySelectorAll('.input-subtotal');
            semuaSubtotal.forEach(function(item) {
                total += parseInt(item.value) || 0;
            });

            document.getElementById('labelTotalHarga').innerText = formatRupiah(total);
        }

        // Fungsi menghapus baris keranjang
        function hapusBaris(tombolHapus) {
            const tbody = document.getElementById('tempatBarisBarang');
            // Cek agar user tidak menghapus baris terakhir sampai kosong melompong
            if(tbody.children.length > 1) {
                const tr = tombolHapus.closest('tr');
                tr.remove();
                hitungGrandTotal(); // Hitung ulang total
            } else {
                alert("Minimal harus ada 1 barang dalam transaksi!");
            }
        }

        // Bantuan Format Uang Rupiah di Javascript
        function formatRupiah(angka) {
            return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
        }

        // Saat halaman pertama dibuka, otomatis panggil 1 baris kosong
        document.addEventListener('DOMContentLoaded', function() {
            tambahBaris();
        });
    </script>

</body>
</html>