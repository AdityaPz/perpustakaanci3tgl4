<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman_model extends CI_Model
{
    private $table = 'peminjaman';

    // ── INNER JOIN 3 tabel: peminjaman + anggota + buku ──────
    // SQL setara:
    //   SELECT peminjaman.*, anggota.nama AS nama_anggota,
    //          anggota.no_anggota, buku.judul AS judul_buku
    //   FROM peminjaman
    //   INNER JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    //   INNER JOIN buku    ON peminjaman.id_buku    = buku.id_buku
    //   ORDER BY peminjaman.id_pinjam DESC
    public function get_all_detail()
    {
        $this->db->select('
            peminjaman.*,
            anggota.nama       AS nama_anggota,
            anggota.no_anggota AS no_anggota,
            buku.judul         AS judul_buku
        ');
        $this->db->from($this->table);
        $this->db->join('anggota', 'peminjaman.id_anggota = anggota.id_anggota', 'inner');
        $this->db->join('buku',    'peminjaman.id_buku = buku.id_buku',         'inner');
        $this->db->order_by('peminjaman.id_pinjam', 'DESC');
        return $this->db->get()->result();
    }

    // ── LEFT JOIN: Anggota yang BELUM PERNAH meminjam ────────
    // Konsep: LEFT JOIN mengembalikan SEMUA anggota.
    // Anggota yang tidak ada di tabel peminjaman → kolom pinjam NULL.
    // WHERE id_pinjam IS NULL → hanya yang belum pernah meminjam.
    //
    // SQL setara:
    //   SELECT anggota.*
    //   FROM anggota
    //   LEFT JOIN peminjaman ON anggota.id_anggota = peminjaman.id_anggota
    //   WHERE peminjaman.id_pinjam IS NULL
    public function anggota_belum_pinjam()
    {
        $this->db->select('anggota.*');
        $this->db->from('anggota');
        $this->db->join('peminjaman', 'anggota.id_anggota = peminjaman.id_anggota', 'left');
        $this->db->where('peminjaman.id_pinjam IS NULL', NULL, FALSE);
        return $this->db->get()->result();
    }

    // ── Rekap per anggota: total pinjam (INNER JOIN + COUNT) ─
    public function rekap_per_anggota()
    {
        $this->db->select('anggota.nama, anggota.no_anggota, COUNT(peminjaman.id_pinjam) AS total');
        $this->db->from('anggota');
        $this->db->join('peminjaman', 'anggota.id_anggota = peminjaman.id_anggota', 'left');
        $this->db->group_by('anggota.id_anggota');
        $this->db->order_by('total', 'DESC');
        return $this->db->get()->result();
    }

    // ── Aktif (sedang dipinjam) ───────────────────────────────
    public function get_aktif()
    {
        $this->db->select('peminjaman.*, anggota.nama AS nama_anggota, buku.judul AS judul_buku');
        $this->db->from($this->table);
        $this->db->join('anggota', 'peminjaman.id_anggota = anggota.id_anggota', 'inner');
        $this->db->join('buku',    'peminjaman.id_buku = buku.id_buku',         'inner');
        $this->db->where('peminjaman.status', 'dipinjam');
        return $this->db->get()->result();
    }

    public function insert($data)   { return $this->db->insert($this->table, $data); }
    public function kembalikan($id)
    {
        $data = ['status' => 'dikembalikan', 'tgl_kembali' => date('Y-m-d')];
        $this->db->where('id_pinjam', $id);
        return $this->db->update($this->table, $data);
    }
}