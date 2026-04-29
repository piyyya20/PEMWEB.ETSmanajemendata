<?php
// Mulai session untuk menampung flash message (Toast Notification)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Panggil koneksi database
require 'koneksi.php';

/**
 * Fungsi pembantu untuk membuat Flash Message
 */
function setFlashMessage($pesan, $tipe) {
    $_SESSION['flash_message'] = [
        'pesan' => $pesan,
        'tipe' => $tipe // 'success' atau 'danger'
    ];
}

/* =========================================
   MODUL MANAJEMEN BARANG
========================================= */

// Read: Ambil semua data barang
function getSemuaBarang() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id ASC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Create: Tambah data barang
function tambahBarang($data) {
    global $koneksi;

    // Sanitasi dan Validasi Server-Side
    $kode  = htmlspecialchars(trim($data['kode_barang']));
    $nama  = htmlspecialchars(trim($data['nama_barang']));
    $harga = filter_var($data['harga'], FILTER_VALIDATE_INT);
    $stok  = filter_var($data['stok'], FILTER_VALIDATE_INT);

    // Jika validasi gagal (data kosong atau format angka salah)
    if (!$kode || !$nama || $harga === false || $stok === false) {
        return false; 
    }

    // Prepared Statement untuk mencegah SQL Injection
    $stmt = mysqli_prepare($koneksi, "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssii", $kode, $nama, $harga, $stok);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0;
}

