// Mengambil elemen dari DOM
const toggleBtn = document.getElementById("toggle-btn");
const sidebar = document.getElementById("sidebar");

// Fungsi untuk membuka dan menutup sidebar di perangkat mobile
toggleBtn.addEventListener("click", () => {
  sidebar.classList.toggle("active");
});

/* --- Fungsi Manajemen Modal & Tabel --- */

// Fungsi membuka modal
function openModal(modalId, mode = "", btn = null, id = null) {
  const modal = document.getElementById(modalId);
  modal.classList.add("active");

  // Pastikan semuanya ada di DALAM blok formModal ini
  if (modalId === "formModal") {
    const title = document.getElementById("modalTitle");
    const submitBtn = document.getElementById("submitBtn");
    const form = document.getElementById("dataForm");

    // Cek apakah ini halaman barang (karena ada input harga)
    const isBarang = document.getElementById("harga") !== null;
    // Cari input hidden untuk ID
    const hiddenField = document.getElementById(
      isBarang ? "id_barang" : "id_pelanggan",
    );

    if (mode === "tambah") {
      title.innerText = isBarang
        ? "Tambah Data Barang"
        : "Tambah Data Pelanggan";
      submitBtn.innerText = "Simpan Data";
      form.action = isBarang ? "tambah_barang.php" : "tambah_pelanggan.php";
      form.reset();
      if (hiddenField) hiddenField.value = ""; // Kosongkan ID saat tambah
    } else if (mode === "edit") {
      title.innerText = isBarang ? "Edit Data Barang" : "Edit Data Pelanggan";
      submitBtn.innerText = "Update Data";
      form.action = isBarang ? "edit_barang.php" : "edit_pelanggan.php";

      const row = btn.closest("tr");

      // Set ID ke input hidden agar PHP tahu data mana yang di-update
      if (hiddenField) hiddenField.value = id;

      // Ambil nilai dari tabel
      document.getElementById("kode").value = row.cells[1].innerText.trim();
      document.getElementById("nama").value = row.cells[2].innerText.trim();

      if (isBarang) {
        // Hapus semua karakter SELAIN angka (termasuk titik dan spasi tersembunyi)
        const rawHarga = row.cells[3].innerText.replace(/[^0-9]/g, "");
        const rawStok = row.cells[4].innerText.replace(/[^0-9]/g, "");

        // Masukkan angka murni ke dalam form
        document.getElementById("harga").value = rawHarga;
        document.getElementById("stok").value = rawStok;
      } else {
        document.getElementById("alamat").value = row.cells[3].innerText.trim();
        document.getElementById("telepon").value =
          row.cells[4].innerText.trim();
      }
    }
  }
}

function openDeleteModal(deleteUrl) {
  const modal = document.getElementById("deleteModal");
  const confirmBtn = document.getElementById("confirmDeleteBtn");

  confirmBtn.href = deleteUrl; // Pasang URL PHP target hapus ke tombol
  modal.classList.add("active");
}

// Fungsi menutup modal
function closeModal(modalId) {
  document.getElementById(modalId).classList.remove("active");
}

// Fungsi Pencarian Real-time pada Tabel (Client-side)
// Fungsi Pencarian Universal pada Tabel (Client-side)
function searchTable() {
  const input = document.getElementById("searchInput");
  const filter = input.value.toLowerCase();
  const table = document.getElementById("dataTable");
  const tr = table.getElementsByTagName("tr");

  // Looping semua baris tabel (mulai dari index 1 karena index 0 adalah thead)
  for (let i = 1; i < tr.length; i++) {
    const tds = tr[i].getElementsByTagName("td");
    let barisCocok = false;

    // Abaikan baris "Belum ada data" (yang menggunakan colspan penuh)
    if (tds.length === 1 && tds[0].colSpan > 1) {
      continue;
    }

    // Looping mencari kata di setiap kolom DALAM satu baris
    // (Kita kurangi 1 / tds.length - 1 agar tidak mencari di kolom terakhir yaitu tombol "Aksi")
    for (let j = 0; j < tds.length - 1; j++) {
      if (tds[j]) {
        const textIsiKolom = tds[j].textContent || tds[j].innerText;

        // Jika ada satu saja kata yang cocok di kolom mana pun
        if (textIsiKolom.toLowerCase().indexOf(filter) > -1) {
          barisCocok = true;
          break; // Berhenti mencari di kolom lain, langsung tandai baris ini untuk ditampilkan
        }
      }
    }

    // Tampilkan baris jika cocok, sembunyikan jika tidak
    if (barisCocok) {
      tr[i].style.display = "";
    } else {
      tr[i].style.display = "none";
    }
  }
}

