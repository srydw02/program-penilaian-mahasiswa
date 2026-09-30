<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : public/index.php
// Fungsi  : ENTRY POINT / pintu depan aplikasi.
//           Bila user membuka URL folder public/ tanpa menyebut
//           nama file (mis. http://localhost/nilai-app/public/),
//           web server otomatis menjalankan file ini.
//           Tugasnya hanya SATU: mengarahkan user ke form input.
// Konsep  : redirect header() — pola yang sama dengan contoh
//           session login pada materi slide 13
//           (header('Location: dashboard.php')).
//============================================================

// Redirect ke controller form (GET).
// Dipilih REDIRECT (bukan include form.php) agar:
//   1. URL di browser menjadi kanonik (.../form.php),
//   2. alur render form hanya ada di SATU tempat,
//   3. tombol Back browser berperilaku wajar.
header('Location: form.php');
exit; // WAJIB: menghentikan script segera setelah kirim header,
      // agar tidak ada kode lain yang ikut tereksekusi.