<?php
//============================================================
// File    : views/hasil.view.php
// Fungsi  : Menampilkan TABEL HASIL penilaian (versi bersih).
// Kontrak : $hasil dikirim oleh public/proses.php.
//           nim/nama/tugas/uts/uas sudah disanitasi validasiInput()
//           → tampil langsung tanpa e() (hindari double encoding).
//============================================================
$hasil = $hasil ?? [];
?>

<section class="card hasil-card">

  <!-- Satu-satunya konten inti: tabel ketentuan soal -->
  <table class="table-hasil">
    <caption>Hasil Penilaian Mahasiswa</caption>
    <tbody>
      <tr>
        <th scope="row">NIM</th>
        <td><?= $hasil['nim'] ?? '' ?></td>
      </tr>
      <tr>
        <th scope="row">Nama</th>
        <td><?= $hasil['nama'] ?? '' ?></td>
      </tr>
      <tr>
        <th scope="row">Nilai Akhir</th>
        <td class="num"><?= formatNilai($hasil['nilai_akhir'] ?? 0) ?></td>
      </tr>
      <tr>
        <th scope="row">Grade</th>
        <td>
          <span class="badge badge--grade-<?= strtolower($hasil['grade'] ?? 'e') ?>">
            <?= $hasil['grade'] ?? '-' ?>
          </span>
        </td>
      </tr>
      <tr>
        <th scope="row">Status</th>
        <td>
          <span class="badge <?= ($hasil['status'] ?? '') === 'LULUS' ? 'badge--lulus' : 'badge--gagal' ?>">
            <?= $hasil['status'] ?? '-' ?>
          </span>
        </td>
      </tr>
    </tbody>
  </table>

  <!-- Tombol fungsional saja -->
  <div class="form-actions">
    <a class="btn btn-primary" href="form.php">&larr; ISI FORM LAGI</a>
    <button type="button" class="btn btn-secondary js-print">CETAK HASIL</button>
  </div>

</section>