/* --- Fungsi Toast Notification --- */
function showToast(message, type) {
  let toastBox = document.getElementById("toastBox");
  let toast = document.createElement("div");
  toast.classList.add("toast", type);

  let icon =
    type === "success"
      ? '<i class="fas fa-check-circle"></i>'
      : '<i class="fas fa-exclamation-circle"></i>';
  toast.innerHTML = icon + message;

  toastBox.appendChild(toast);

  // Hapus elemen toast setelah 3 detik agar tidak menumpuk di DOM
  setTimeout(() => {
    toast.remove();
  }, 3000);
}

// Fungsi Pencarian Real-time khusus untuk Dashboard (Mencari di 2 tabel sekaligus)
function searchDashboard() {
  const input = document.getElementById("searchGlobal");
  if (!input) return; // Mencegah error jika fungsi dipanggil di luar index.php

  const filter = input.value.toLowerCase();

  // 1. Filter Tabel Barang Dashboard
  const tableBarang = document.getElementById("tableBarangDashboard");
  if (tableBarang) {
    const trBarang = tableBarang.getElementsByTagName("tr");
    for (let i = 1; i < trBarang.length; i++) {
      // Kolom 0 = Kode, Kolom 1 = Nama Barang
      const tdKode = trBarang[i].getElementsByTagName("td")[0];
      const tdNama = trBarang[i].getElementsByTagName("td")[1];

      if (tdKode || tdNama) {
        const txtKode = tdKode.textContent || tdKode.innerText;
        const txtNama = tdNama.textContent || tdNama.innerText;
        if (
          txtKode.toLowerCase().indexOf(filter) > -1 ||
          txtNama.toLowerCase().indexOf(filter) > -1
        ) {
          trBarang[i].style.display = "";
        } else {
          trBarang[i].style.display = "none";
        }
      }
    }
  }

  // 2. Filter Tabel Pelanggan Dashboard
  const tablePelanggan = document.getElementById("tablePelangganDashboard");
  if (tablePelanggan) {
    const trPelanggan = tablePelanggan.getElementsByTagName("tr");
    for (let i = 1; i < trPelanggan.length; i++) {
      // Kolom 0 = Kode, Kolom 1 = Nama Pelanggan
      const tdKode = trPelanggan[i].getElementsByTagName("td")[0];
      const tdNama = trPelanggan[i].getElementsByTagName("td")[1];

      if (tdKode || tdNama) {
        const txtKode = tdKode.textContent || tdKode.innerText;
        const txtNama = tdNama.textContent || tdNama.innerText;
        if (
          txtKode.toLowerCase().indexOf(filter) > -1 ||
          txtNama.toLowerCase().indexOf(filter) > -1
        ) {
          trPelanggan[i].style.display = "";
        } else {
          trPelanggan[i].style.display = "none";
        }
      }
    }
  }
}

// Fungsi Membuka Modal & Mengambil Data (AJAX)
function openDetailTransaksi(id) {
  const modal = document.getElementById("modalDetailTransaksi");
  const tempatData = document.getElementById("tempatDataDetail");

  // Tampilkan modal dengan efek flex agar posisinya di tengah
  modal.style.display = "flex";

  // Reset isi modal ke animasi loading sebelum data asli datang
  tempatData.innerHTML =
    '<div style="text-align: center; padding: 30px; color: #64748b;"><i class="fas fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Memuat data...</p></div>';

  // Mengambil data dari PHP tanpa pindah halaman
  fetch(`ajax_detail.php?id=${id}`)
    .then((response) => response.text())
    .then((htmlStr) => {
      // Masukkan hasil HTML rakitan dari PHP ke dalam Modal
      tempatData.innerHTML = htmlStr;
    })
    .catch((error) => {
      tempatData.innerHTML =
        '<p style="color: red; text-align: center;">Gagal menghubungkan ke server.</p>';
    });
}

// Fungsi Menutup Modal
function closeDetailTransaksi() {
  document.getElementById("modalDetailTransaksi").style.display = "none";
}

// Menutup modal jika area gelap di luar kotak diklik
window.onclick = function (event) {
  const modal = document.getElementById("modalDetailTransaksi");
  if (event.target === modal) {
    modal.style.display = "none";
  }
};

function tambahBaris() {
  const template = document.getElementById("templateBaris");
  const tbody = document.getElementById("tempatBarisBarang");
  const clone = template.content.cloneNode(true);
  tbody.appendChild(clone);
}

