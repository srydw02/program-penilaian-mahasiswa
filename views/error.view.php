<?php
//============================================================
// MODAL ERROR (HTML5 Native <dialog>)
// Hanya muncul jika controller mengirim $showModal = true
// dan terdapat array $errors.
//============================================================
if (!empty($showModal) && !empty($errors)):
?>
<dialog class="brutal-modal" id="errorModal" open>
  <div class="modal__sticker">SYSTEM ERROR</div>
  
  <header class="modal__header">
    <h2>Validasi <span class="mark">Gagal!</span></h2>
    <p class="modal__subtitle">Ditemukan <?= count($errors) ?> kesalahan input.</p>
  </header>

  <div class="modal__body">
    <ul class="modal__list">
      <?php foreach ($errors as $field => $pesan): ?>
        <li>
          <span class="modal__field">[<?= e(strtoupper($field)) ?>]</span>
          <span class="modal__msg"><?= e($pesan) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- FORM METHOD DIALOG: Cara native HTML5 untuk menutup <dialog> TANPA JavaScript! -->
  <form method="dialog" class="modal__actions">
    <button type="submit" class="btn btn-primary">TUTUP & PERBAIKI</button>
  </form>
</dialog>
<?php endif; ?>