<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (editBarang($_POST)) {
        setFlashMessage("Data barang berhasil diperbarui!", "success");
    } else {
        setFlashMessage("Gagal memperbarui data! Pastikan format sesuai.", "danger");
    }
    header("Location: barang.php");
    exit;
}
?>