// Update: Edit data barang
function editBarang($data) {
    global $koneksi;

    $id    = filter_var($data['id_barang'], FILTER_VALIDATE_INT);
    $kode  = htmlspecialchars(trim($data['kode_barang']));
    $nama  = htmlspecialchars(trim($data['nama_barang']));
    $harga = filter_var($data['harga'], FILTER_VALIDATE_INT);
    $stok  = filter_var($data['stok'], FILTER_VALIDATE_INT);

    if (!$id || !$kode || !$nama || $harga === false || $stok === false) {
        return false;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE barang SET kode_barang = ?, nama_barang = ?, harga = ?, stok = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssiii", $kode, $nama, $harga, $stok, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return true; // Return true asalkan query berhasil dieksekusi tanpa error syntax
}

// Delete: Hapus data barang
function hapusBarang($id) {
    global $koneksi;
    
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if (!$id) return false;

    $stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0;
}

/* =========================================
   MODUL MANAJEMEN PELANGGAN
========================================= */

// Read: Ambil semua data pelanggan
function getSemuaPelanggan() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id ASC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Create: Tambah data pelanggan
function tambahPelanggan($data) {
    global $koneksi;

    $kode    = htmlspecialchars(trim($data['kode_pelanggan']));
    $nama    = htmlspecialchars(trim($data['nama_pelanggan']));
    $alamat  = htmlspecialchars(trim($data['alamat']));
    $telepon = htmlspecialchars(trim($data['telepon']));

    if (!$kode || !$nama || !$alamat || !$telepon) return false;

    $stmt = mysqli_prepare($koneksi, "INSERT INTO pelanggan (kode_pelanggan, nama_pelanggan, alamat, telepon) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $kode, $nama, $alamat, $telepon);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0;
}

// Update: Edit data pelanggan
function editPelanggan($data) {
    global $koneksi;

    // Pastikan ID ditangkap dengan benar dari input hidden
    $id      = filter_var($data['id_pelanggan'], FILTER_VALIDATE_INT);
    $kode    = htmlspecialchars(trim($data['kode_pelanggan']));
    $nama    = htmlspecialchars(trim($data['nama_pelanggan']));
    $alamat  = htmlspecialchars(trim($data['alamat']));
    $telepon = htmlspecialchars(trim($data['telepon']));

    if (!$id || !$kode || !$nama || !$alamat || !$telepon) return false;

    // Query HARUS UPDATE, bukan INSERT INTO
    $stmt = mysqli_prepare($koneksi, "UPDATE pelanggan SET kode_pelanggan = ?, nama_pelanggan = ?, alamat = ?, telepon = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $kode, $nama, $alamat, $telepon, $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

// Delete: Hapus data pelanggan
function hapusPelanggan($id) {
    global $koneksi;
    
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if (!$id) return false;

    $stmt = mysqli_prepare($koneksi, "DELETE FROM pelanggan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0;
}

// ==========================================
// BAGIAN TRANSAKSI & RELASI
// ==========================================

// 1. Menampilkan Semua Transaksi (Memakai JOIN)
function getSemuaTransaksi() {
    global $koneksi;
    // Menggabungkan tabel transaksi dengan tabel pelanggan untuk mengambil nama_pelanggan
    $query = "SELECT t.id, t.tanggal_transaksi, t.total_harga, p.nama_pelanggan 
              FROM transaksi t 
              JOIN pelanggan p ON t.id_pelanggan = p.id 
              ORDER BY t.tanggal_transaksi DESC";
              
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// 2. Menampilkan Detail Transaksi Tertentu (Memakai JOIN)
function getDetailTransaksi($id_transaksi) {
    global $koneksi;
    // Menggabungkan tabel detail_transaksi dengan barang untuk mengambil nama dan kode barang
    $query = "SELECT dt.*, b.nama_barang, b.kode_barang 
              FROM detail_transaksi dt 
              JOIN barang b ON dt.id_barang = b.id 
              WHERE dt.id_transaksi = ?";
              
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// 3. Tambah Transaksi (Kompleks: Master + Detail + Update Stok)
function tambahTransaksi($data_pelanggan, $data_barang) {
    global $koneksi;
    
    // Memulai Mode Transaksi Database (Jika 1 gagal, semua dibatalkan / Rollback)
    mysqli_begin_transaction($koneksi);
    
    try {
        $id_pelanggan = htmlspecialchars($data_pelanggan['id_pelanggan']);
        $total_semua = 0;
        
        // A. Insert ke tabel transaksi (Total harga dikosongkan dulu)
        $stmt_transaksi = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_pelanggan, total_harga) VALUES (?, 0)");
        mysqli_stmt_bind_param($stmt_transaksi, "i", $id_pelanggan);
        mysqli_stmt_execute($stmt_transaksi);
        
        // Dapatkan ID Transaksi yang baru saja dibuat
        $id_transaksi = mysqli_insert_id($koneksi);
        
        // B. Looping array barang yang dibeli
        // Format array yang diharapkan: $data_barang = [ ['id_barang'=>1, 'jumlah'=>2, 'harga'=>15000], ... ]
        $stmt_detail = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_barang, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        $stmt_stok = mysqli_prepare($koneksi, "UPDATE barang SET stok = stok - ? WHERE id = ?");
        
        foreach ($data_barang as $item) {
            $id_brg = $item['id_barang'];
            $jumlah = $item['jumlah'];
            $subtotal = $jumlah * $item['harga'];
            $total_semua += $subtotal;
            
            // Insert Detail
            mysqli_stmt_bind_param($stmt_detail, "iiii", $id_transaksi, $id_brg, $jumlah, $subtotal);
            mysqli_stmt_execute($stmt_detail);
            
            // Kurangi Stok Barang
            mysqli_stmt_bind_param($stmt_stok, "ii", $jumlah, $id_brg);
            mysqli_stmt_execute($stmt_stok);
        }
        
        // C. Update Total Harga di tabel master
        $stmt_update_total = mysqli_prepare($koneksi, "UPDATE transaksi SET total_harga = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update_total, "ii", $total_semua, $id_transaksi);
        mysqli_stmt_execute($stmt_update_total);
        
        // Jika SEMUA berhasil tanpa error, simpan permanen (Commit)
        mysqli_commit($koneksi);
        return true;
        
    } catch (Exception $e) {
        // Jika ada 1 saja yang gagal (misal gagal kurangi stok), batalkan semuanya (Rollback)
        mysqli_rollback($koneksi);
        return false;
    }
}

// FUNGSI AUTO-GENERATE KODE BARANG
function generateKodeBarang() {
    global $koneksi;
    // Cari kode barang paling besar (terakhir)
    $query = mysqli_query($koneksi, "SELECT MAX(kode_barang) as kode_terbesar FROM barang");
    $data = mysqli_fetch_assoc($query);
    $kodeBarang = $data['kode_terbesar'];

    // Ambil angka dari string (Misal: BRG-003 -> diambil angka 3)
    $urutan = (int) substr($kodeBarang, 4, 3);
    $urutan++; // Tambah 1

    // Gabungkan kembali dengan prefix "BRG-" dan format 3 digit (001, 002, dst)
    $huruf = "BRG-";
    return $huruf . sprintf("%03s", $urutan);
}

// FUNGSI AUTO-GENERATE KODE PELANGGAN
function generateKodePelanggan() {
    global $koneksi;
    $query = mysqli_query($koneksi, "SELECT MAX(kode_pelanggan) as kode_terbesar FROM pelanggan");
    $data = mysqli_fetch_assoc($query);
    $kodePelanggan = $data['kode_terbesar'];

    // Ambil angka dari string (Misal: CUST-003 -> diambil angka 3)
    $urutan = (int) substr($kodePelanggan, 5, 3);
    $urutan++;

    $huruf = "CUST-";
    return $huruf . sprintf("%03s", $urutan);
}
?>