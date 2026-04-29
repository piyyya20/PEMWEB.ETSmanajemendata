<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (tambahBarang($_POST)) {
        setFlashMessage("Data barang berhasil ditambahkan!", "success");
    } else {
        setFlashMessage("Gagal menambah data! Periksa kembali inputan Anda.", "danger");
    }
    // Redirect kembali ke halaman barang
    header("Location: barang.php");
    exit;
}
?>