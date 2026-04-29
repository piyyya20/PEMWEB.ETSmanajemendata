<?php
// Wajib ada di baris PERTAMA agar pesan error dari auth.php bisa ditangkap
session_start();

// Redirect ke index jika user ternyata sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Admin</title>
    <link rel="icon" type="image/svg+xml" href="img/favicon.svg?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-left">
            <div class="brand-content">
                <div class="brand-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h1>Sistem Admin</h1>
                <p>Kelola data inventaris dan pelanggan Anda dalam satu platform yang terintegrasi dan modern.</p>
            </div>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <h2 style="display: flex; align-items: center; gap: 8px;">
                        Selamat Datang! 
                    </h2>
                    <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
                </div>

                <div id="errorMessage" class="error-alert">
                    <i class="fas fa-exclamation-circle"></i> <span id="errorText">Pesan error di sini.</span>
                </div>

                <form id="loginForm" action="auth.php" method="POST">
                    <?php if (isset($_SESSION['flash_message'])) : ?>
                        <div class="error-alert show" style="display: flex;">
                            <i class="fas fa-exclamation-circle"></i> 
                            <span><?= $_SESSION['flash_message']['pesan']; ?></span>
                        </div>
                        <?php unset($_SESSION['flash_message']); ?>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="username">Username / Email</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="text" id="username" name="username" class="form-control" placeholder="admin@example.com" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Ingat Saya
                        </label>
                        <a href="#" class="forgot-password">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-login" id="loginBtn">Masuk ke Sistem</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/login.js"></script>
</body>
</html>