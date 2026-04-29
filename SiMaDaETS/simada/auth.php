<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        setFlashMessage("Username dan password wajib diisi!", "danger");
        header("Location: login.php");
        exit;
    }

    global $koneksi;

    // Menggunakan Prepared Statement untuk keamanan
    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        // Verifikasi password yang di-hash
        if (password_verify($password, $user['password'])) {
            // Jika berhasil, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit;
        }
    }

    // Jika gagal (user tidak ditemukan atau password salah)
    setFlashMessage("Username atau password salah!", "danger");
    header("Location: login.php");
    exit;
}