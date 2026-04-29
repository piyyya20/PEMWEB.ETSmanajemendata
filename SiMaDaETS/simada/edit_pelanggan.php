<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (editPelanggan($_POST)) {
        setFlashMessage("Data pelanggan berhasil diperbarui!", "success");
    } else {
        setFlashMessage("Gagal memperbarui pelanggan! Pastikan form terisi penuh.", "danger");
    }
    header("Location: pelanggan.php");
    exit;
}
?>