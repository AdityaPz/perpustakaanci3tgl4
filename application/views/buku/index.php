<?php
// filepath: c:\laragon\www\perpustakaanci3\application\views\buku\index.php
// ...existing code...
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<?php if (!empty($pesan)): ?>
  <div class="ui positive message">
    <?= $pesan ?>
  </div>
<?php endif; ?>

<div class="ui grid middle aligned" style="margin-bottom:14px">
  <div class="ten wide column">
    <h2 class="ui header" style="margin:0">Daftar Buku</h2>
    <div class="sub header">Cari judul / pengarang / kategori (AJAX).</div>
  </div>

  <div class="six wide column right aligned">
    <a href="<?= site_url('peminjaman/laporan') ?>" class="ui green button">
      <i class="file alternate outline icon"></i>
      Laporan Peminjaman
    </a>

    <button type="button" id="btnTambahBuku" class="ui primary button">
      <i class="plus icon"></i>
      Tambah Buku
    </button>
  </div>
</div>

<div class="ui form" style="margin-bottom:14px">
  <div class="field">
    <label>Pencarian</label>
    <div class="ui icon input fluid">
      <input type="text" id="searchBuku" placeholder="Cari judul / pengarang / kategori...">
      <i class="search icon"></i>
    </div>
  </div>
</div>

<table class="ui celled table">
  <thead>
    <tr>
      <th style="width:70px">No</th>
      <th>Judul</th>
      <th>Pengarang</th>
      <th style="width:180px">Kategori</th>
      <th style="width:110px">Stok</th>
      <th style="width:170px">Aksi</th>
    </tr>
  </thead>

  <tbody id="tabelBuku">
    <?php $this->load->view('buku/partial_rows', ['buku' => $buku]); ?>
  </tbody>
</table>

<!-- Modal Semantic UI -->
<div class="ui modal" id="modalBuku">
  <div class="header">Tambah Buku</div>
  <div class="content" id="modalBukuContent">
    <div class="ui active inline loader"></div> Memuat form...
  </div>
</div>

<script>
$(function () {
  // ===== AJAX Search =====
  let xhr = null;

  $('#searchBuku').on('keyup', function () {
    const keyword = $(this).val();

    if (xhr) xhr.abort();

    xhr = $.ajax({
      url: '<?= site_url("buku/ajax_search") ?>', // pakai site_url agar aman untuk index.php
      type: 'POST',
      data: { keyword: keyword },
      success: function (response) {
        $('#tabelBuku').html(response);
      },
      error: function (jqXHR, textStatus) {
        if (textStatus === 'abort') return;

        $('#tabelBuku').html(
          '<tr><td colspan="6" class="center aligned">Search gagal. Cek Network.</td></tr>'
        );
        console.log(jqXHR.responseText);
      }
    });
  });

  // ===== Modal Tambah Buku =====
  $('#btnTambahBuku').on('click', function () {
    $('#modalBuku')
      .modal({ closable: true })
      .modal('show');

    $('#modalBukuContent').html('<div class="ui active inline loader"></div> Memuat form...');

    $.get('<?= site_url("buku/modal_form") ?>', function (html) {
      $('#modalBukuContent').html(html);

      // bind submit form di dalam modal
      bindModalForm();
    }).fail(function () {
      $('#modalBukuContent').html('<div class="ui negative message">Gagal memuat form.</div>');
    });
  });

  function bindModalForm() {
    // aktifkan komponen semantic jika ada
    $('#modalBukuContent .ui.dropdown').dropdown();

    $('#formBukuModal').off('submit').on('submit', function (e) {
      e.preventDefault();

      $('#modalError').hide().html('');
      $('#btnModalSave').addClass('loading').prop('disabled', true);

      $.ajax({
        url: '<?= site_url("buku/ajax_simpan") ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json'
      }).done(function (res) {
        if (!res.status) {
          $('#modalError').html(res.message || 'Validasi gagal').show();
          return;
        }

        $('#modalBuku').modal('hide');

        // refresh table without reload
        $.post('<?= site_url("buku/ajax_search") ?>', { keyword: '' }, function (html) {
          $('#tabelBuku').html(html);
        });
      }).fail(function () {
        $('#modalError').html('Terjadi kesalahan saat menyimpan.').show();
      }).always(function () {
        $('#btnModalSave').removeClass('loading').prop('disabled', false);
      });
    });
  }

  //modal edit buku
  $(function () {
  function openModal(url, headerText) {
    $('#modalBuku .header').text(headerText || 'Form Buku');
    $('#modalBuku').modal({ closable:true }).modal('show');
    $('#modalBukuContent').html('<div class="ui active inline loader"></div> Memuat form...');

    $.get(url, function (html) {
      $('#modalBukuContent').html(html);
      bindModal();
    }).fail(function () {
      $('#modalBukuContent').html('<div class="ui negative message">Gagal memuat form.</div>');
    });
  }

  $('#btnTambahBuku').on('click', function () {
    openModal('<?= site_url("buku/modal_form") ?>', 'Tambah Buku');
  });

  // edit: delegation karena tbody direplace oleh ajax_search
  $(document).on('click', '.btnEditBuku', function () {
    const id = $(this).data('id');
    openModal('<?= site_url("buku/modal_form_edit") ?>/' + id, 'Edit Buku');
  });

  function bindModal() {
    $('#modalBukuContent .ui.dropdown').dropdown();

    $('#btnModalClose').off('click').on('click', function () {
      $('#modalBuku').modal('hide');
    });

    $('#formBukuModal').off('submit').on('submit', function (e) {
      e.preventDefault();

      const hasId = $(this).find('input[name="id_buku"]').length > 0;
      const url = hasId
        ? '<?= site_url("buku/ajax_update") ?>'
        : '<?= site_url("buku/ajax_simpan") ?>';

      $('#modalError').hide().html('');
      $('#btnModalSave').addClass('loading').prop('disabled', true);

      $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json'
      }).done(function (res) {
        // res.status di controller kamu berupa string: 'success' / 'error'
        if (res.status !== 'success') {
          $('#modalError').html(res.message || 'Gagal.').show();
          return;
        }

        $('#modalBuku').modal('hide');

        // refresh tbody tanpa reload
        $.post('<?= site_url("buku/ajax_search") ?>', { keyword: $('#searchBuku').val() }, function (html) {
          $('#tabelBuku').html(html);
        });
      }).fail(function () {
        $('#modalError').html('Terjadi kesalahan AJAX.').show();
      }).always(function () {
        $('#btnModalSave').removeClass('loading').prop('disabled', false);
      });
    });
  }
});
});
</script>