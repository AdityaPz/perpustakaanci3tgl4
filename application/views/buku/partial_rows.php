<?php if (empty($buku)): ?>
  <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data ditemukan</td></tr>
<?php else: ?>
  <?php $no=1; foreach($buku as $b): ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($b->judul) ?></td>
    <td><?= htmlspecialchars($b->pengarang) ?></td>
    <td><span class="badge bg-secondary"><?= $b->nama_kategori ?></span></td>
    <td><?= $b->stok ?></td>
    <td>
      
      <!-- button edit modal -->
      <button type="button"
              class=" btnEditBuku"
              data-id="<?= (int)$b->id_buku ?>">
        <i class="edit icon"></i> Edit
      </button>

      <a href="<?= base_url('index.php/buku/hapus/'.$b->id_buku) ?>"
        onclick="return confirm('Yakin hapus?')"
        class="">
        Hapus
      </a>
    </td>
  </tr>
<?php endforeach; endif; ?>