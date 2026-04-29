<?php
require 'functions.php';

// Menangkap ID dari URL (metode GET)
if (isset($_GET['id'])) {
    if (hapusBarang($_GET['id'])) {
        setFlashMessage("Data barang telah dihapus permanen.", "danger");
    } else {
        setFlashMessage("Gagal menghapus data barang.", "danger");
    }
}
header("Location: barang.php");
exit;
?>