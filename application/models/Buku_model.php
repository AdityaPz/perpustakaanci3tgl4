<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model
{
    private $table = 'buku';

    // ── INNER JOIN: Buku + Kategori ───────────────────────────
    // Hasilkan kolom extra: nama_kategori dari tabel kategori
    // SQL: SELECT buku.*, kategori.nama_kategori
    //      FROM buku
    //      INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
    public function get_all_with_kategori()
    {
        $this->db->select('buku.*, kategori.nama_kategori');
        $this->db->from($this->table);
        $this->db->join('kategori', 'buku.id_kategori = kategori.id_kategori', 'inner');
        $this->db->order_by('buku.id_buku', 'DESC');
        return $this->db->get()->result();
    }

    // ── Search + INNER JOIN (untuk AJAX) ─────────────────────
    public function search($keyword)
    {
        $this->db->select('buku.*, kategori.nama_kategori');
        $this->db->from($this->table);
        $this->db->join('kategori', 'buku.id_kategori = kategori.id_kategori', 'inner');
        $this->db->group_start(); // buka tanda kurung: WHERE (...
            $this->db->like('buku.judul',         $keyword);
            $this->db->or_like('buku.pengarang',    $keyword);
            $this->db->or_like('kategori.nama_kategori', $keyword);
        $this->db->group_end();   // tutup tanda kurung: ...)
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id_buku', $id)->get($this->table)->row();
    }

    public function insert($data)   { return $this->db->insert($this->table, $data); }
    public function update($id, $data)
    {
        $this->db->where('id_buku', $id);
        return $this->db->update($this->table, $data);
    }
    public function delete($id)
    {
        $this->db->where('id_buku', $id);
        return $this->db->delete($this->table);
    }

    public function kurangi_stock($id_buku, $jumlah = 1)
    {
        $this->db->set('stok', "stok - $jumlah", FALSE);
        $this->db->where('id_buku', $id_buku);
        return $this->db->update($this->table);
    }
}