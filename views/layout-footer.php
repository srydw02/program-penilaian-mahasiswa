<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : views/layout-footer.php
// Fungsi  : Penutup dokumen HTML untuk SEMUA halaman.
//           Menutup <main> yang dibuka layout-header.php,
//           menampilkan footer brutalism, dan memuat app.js
//           di akhir <body> (DOM sudah siap + performa lebih
//           baik tanpa atribut defer).
//           Pasangan wajib dari layout-header.php.
//============================================================

// Guard: jaring pengaman bila file ini dipanggil langsung.
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/functions.php';
}

// $basePath biasanya diwariskan dari layout-header.php
// (include berbagi scope yang sama). Hitung ulang hanya
// bila variabel itu belum ada, agar file ini tetap mandiri.
$basePath = $basePath ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
?>
  </main><!-- / penutup kontainer utama yang dibuka di layout-header.php -->

  <!-- ============ FOOTER BRUTALISM ============ -->
  <footer class="footer" role="contentinfo">
    <!-- Kutipan diambil dari slide materi sebagai signature tugas -->
    <div class="footer__quote">&ldquo;CODE TODAY, BETTER TOMORROW&rdquo;</div>
    <div class="footer__meta">
      <span><?= e(APP_NAME) ?> &mdash; <?= e(APP_TAGLINE) ?></span>
      <span>PHP MURNI &bull; METHOD POST &bull; NO FRAMEWORK</span>
    </div>
  </footer>

  <!-- Progressive enhancement (opsional).
       Aturan proyek: aplikasi WAJIB berfungsi 100% dengan JS
       dimatikan; app.js hanya menambah kenyamanan kecil. -->
  <script src="<?= e($basePath) ?>/assets/js/app.js"></script>
</body>
</html>