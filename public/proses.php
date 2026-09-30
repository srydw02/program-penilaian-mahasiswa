<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : public/proses.php
// Fungsi  : CONTROLLER (POST) — Jantung pemrosesan aplikasi.
//           Menangkap data $_POST, memanggil validasi & fungsi
//           perhitungan, lalu merender view hasil atau form
//           error. Menerapkan konsep Form Handling, Percabangan,
//           dan Function sesuai materi.
//============================================================

// 1. MUAT LAPISAN ATURAN & LOGIKA
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// 2. KEAMANAN RUTE (Guard)
// File ini HANYA boleh diakses via method POST dari form.
// Jika user mencoba buka URL ini langsung di browser (GET), lempar ke form.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: form.php');
    exit;
}

// 3. TANGKAP DATA & VALIDASI
// Function validasiInput() mengembalikan array: [dataBersih, daftarError]
// dataBersih ($old) sudah di-sanitasi (htmlspecialchars) dan di-trim.
[$old, $errors] = validasiInput($_POST);

// 4. PERCABANGAN ALUR: ADA ERROR vs SUKSES
if (count($errors) > 0) {
    // --- ALUR ERROR (MODAL) ---
    // User TIDAK diarahkan ke halaman error baru.
    // Mereka tetap di form, tapi kita kirim sinyal untuk membuka modal.
    $pageTitle = 'Form Penilaian'; 
    $showModal = true; // Sinyal untuk form.view.php agar membuka modal
    
    require_once __DIR__ . '/../views/layout-header.php';
    require_once __DIR__ . '/../views/form.view.php';
    require_once __DIR__ . '/../views/layout-footer.php';
    exit;
}

// --- ALUR SUKSES ---
// Data di $old aman untuk ditampilkan (sudah di-escape), tapi untuk 
// perhitungan matematika kita butuh nilai aslinya (float) dari $_POST.
// Kita aman mengambil dari $_POST karena validasiInput() sudah menjamin
// bahwa field ini numerik dan ada isinya.
$tugas = (float) ($_POST['tugas'] ?? 0);
$uts   = (float) ($_POST['uts']   ?? 0);
$uas   = (float) ($_POST['uas']   ?? 0);

// 5. PROSES PERHITUNGAN (Memanggil Function)
$nilai_akhir = hitungNilaiAkhir($tugas, $uts, $uas);
$grade       = tentukanGrade($nilai_akhir);
$status      = tentukanStatus($nilai_akhir);

// 6. SIAPKAN DATA UNTUK VIEW HASIL
$hasil = [
    'nim'         => $old['nim'],      // String (sudah aman untuk HTML)
    'nama'        => $old['nama'],     // String (sudah aman untuk HTML)
    'tugas'       => $old['tugas'],    // Untuk kotak transparansi rumus
    'uts'         => $old['uts'],      // Untuk kotak transparansi rumus
    'uas'         => $old['uas'],      // Untuk kotak transparansi rumus
    'nilai_akhir' => $nilai_akhir,     // Float (akan diformat di view)
    'grade'       => $grade,           // String 'A'-'E'
    'status'      => $status,          // String 'LULUS'/'TIDAK LULUS'
];

// 7. RENDER VIEW HASIL
$pageTitle = 'Hasil Penilaian';
require_once __DIR__ . '/../views/layout-header.php';
require_once __DIR__ . '/../views/hasil.view.php';
require_once __DIR__ . '/../views/layout-footer.php';