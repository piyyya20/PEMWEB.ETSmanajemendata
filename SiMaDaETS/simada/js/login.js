document.addEventListener("DOMContentLoaded", function () {
  const loginForm = document.getElementById("loginForm");
  const passwordInput = document.getElementById("password");
  const togglePasswordBtn = document.getElementById("togglePassword");
  const loginBtn = document.getElementById("loginBtn");

  // 1. Fitur Show/Hide Password
  if (togglePasswordBtn) {
    togglePasswordBtn.addEventListener("click", function () {
      const type =
        passwordInput.getAttribute("type") === "password" ? "text" : "password";
      passwordInput.setAttribute("type", type);

      this.classList.toggle("fa-eye");
      this.classList.toggle("fa-eye-slash");
    });
  }

  // 2. UX Loading State saat form benar-benar disubmit ke auth.php
  if (loginForm) {
    loginForm.addEventListener("submit", function () {
      // Ubah teks tombol dan tambahkan ikon loading (spinner)
      loginBtn.innerHTML =
        '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i> Memeriksa...';

      // Berikan efek visual redup agar terlihat non-aktif
      loginBtn.style.opacity = "0.8";
      loginBtn.style.cursor = "not-allowed";

      // Nonaktifkan tombol agar user tidak bisa double-click
      // Kita pakai sedikit jeda waktu (timeout 10ms) agar HTML tetap bisa mengirim data ke auth.php sebelum tombol benar-benar mati
      setTimeout(() => {
        loginBtn.disabled = true;
      }, 10);
    });
  }
});
