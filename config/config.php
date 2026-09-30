<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : config/config.php
// Fungsi  : PUSAT ATURAN BISNIS. Seluruh bobot, ambang grade,
//           dan aturan kelulusan disimpan sebagai konstanta
//           di sini. Mengubah aturan = mengubah 1 baris di
//           file ini, tanpa menyentuh logika maupun view.
//============================================================

// ---------- IDENTITAS APLIKASI ----------
define('APP_NAME',    'Aplikasi Pengolahan Nilai Mahasiswa');
define('APP_TAGLINE', 'Pemrograman Web 2 — Materi 02');

// ---------- BOBOT NILAI AKHIR (rumus resmi materi) ----------
// Nilai Akhir = (30% × Tugas) + (30% × UTS) + (40% × UAS)
define('BOBOT_TUGAS', 0.30);
define('BOBOT_UTS',   0.30);
define('BOBOT_UAS',   0.40);

// ---------- RENTANG NILAI YANG VALID ----------
define('NILAI_MIN', 0);
define('NILAI_MAX', 100);

// ---------- AMBANG GRADE (tabel ketentuan soal) ----------
// 85–100 = A | 75–84 = B | 65–74 = C | 50–64 = D | < 50 = E
define('AMBANG_GRADE_A', 85);
define('AMBANG_GRADE_B', 75);
define('AMBANG_GRADE_C', 65);
define('AMBANG_GRADE_D', 50);

// ---------- ATURAN KELULUSAN ----------
// LULUS jika Nilai Akhir >= AMBANG_LULUS (default 65 = grade minimal C).
// CATATAN: materi tidak menyebut threshold kelulusan secara eksplisit;
// bila ketentuan dosen berbeda, cukup ganti angka pada SATU baris ini.
define('AMBANG_LULUS', 65);

// ---------- FORMAT TAMPILAN ----------
// Nilai Akhir ditampilkan 2 desimal sesuai contoh materi (82.50).
define('DESIMAL_NILAI', 2);