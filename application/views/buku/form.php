<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-5">
  <div>
    <h2 class="text-xl font-semibold text-slate-900"><?= htmlspecialchars($title ?? 'Form Buku') ?></h2>
    <p class="text-sm text-slate-500">
      <?= isset($buku) ? 'Ubah data buku yang sudah ada.' : 'Tambahkan data buku baru ke katalog.' ?>
    </p>
  </div>

  <div class="flex gap-2">
    <a href="<?= site_url('buku') ?>"
       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
      ← Kembali
    </a>
  </div>
</div>

<?php if (validation_errors()): ?>
  <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
    <div class="font-semibold mb-1">Periksa input:</div>
    <div class="text-sm leading-relaxed">
      <?= validation_errors() ?>
    </div>
  </div>
<?php endif; ?>

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
  <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
    <h3 class="text-sm font-semibold text-slate-800">Informasi Buku</h3>
    <p class="text-xs text-slate-500">Lengkapi data di bawah ini, lalu simpan.</p>
  </div>

  <form class="p-4"
        action="<?= isset($buku) ? site_url('buku/update') : site_url('buku/simpan') ?>"
        method="POST">

    <?php if (isset($buku)): ?>
      <input type="hidden" name="id_buku" value="<?= (int)$buku->id_buku ?>">
    <?php endif; ?>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
      <!-- Kategori -->
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
        <select name="id_kategori"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
          <option value="">-- Pilih Kategori --</option>
          <?php foreach (($kategori ?? []) as $k): ?>
            <option value="<?= (int)$k->id_kategori ?>"
              <?= set_select('id_kategori', $k->id_kategori, isset($buku) && (int)$buku->id_kategori === (int)$k->id_kategori) ?>>
              <?= htmlspecialchars($k->nama_kategori ?? '') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Judul -->
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
        <input type="text" name="judul"
               value="<?= set_value('judul', isset($buku) ? $buku->judul : '') ?>"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
               placeholder="Contoh: Pemrograman Web dengan CI3">
      </div>

      <!-- Pengarang -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Pengarang</label>
        <input type="text" name="pengarang"
               value="<?= set_value('pengarang', isset($buku) ? $buku->pengarang : '') ?>"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
               placeholder="Nama pengarang">
      </div>

      <!-- Penerbit -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Penerbit</label>
        <input type="text" name="penerbit"
               value="<?= set_value('penerbit', isset($buku) ? $buku->penerbit : '') ?>"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
               placeholder="Nama penerbit">
      </div>

      <!-- Stok -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
        <input type="number" name="stok" min="0"
               value="<?= set_value('stok', isset($buku) ? (int)$buku->stok : 0) ?>"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
      </div>

      <!-- Tahun Terbit -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" min="1900" max="2099"
               value="<?= set_value('tahun_terbit', isset($buku) ? $buku->tahun_terbit : '') ?>"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
               placeholder="2026">
      </div>
    </div>

    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
      <a href="<?= site_url('buku') ?>"
         class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        Batal
      </a>

      <button type="submit"
              class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        <?= isset($buku) ? 'Update Buku' : 'Simpan Buku' ?>
      </button>
    </div>
  </form>
</div>