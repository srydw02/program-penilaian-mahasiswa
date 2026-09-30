/**
 * ==========================================================
 * APLIKASI PENGOLAHAN NILAI MAHASISWA
 * File: public/assets/js/app.js
 * Fungsi: Progressive Enhancement (UX tambahan).
 * Aplikasi WAJIB tetap berjalan normal bila JS dimatikan.
 * ==========================================================
 */

document.addEventListener('DOMContentLoaded', function () {
    
    // 1. AUTOFOCUS
    // Otomatis mengarahkan kursor ke input pertama saat form dibuka,
    // agar user tidak perlu klik manual sebelum mengetik NIM.
    const firstInput = document.querySelector('form.form input.form-control');
    if (firstInput && !firstInput.value) {
        firstInput.focus();
    }

    // 2. GUARD INPUT NILAI (Mencegah huruf di keyboard)
    // Karena kita menggunakan type="text" + inputmode="decimal" 
    // (agar validasi server-side PHP bisa didemokan dengan baik),
    // kita cegah user mengetik huruf sejak di keyboard.
    const nilaiInputs = document.querySelectorAll('input[inputmode="decimal"]');
    nilaiInputs.forEach(function (input) {
        input.addEventListener('keypress', function (e) {
            // Izinkan: angka (0-9), titik (.), koma (,), backspace, enter
            const charCode = e.which ? e.which : e.keyCode;
            const charStr = String.fromCharCode(charCode);
            if (!/[0-9.,]/.test(charStr) && charCode !== 8 && charCode !== 13) {
                e.preventDefault(); // Tolak karakter huruf/simbol lain
            }
        });
    });

    // 3. TOMBOL CETAK HASIL
    // Mengaktifkan tombol "CETAK HASIL" di view hasil penilaian.
    // CSS @media print otomatis akan menyembunyikan tombol & topbar.
    const printBtn = document.querySelector('.js-print');
    if (printBtn) {
        printBtn.addEventListener('click', function () {
            window.print();
        });
    }

});