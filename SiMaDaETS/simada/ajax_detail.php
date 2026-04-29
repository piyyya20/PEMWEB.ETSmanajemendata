<?php
// ajax_detail.php
require 'session_check.php';
require 'functions.php';

if (!isset($_GET['id'])) {
    echo "Data tidak valid.";
    exit;
}

$id_transaksi = $_GET['id'];
global $koneksi;

// Ambil Data Master
$query_master = "SELECT t.id, t.tanggal_transaksi, t.total_harga, p.nama_pelanggan, p.alamat, p.telepon 
                 FROM transaksi t JOIN pelanggan p ON t.id_pelanggan = p.id WHERE t.id = ?";
$stmt = mysqli_prepare($koneksi, $query_master);
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$transaksi) {
    echo "<p style='text-align:center; color:red;'>Transaksi tidak ditemukan.</p>";
    exit;
}

// Ambil Data Detail
$rincian_barang = getDetailTransaksi($id_transaksi);
?>

<!-- Desain Isi Modal -->
<div style="display: flex; justify-content: space-between; margin-bottom: 20px; border-bottom: 2px dashed #cbd5e1; padding-bottom: 15px;">
    <div>
        <h4 style="margin: 0; color: #64748b; font-size: 12px; text-transform: uppercase;">Pelanggan</h4>
        <h3 style="margin: 5px 0; color: #0f172a; font-size: 18px;"><?= $transaksi['nama_pelanggan']; ?></h3>
        <p style="margin: 0; font-size: 13px; color: #475569;"><i class="fas fa-phone"></i> <?= $transaksi['telepon']; ?></p>
    </div>
    <div style="text-align: right;">
        <h4 style="margin: 0; color: #64748b; font-size: 12px; text-transform: uppercase;">Nota</h4>
        <h3 style="margin: 5px 0; color: var(--primary); font-size: 18px;">#TRX-<?= str_pad($transaksi['id'], 4, '0', STR_PAD_LEFT); ?></h3>
        <p style="margin: 0; font-size: 13px; color: #475569;"><?= date('d M Y, H:i', strtotime($transaksi['tanggal_transaksi'])); ?></p>
    </div>
</div>

<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
    <thead>
        <tr style="background-color: #f1f5f9; text-align: left; font-size: 13px;">
            <th style="padding: 10px; border-radius: 6px 0 0 6px;">Barang</th>
            <th style="padding: 10px; text-align: right;">Harga</th>
            <th style="padding: 10px; text-align: center;">Qty</th>
            <th style="padding: 10px; text-align: right; border-radius: 0 6px 6px 0;">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rincian_barang as $row) : 
            $harga_satuan = $row['subtotal'] / $row['jumlah'];
        ?>
        <tr style="border-bottom: 1px solid #e2e8f0; font-size: 14px;">
            <td style="padding: 10px;">
                <strong><?= $row['nama_barang']; ?></strong><br>
                <span style="font-size: 11px; color: #64748b;"><?= $row['kode_barang']; ?></span>
            </td>
            <td style="padding: 10px; text-align: right;">Rp <?= number_format($harga_satuan, 0, ',', '.'); ?></td>
            <td style="padding: 10px; text-align: center;"><strong><?= $row['jumlah']; ?></strong></td>
            <td style="padding: 10px; text-align: right; font-weight: 600;">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" style="padding: 15px 10px; text-align: right; font-weight: bold; font-size: 15px;">TOTAL:</td>
            <td style="padding: 15px 10px; text-align: right; font-weight: bold; font-size: 16px; color: var(--primary);">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.'); ?></td>
        </tr>
    </tbody>
</table>