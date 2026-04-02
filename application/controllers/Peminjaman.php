<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Peminjaman_model', 'Anggota_model', 'Buku_model']);
    }

    public function index()
    {
        $data = [
            'title'      => 'Data Peminjaman',
            'peminjaman' => $this->Peminjaman_model->get_all_detail(), // INNER JOIN 3 tabel
            'pesan'      => $this->session->flashdata('pesan'),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('peminjaman/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data = [
            'title'    => 'Tambah Peminjaman',
            'anggota'  => $this->Anggota_model->get_dropdown(),
            'buku'     => $this->Buku_model->get_all_with_kategori(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('peminjaman/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->form_validation->set_rules('id_anggota', 'Anggota',     'required|numeric');
        $this->form_validation->set_rules('id_buku',    'Buku',        'required|numeric');
        $this->form_validation->set_rules('tgl_pinjam', 'Tgl Pinjam', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
        } else {
            $this->Peminjaman_model->insert([
                'id_anggota'  => $this->input->post('id_anggota', TRUE),
                'id_buku'     => $this->input->post('id_buku',    TRUE),
                'tgl_pinjam'  => $this->input->post('tgl_pinjam', TRUE),
                'status'      => 'dipinjam',
            ]);
            $this->session->set_flashdata('pesan', 'Peminjaman berhasil dicatat!');
            redirect(base_url('peminjaman'));
        }
    }

    public function kembalikan($id)
    {
        $this->Peminjaman_model->kembalikan($id);
        $this->session->set_flashdata('pesan', 'Buku berhasil dikembalikan!');
        redirect(base_url('peminjaman'));
    }

    public function laporan()
    {
        $data = [
            'title'           => 'Laporan Perpustakaan',
            'belum_pinjam'    => $this->Peminjaman_model->anggota_belum_pinjam(), // LEFT JOIN
            'rekap_anggota'   => $this->Peminjaman_model->rekap_per_anggota(),    // LEFT JOIN + COUNT
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('peminjaman/laporan', $data);
        $this->load->view('templates/footer');
    }
}