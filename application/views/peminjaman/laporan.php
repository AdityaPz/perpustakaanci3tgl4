<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-5">
  <div>
    <h2 class="text-xl font-semibold text-slate-900">Laporan Perpustakaan</h2>
    <p class="text-sm text-slate-500">Ringkasan anggota yang belum pernah meminjam dan rekap peminjaman per anggota.</p>
  </div>

  <div class="flex gap-2">
    <a href="<?= site_url('buku') ?>"
       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
      ← Kembali
    </a>
  </div>
</div>

<!-- SECTION 1 -->
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm mb-6">
  <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
    <div class="flex items-center justify-between gap-3">
      <div>
        <h3 class="text-sm font-semibold text-slate-800">Anggota Belum Pernah Meminjam</h3>
        <p class="text-xs text-slate-500">LEFT JOIN + WHERE IS NULL</p>
      </div>
      <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-800">
        <?= isset($belum_pinjam) ? count($belum_pinjam) : 0 ?> orang
      </span>
    </div>
  </div>

  <div class="p-4">
    <?php if (empty($belum_pinjam)): ?>
      <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        Semua anggota sudah pernah meminjam buku.
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
              <th class="px-4 py-3">No Anggota</th>
              <th class="px-4 py-3">Nama</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3">Telepon</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <?php foreach ($belum_pinjam as $a): ?>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm text-slate-700"><?= htmlspecialchars($a->no_anggota ?? '') ?></td>
                <td class="px-4 py-3 text-sm font-medium text-slate-900"><?= htmlspecialchars($a->nama ?? '') ?></td>
                <td class="px-4 py-3 text-sm text-slate-700"><?= htmlspecialchars($a->email ?? '') ?></td>
                <td class="px-4 py-3 text-sm text-slate-700"><?= htmlspecialchars($a->telepon ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- SECTION 2 -->
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
  <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
    <div>
      <h3 class="text-sm font-semibold text-slate-800">Rekap Peminjaman per Anggota</h3>
      <p class="text-xs text-slate-500">LEFT JOIN + GROUP BY + COUNT</p>
    </div>
  </div>

  <div class="p-4">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
          <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
            <th class="px-4 py-3">No Anggota</th>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Total Peminjaman</th>
            <th class="px-4 py-3">Status</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-200">
          <?php if (empty($rekap_anggota)): ?>
            <tr>
              <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">
                Data rekap belum tersedia.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($rekap_anggota as $r): ?>
              <?php $total = (int)($r->total ?? 0); ?>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm text-slate-700"><?= htmlspecialchars($r->no_anggota ?? '') ?></td>
                <td class="px-4 py-3 text-sm font-medium text-slate-900"><?= htmlspecialchars($r->nama ?? '') ?></td>

                <td class="px-4 py-3">
                  <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium
                    <?= $total > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' ?>">
                    <?= $total ?> kali
                  </span>
                </td>

                <td class="px-4 py-3">
                  <?php if ($total > 0): ?>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">
                      Aktif Meminjam
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                      Belum Pernah
                    </span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>