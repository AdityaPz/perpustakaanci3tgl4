<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// $route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['default_controller'] = 'buku';
$route['404_override']      = '';

// ── BUKU ─────────────────────────────────────────────────────
$route['buku']                   = 'buku/index';
$route['buku/tambah']            = 'buku/tambah';
$route['buku/simpan']            = 'buku/simpan';
$route['buku/edit/(:num)']       = 'buku/edit/$1';
$route['buku/update']            = 'buku/update';
$route['buku/hapus/(:num)']      = 'buku/hapus/$1';
// pakai ajax
//membuat modal form untuk input data denagn ajaxios dan semantic ui
$route['buku/modal_form'] = 'buku/modal_form';
$route['buku/ajax_list'] = 'buku/ajax_simpan';
$route['buku/ajax_search']       = 'buku/ajax_search';

// ── ANGGOTA ──────────────────────────────────────────────────
$route['anggota']                = 'anggota/index';
$route['anggota/tambah']         = 'anggota/tambah';
$route['anggota/simpan']         = 'anggota/simpan';
$route['anggota/edit/(:num)']    = 'anggota/edit/$1';
$route['anggota/update']         = 'anggota/update';
$route['anggota/hapus/(:num)']   = 'anggota/hapus/$1';

// ── KATEGORI ─────────────────────────────────────────────────
$route['kategori']               = 'kategori/index';
$route['kategori/tambah']        = 'kategori/tambah';
$route['kategori/simpan']        = 'kategori/simpan';
$route['kategori/hapus/(:num)']  = 'kategori/hapus/$1';

// ── PEMINJAMAN ───────────────────────────────────────────────
$route['peminjaman']             = 'peminjaman/index';
$route['peminjaman/tambah']      = 'peminjaman/tambah';
$route['peminjaman/simpan']      = 'peminjaman/simpan';
$route['peminjaman/kembalikan/(:num)'] = 'peminjaman/kembalikan/$1';
$route['peminjaman/laporan']     = 'peminjaman/laporan';

// ── REST API ─────────────────────────────────────────────────
$route['api/buku']               = 'api/Perpustakaan_api/buku';
$route['api/anggota']            = 'api/Perpustakaan_api/anggota';
$route['api/peminjaman']         = 'api/Perpustakaan_api/peminjaman';
$route['api/aktif']              = 'api/Perpustakaan_api/aktif';
$route['api/pinjam']             = 'api/Perpustakaan_api/pinjam';