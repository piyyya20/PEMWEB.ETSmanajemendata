<?php
$host       = "localhost";
$user       = "root"; // Default user XAMPP
$password   = "";     // Default password XAMPP (kosong)
$database   = "db_manajemen";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>