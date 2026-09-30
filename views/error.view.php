<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : views/error.view.php
// Fungsi  : View ERROR — menampilkan daftar pesan validasi
//           ketika controller mendeteksi input tidak sah.
//           Dirancang untuk langsung "membaca" seperti printout
//           compiler, sesuai estetika brutalism.
//
// KONTRAK VARIABEL dari controller (public/proses.php):
//   $errors = [ 'nama_field' => 'pesan error', ... ]
//              asosiatif, key = nama field yang bermasalah.
//   $old    = array data lama (opsional, untuk sticky value).
//============================================================

$errors = $errors ?? [];
$jumlahError = count($errors);
?>

<section class="card error-card">
  <!-- Stiker peringatan (aksen brutalism, rotasi negatif agar beda dengan stiker lain) -->
  <div class="sticker sticker--danger">ERROR</div>

  <header class="form-header">
    <h1>Validasi <span class="mark">Gagal</span></h1>
    <p class="lead">
      Ditemukan <strong><?= $jumlahError ?> kesalahan</strong> pada input Anda.
      Silakan perbaiki data berikut dan kirim ulang.
    </p>
  </header>

  <!-- ============ DAFTAR ERROR ============ -->
  <div class="error-box">
    <div class="error-box__title">&gt; SYSTEM ERRORS</div>
    <ul class="error-list">
      <?php foreach ($errors as $field => $pesan): ?>
        <li class="error-item">
          <span class="error-item__field">[<?= e(strtoupper($field)) ?>]</span>
          <span class="error-item__msg"><?= e($pesan) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- ============ AKSI ============ -->
  <div class="form-actions">
    <!-- Tombol kembali ke form dengan mempertahankan data lama (jika controller mengirimnya) -->
    <a class="btn btn-primary" href="form.php">&larr; KEMBALI KE FORM</a>
  </div>

  <!-- Tips kecil di bagian bawah (aksen brutalism: text box mono) -->
  <div class="tips-box">
    <strong>TIPS:</strong> Pastikan semua field terisi, nilai berupa angka, dan rentang 0–100.
  </div>
</section>