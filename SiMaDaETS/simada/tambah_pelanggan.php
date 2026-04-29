<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (tambahPelanggan($_POST)) {
        setFlashMessage("Data pelanggan berhasil ditambahkan!", "success");
    } else {
        setFlashMessage("Gagal menambah pelanggan! Pastikan form terisi penuh.", "danger");
    }
    header("Location: pelanggan.php");
    exit;
}
?>