<?php
//============================================================
// APLIKASI PENGOLAHAN NILAI MAHASISWA — Pemrograman Web 2
// File    : includes/functions.php
// Fungsi  : LAPISAN LOGIKA. Berisi SELURUH pure function
//           aplikasi (validasi, perhitungan, grade, status,
//           helper sanitasi). TIDAK ADA output HTML di file
//           ini — presentasi urusan views/*.php.
// Konsep  : function, operator, percabangan, validasi input
//           (sesuai materi slide 9, 6, 12).
//============================================================

// Guard: pastikan konstanta aturan bisnis sudah dimuat,
// agar file ini aman dipanggil dari controller mana pun.
if (!defined('BOBOT_TUGAS')) {
    require_once __DIR__ . '/../config/config.php';
}

//------------------------------------------------------------
// HELPER SANITASI (pencegahan XSS — materi slide 12)
// Semua output variabel di view WAJIB lewat function ini.
//------------------------------------------------------------
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

//------------------------------------------------------------
// VALIDASI INPUT
// Menerima array mentah $_POST, mengembalikan pasangan:
//   [0] => array data bersih (siap ditampilkan kembali),
//   [1] => array daftar error dengan key nama field.
// Aturan: NIM & Nama wajib isi; nilai wajib numerik 0–100.
//------------------------------------------------------------
function validasiInput(array $post): array
{
    $errors = [];

    // --- INPUT: ambil data dengan ?? '' lalu trim() ---
    $data = [
        'nim'   => trim($post['nim']   ?? ''),
        'nama'  => trim($post['nama']  ?? ''),
        'tugas' => trim($post['tugas'] ?? ''),
        'uts'   => trim($post['uts']   ?? ''),
        'uas'   => trim($post['uas']   ?? ''),
    ];

    // --- PROSES: validasi field teks ---
    if ($data['nim'] === '') {
        $errors['nim'] = 'NIM wajib diisi.';
    }
    if ($data['nama'] === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    }

    // --- PROSES: validasi ketiga nilai (numerik & rentang) ---
    $labelNilai = [
        'tugas' => 'Nilai Tugas',
        'uts'   => 'Nilai UTS',
        'uas'   => 'Nilai UAS',
    ];
    foreach ($labelNilai as $key => $label) {
        $v = $data[$key];
        if ($v === '') {
            $errors[$key] = $label . ' wajib diisi.';
        } elseif (!is_numeric($v)) {
            $errors[$key] = $label . ' harus berupa angka.';
        } elseif ((float) $v < NILAI_MIN || (float) $v > NILAI_MAX) {
            $errors[$key] = $label . ' harus berada di rentang '
                          . NILAI_MIN . ' sampai ' . NILAI_MAX . '.';
        }
    }

    // --- Sanitasi untuk tampilan kembali ke form/view ---
    $bersih = [];
    foreach ($data as $key => $val) {
        $bersih[$key] = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }

    return [$bersih, $errors];
}

//------------------------------------------------------------
// HITUNG NILAI AKHIR (rumus resmi materi)
// Nilai Akhir = (30% × Tugas) + (30% × UTS) + (40% × UAS)
// Bobot dibaca dari config, bukan hardcode di sini.
//------------------------------------------------------------
function hitungNilaiAkhir($tugas, $uts, $uas)
{
    return ((float) $tugas * BOBOT_TUGAS)
         + ((float) $uts   * BOBOT_UTS)
         + ((float) $uas   * BOBOT_UAS);
}

//------------------------------------------------------------
// TENTUKAN GRADE (percabangan if-elseif — ketentuan soal)
// 85–100 = A | 75–84 = B | 65–74 = C | 50–64 = D | < 50 = E
// Memakai batas BAWAH tiap rentang agar tidak ada celah
// desimal (mis. 84.5 tetap masuk B, bukan hilang).
//------------------------------------------------------------
function tentukanGrade($nilaiAkhir)
{
    $n = (float) $nilaiAkhir;

    if ($n >= AMBANG_GRADE_A) {
        return 'A';
    } elseif ($n >= AMBANG_GRADE_B) {
        return 'B';
    } elseif ($n >= AMBANG_GRADE_C) {
        return 'C';
    } elseif ($n >= AMBANG_GRADE_D) {
        return 'D';
    } else {
        return 'E';
    }
}

//------------------------------------------------------------
// TENTUKAN STATUS KELULUSAN
// LULUS jika Nilai Akhir >= AMBANG_LULUS (config, default 65).
// Ganti aturan kelulusan = ubah 1 baris di config/config.php.
//------------------------------------------------------------
function tentukanStatus($nilaiAkhir)
{
    if ((float) $nilaiAkhir >= AMBANG_LULUS) {
        return 'LULUS';
    } else {
        return 'TIDAK LULUS';
    }
}

//------------------------------------------------------------
// FORMAT TAMPILAN NILAI
// 2 desimal sesuai contoh materi (82.50), titik sebagai
// pemisah desimal, tanpa pemisah ribuan.
//------------------------------------------------------------
function formatNilai($nilai)
{
    return number_format((float) $nilai, DESIMAL_NILAI, '.', '');
}