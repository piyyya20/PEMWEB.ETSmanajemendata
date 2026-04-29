<?php
require 'functions.php';

if (isset($_GET['id'])) {
    if (hapusPelanggan($_GET['id'])) {
        setFlashMessage("Data pelanggan telah dihapus permanen.", "danger");
    } else {
        setFlashMessage("Gagal menghapus data pelanggan.", "danger");
    }
}
header("Location: pelanggan.php");
exit;
?>