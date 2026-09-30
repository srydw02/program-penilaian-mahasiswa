<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : views/layout-header.php
// Fungsi  : Pembuka dokumen HTML untuk SEMUA halaman.
//           Memuat <head>, link CSS brutalism, dan topbar
//           identitas aplikasi. Dipanggil oleh controller
//           (public/*.php) SEBELUM view konten.
//           Tidak berisi logika bisnis sama sekali.
// Variabel: $pageTitle (opsional) — judul halaman dinamis,
//           diset oleh controller sebelum file ini di-include.
//============================================================

// Guard: konstanta & helper wajib sudah dimuat oleh controller;
// require ulang di sini hanya sebagai jaring pengaman.
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/functions.php';
}

// Path dasar aplikasi relatif terhadap document root.
// Trik ini membuat URL asset tetap benar meski proyek
// dipindah folder / ditaruh di subdir htdocs (mis. /nilai-app/public).
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

// Judul halaman dinamis dengan nilai default yang aman.
$pageTitle = $pageTitle ?? 'Form Penilaian';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <meta name="description" content="Aplikasi pengolahan nilai mahasiswa — tugas praktikum Pemrograman Web 2.">

  <!-- SELURUH gaya brutalism hidup di satu file CSS terpisah -->
  <link rel="stylesheet" href="<?= e($basePath) ?>/assets/css/style.css">
</head>
<body>

  <!-- Topbar identitas: strip hitam tebal khas brutalism -->
  <header class="topbar" role="banner">
    <span class="topbar__brand"><?= e(APP_NAME) ?></span>
    <span class="topbar__meta"><?= e(APP_TAGLINE) ?></span>
  </header>

  <!-- Kontainer utama halaman.
       CATATAN: tag <main> ini DITUTUP oleh layout-footer.php,
       sehingga setiap halaman selalu punya pasangan header-footer. -->
  <main class="wrap">