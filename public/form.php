<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : public/form.php
// Fungsi  : CONTROLLER (GET) — Titik masuk utama aplikasi.
//           Saat user mengakses URL ini, file ini bertindak
//           sebagai "direktur lalu lintas": memuat aturan bisnis,
//           memuat function, menyiapkan variabel judul, lalu
//           menyatukan layout dan view form menjadi satu 
//           halaman HTML utuh yang dikirim ke browser.
//           TIDAK ADA logika perhitungan di sini.
//============================================================

// 1. MUAT LAPISAN ATURAN & LOGIKA
// Path relatif dari folder public/ ke folder config/ dan includes/
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// 2. SIAPKAN VARIABEL UNTUK VIEW
// Variabel ini akan otomatis terbaca oleh layout-header.php
// untuk mengisi tag <title> di browser.
$pageTitle = 'Form Penilaian';

// 3. RENDER LAPISAN PRESENTASI (UI)
// Urutan wajib: Header (buka HTML) -> Konten -> Footer (tutup HTML)
require_once __DIR__ . '/../views/layout-header.php';
require_once __DIR__ . '/../views/form.view.php';
require_once __DIR__ . '/../views/layout-footer.php';