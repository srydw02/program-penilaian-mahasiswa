# Aplikasi Pengolahan Nilai Mahasiswa
**Tugas Praktikum Pemrograman Web 2 — Materi 02 (PHP Lanjutan)**

Aplikasi web sederhana berbasis PHP murni (prosedural) untuk menghitung Nilai Akhir, Grade, dan Status Kelulusan mahasiswa. Dibangun dengan arsitektur terpisah (Config, Logic, View, Asset) agar mudah di-maintenance, serta mengusung tema UI **Brutalism Modern**.

## 📁 Struktur Proyek
```text
nilai-app/
├── config/            # Aturan bisnis (bobot, ambang grade, kelulusan)
├── includes/          # Logika murni (function validasi, hitung, grade)
├── views/             # Template HTML (form, hasil, error, layout)
├── public/            # Web Root (titik masuk aplikasi & controller)
│   └── assets/        # CSS (Brutalism) & JS (Progressive Enhancement)
└── README.md