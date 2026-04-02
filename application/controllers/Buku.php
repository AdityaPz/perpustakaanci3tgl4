<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Buku_model', 'Kategori_model']);
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Buku',
            'buku'  => $this->Buku_model->get_all_with_kategori(), // INNER JOIN
            'pesan' => $this->session->flashdata('pesan'),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('buku/index', $data);
        $this->load->view('templates/footer');
    }

    // ── AJAX ENDPOINT: dipanggil oleh jQuery AJAX ─────────────
    // URL: POST /buku/ajax_search
    // Response: HTML fragment (baris tabel)
    public function ajax_search()
    {
        $keyword = $this->input->post('keyword', TRUE);
        $buku    = $this->Buku_model->search($keyword);
        $this->load->view('buku/partial_rows', ['buku' => $buku]);
    }

    //modal form
    public function modal_form()
    {
        $data = [
            'title' => 'Tambah Buku (Modal)',
            'kategori' => $this->Kategori_model->get_dropdown(),
        ];
        $this->load->view('buku/modal_form', $data);
    } 
    // modal form edit
    public function modal_form_edit($id)
    {
        $data = [
            'title'    => 'Edit Buku',
            'buku'     => $this->Buku_model->get_by_id($id),
            'kategori' => $this->Kategori_model->get_dropdown(),
        ];
        if (!$data['buku']) show_404();
       
        $this->load->view('buku/modal_form', $data);
       
    }
    // ajax update dari modal
    public function ajax_update(){
        $id = $this->input->post('id_buku');
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
        if ($this->form_validation->run() === FALSE) {
            $errors = validation_errors();
            echo json_encode(['status' => 'error', 'message' => $errors]);
        } else {
            $this->Buku_model->update($id, [
                'id_kategori'  => $this->input->post('id_kategori',  TRUE),
                'judul'        => $this->input->post('judul',        TRUE),
                'pengarang'    => $this->input->post('pengarang',    TRUE),
                'penerbit'     => $this->input->post('penerbit',     TRUE),
                'stok'         => $this->input->post('stok',         TRUE),
                'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Buku berhasil diperbarui!']);
        }
    }

    //ajax simpan dari modal
    public function ajax_simpan()
    {
        $this->form_validation->set_rules('judul',       'Judul',    'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|numeric');
        $this->form_validation->set_rules('stok',        'Stok',     'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $errors = validation_errors();
            echo json_encode(['status' => 'error', 'message' => $errors]);
        } else {
            $this->Buku_model->insert([
                'id_kategori'  => $this->input->post('id_kategori',  TRUE),
                'judul'        => $this->input->post('judul',        TRUE),
                'pengarang'    => $this->input->post('pengarang',    TRUE),
                'penerbit'     => $this->input->post('penerbit',     TRUE),
                'stok'         => $this->input->post('stok',         TRUE),
                'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Buku berhasil ditambahkan!']);
        }
    }


    public function tambah()
    {
        $data = [
            'title'     => 'Tambah Buku',
            'kategori'  => $this->Kategori_model->get_dropdown(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('buku/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->form_validation->set_rules('judul',       'Judul',    'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|numeric');
        $this->form_validation->set_rules('stok',        'Stok',     'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
        } else {
            $this->Buku_model->insert([
                'id_kategori'  => $this->input->post('id_kategori',  TRUE),
                'judul'        => $this->input->post('judul',        TRUE),
                'pengarang'    => $this->input->post('pengarang',    TRUE),
                'penerbit'     => $this->input->post('penerbit',     TRUE),
                'stok'         => $this->input->post('stok',         TRUE),
                'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            ]);
            $this->session->set_flashdata('pesan', 'Buku berhasil ditambahkan!');
            redirect(base_url('buku'));
        }
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Buku',
            'buku'     => $this->Buku_model->get_by_id($id),
            'kategori' => $this->Kategori_model->get_dropdown(),
        ];
        if (!$data['buku']) show_404();
        $this->load->view('templates/header', $data);
        $this->load->view('buku/form', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id = $this->input->post('id_buku');
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
        } else {
            $this->Buku_model->update($id, [
                'id_kategori'  => $this->input->post('id_kategori',  TRUE),
                'judul'        => $this->input->post('judul',        TRUE),
                'pengarang'    => $this->input->post('pengarang',    TRUE),
                'penerbit'     => $this->input->post('penerbit',     TRUE),
                'stok'         => $this->input->post('stok',         TRUE),
                'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            ]);
            $this->session->set_flashdata('pesan', 'Buku berhasil diperbarui!');
            redirect(base_url('buku'));
        }
    }

    public function hapus($id)
    {
        $this->Buku_model->delete($id);
        $this->session->set_flashdata('pesan', 'Buku berhasil dihapus!');
        redirect(base_url('buku'));
    }
}