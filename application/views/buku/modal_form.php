<?php
// filepath: c:\laragon\www\perpustakaanci3\application\views\buku\modal_form.php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<form class="ui form" id="formBukuModal">
  <div id="modalError" class="ui negative message" style="display:none"></div>

  <?php if (!empty($buku)): ?>
    <input type="hidden" name="id_buku" value="<?= (int)$buku->id_buku ?>">
  <?php endif; ?>

  <div class="field">
    <label>Kategori</label>
    <select name="id_kategori" class="ui dropdown">
      <option value="">-- Pilih Kategori --</option>
      <?php foreach (($kategori ?? []) as $k): ?>
        <option value="<?= (int)$k->id_kategori ?>"
          <?= (!empty($buku) && (int)$buku->id_kategori === (int)$k->id_kategori) ? 'selected' : '' ?>>
          <?= htmlspecialchars($k->nama_kategori ?? '') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="field">
    <label>Judul Buku</label>
    <input type="text" name="judul" value="<?= !empty($buku) ? htmlspecialchars($buku->judul) : '' ?>">
  </div>

  <div class="two fields">
    <div class="field">
      <label>Pengarang</label>
      <input type="text" name="pengarang" value="<?= !empty($buku) ? htmlspecialchars($buku->pengarang) : '' ?>">
    </div>
    <div class="field">
      <label>Penerbit</label>
      <input type="text" name="penerbit" value="<?= !empty($buku) ? htmlspecialchars($buku->penerbit) : '' ?>">
    </div>
  </div>

  <div class="two fields">
    <div class="field">
      <label>Stok</label>
      <input type="number" name="stok" min="0" value="<?= !empty($buku) ? (int)$buku->stok : 0 ?>">
    </div>
    <div class="field">
      <label>Tahun Terbit</label>
      <input type="number" name="tahun_terbit" min="1900" max="2099"
             value="<?= !empty($buku) ? (int)$buku->tahun_terbit : '' ?>">
    </div>
  </div>

  <div class="ui divider"></div>

  <div class="ui right aligned">
    <!-- <button type="button" class="ui button" id="btnModalClose">Batal</button> -->
    <button type="submit" class="ui primary button" id="btnModalSave">
      <i class="save icon"></i> Simpan
    </button>
  </div>
</form>