function updateHarga(elemenSelect) {
  const tr = elemenSelect.closest("tr");
  const opsiTerpilih = elemenSelect.options[elemenSelect.selectedIndex];
  const harga = opsiTerpilih.getAttribute("data-harga");
  const stok = opsiTerpilih.getAttribute("data-stok");

  tr.querySelector(".input-harga").value = harga;
  tr.querySelector(".display-harga").value = formatRupiah(harga);

  const inputJumlah = tr.querySelector(".input-jumlah");
  inputJumlah.max = stok;
  inputJumlah.value = 1;
  hitungSubtotal(inputJumlah);
}

function hitungSubtotal(elemenInputJumlah) {
  const tr = elemenInputJumlah.closest("tr");
  const harga = tr.querySelector(".input-harga").value;
  let jumlah = elemenInputJumlah.value;

  if (jumlah < 1) {
    jumlah = 1;
    elemenInputJumlah.value = 1;
  }
  const subtotal = parseInt(harga) * parseInt(jumlah);

  tr.querySelector(".input-subtotal").value = subtotal;
  tr.querySelector(".display-subtotal").value = formatRupiah(subtotal);
  hitungGrandTotal();
}

function hitungGrandTotal() {
  let total = 0;
  const semuaSubtotal = document.querySelectorAll(".input-subtotal");
  semuaSubtotal.forEach(function (item) {
    total += parseInt(item.value) || 0;
  });
  document.getElementById("labelTotalHarga").innerText = formatRupiah(total);
}

function hapusBaris(tombolHapus) {
  const tbody = document.getElementById("tempatBarisBarang");
  if (tbody.children.length > 1) {
    tombolHapus.closest("tr").remove();
    hitungGrandTotal();
  } else {
    alert("Minimal harus ada 1 barang dalam transaksi!");
  }
}

function formatRupiah(angka) {
  return "Rp " + parseInt(angka).toLocaleString("id-ID");
}

// Panggil 1 baris saat pertama load
document.addEventListener("DOMContentLoaded", function () {
  tambahBaris();
});

// LOGIKA MODAL DETAIL NOTA (AJAX)
function openDetailTransaksi(id) {
  const modal = document.getElementById("modalDetailTransaksi");
  const tempatData = document.getElementById("tempatDataDetail");

  modal.style.display = "flex";
  tempatData.innerHTML =
    '<div style="text-align: center; padding: 30px; color: #64748b;"><i class="fas fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Memuat data...</p></div>';

  fetch(`ajax_detail.php?id=${id}`)
    .then((response) => response.text())
    .then((htmlStr) => {
      tempatData.innerHTML = htmlStr;
    })
    .catch((error) => {
      tempatData.innerHTML =
        '<p style="color: red; text-align: center;">Gagal menghubungkan ke server.</p>';
    });
}

function closeDetailTransaksi() {
  document.getElementById("modalDetailTransaksi").style.display = "none";
}

/* =========================================
   LOGIKA KONFIRMASI SIMPAN TRANSAKSI
========================================= */

// Membuka modal konfirmasi kustom
function bukaKonfirmasiTransaksi() {
  // Opsional: Kamu bisa menambahkan validasi HTML5 bawaan di sini
  // untuk memastikan pelanggan dipilih sebelum modal muncul.
  const form = document.getElementById("dataForm");
  if (form.checkValidity()) {
    const modal = document.getElementById("konfirmasiTransaksiModal");
    modal.classList.add("active");
  } else {
    // Jika ada input wajib (required) yang kosong, biarkan browser menampilkan peringatannya
    form.reportValidity();
  }
}

// Mengeksekusi pengiriman form jika user klik "Ya, Simpan Transaksi"
document.addEventListener("DOMContentLoaded", function () {
  const btnSimpanFinal = document.getElementById("btnSimpanFinal");
  if (btnSimpanFinal) {
    btnSimpanFinal.addEventListener("click", function () {
      // Tutup modal konfirmasi
      closeModal("konfirmasiTransaksiModal");

      // Tambahkan input hidden secara dinamis untuk memicu pengecekan di PHP
      const form = document.getElementById("dataForm");
      const hiddenSubmit = document.createElement("input");
      hiddenSubmit.type = "hidden";
      hiddenSubmit.name = "submit_transaksi";
      hiddenSubmit.value = "1";
      form.appendChild(hiddenSubmit);

      // Paksa submit form
      form.submit();
    });
  }
});
