<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : views/form.view.php
// Fungsi  : Tampilan (View) untuk Form Input Nilai.
//           Dirancang agar "sticky" (mengingat input sebelumnya)
//           jika controller mengirimkan variabel $old dan $errors,
//           namun tetap berfungsi normal sebagai form kosong
//           saat pertama kali diakses via form.php.
// Konsep  : Form handling, HTML5 attributes, sanitasi output.
//============================================================

// Inisialisasi default agar aman jika variabel tidak dikirim controller
$old    = $old    ?? [];
$errors = $errors ?? [];
?>

<section class="card form-card">
  <!-- Stiker identitas tugas (aksen brutalism) -->
  <div class="sticker">TUGAS 02</div>

  <header class="form-header">
    <h1>Form Penilaian<br>Mahasiswa</h1>
    <p class="lead">
      Masukkan data nilai untuk menghitung <span class="mark">Nilai Akhir</span>,
      Grade, dan Status Kelulusan secara otomatis.
    </p>
  </header>

  <!-- FORM INPUT -->
  <!-- action="proses.php" sesuai ketentuan soal -->
  <form action="proses.php" method="POST" class="form" novalidate>

    <!-- NIM -->
    <div class="form-group">
      <label for="nim">NIM <span class="req">*</span></label>
      <input
        type="text"
        id="nim"
        name="nim"
        placeholder="Masukkan NIM"
        value="<?= e($old['nim'] ?? '') ?>"
        class="form-control <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
        required
      >
      <?php if (isset($errors['nim'])): ?>
        <span class="error-msg"><?= e($errors['nim']) ?></span>
      <?php endif; ?>
    </div>

    <!-- NAMA -->
    <div class="form-group">
      <label for="nama">Nama Mahasiswa <span class="req">*</span></label>
      <input
        type="text"
        id="nama"
        name="nama"
        placeholder="Masukkan nama mahasiswa"
        value="<?= e($old['nama'] ?? '') ?>"
        class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
        required
      >
      <?php if (isset($errors['nama'])): ?>
        <span class="error-msg"><?= e($errors['nama']) ?></span>
      <?php endif; ?>
    </div>

    <!-- KELOMPOK NILAI (Grid 3 kolom di desktop, stack di mobile) -->
    <div class="form-row">
      
      <!-- TUGAS -->
      <div class="form-group">
        <label for="tugas">Nilai Tugas <span class="req">*</span></label>
        <input
          type="text"
          id="tugas"
          name="tugas"
          inputmode="decimal"
          placeholder="0-100"
          value="<?= e($old['tugas'] ?? '') ?>"
          class="form-control <?= isset($errors['tugas']) ? 'is-invalid' : '' ?>"
          required
        >
        <?php if (isset($errors['tugas'])): ?>
          <span class="error-msg"><?= e($errors['tugas']) ?></span>
        <?php endif; ?>
      </div>

      <!-- UTS -->
      <div class="form-group">
        <label for="uts">Nilai UTS <span class="req">*</span></label>
        <input
          type="text"
          id="uts"
          name="uts"
          inputmode="decimal"
          placeholder="0-100"
          value="<?= e($old['uts'] ?? '') ?>"
          class="form-control <?= isset($errors['uts']) ? 'is-invalid' : '' ?>"
          required
        >
        <?php if (isset($errors['uts'])): ?>
          <span class="error-msg"><?= e($errors['uts']) ?></span>
        <?php endif; ?>
      </div>

      <!-- UAS -->
      <div class="form-group">
        <label for="uas">Nilai UAS <span class="req">*</span></label>
        <input
          type="text"
          id="uas"
          name="uas"
          inputmode="decimal"
          placeholder="0-100"
          value="<?= e($old['uas'] ?? '') ?>"
          class="form-control <?= isset($errors['uas']) ? 'is-invalid' : '' ?>"
          required
        >
        <?php if (isset($errors['uas'])): ?>
          <span class="error-msg"><?= e($errors['uas']) ?></span>
        <?php endif; ?>
      </div>

    </div>

    <!-- TOMBOL AKSI -->
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        KIRIM NILAI &rarr;
      </button>
      <button type="reset" class="btn btn-secondary">
        Reset
      </button>
    </div>

  </form>
</section>

<!-- PANGGIL MODAL ERROR DI SINI -->
<?php require_once __DIR__ . '/error.view.php'; ?>