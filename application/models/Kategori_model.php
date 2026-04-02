<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ── Kategori_model.php (sama polanya) ──────────────────────
class Kategori_model extends CI_Model
{
    private $table = 'kategori';
    public function get_all()     { return $this->db->get($this->table)->result(); }
    public function get_dropdown(){ return $this->db->select('id_kategori, nama_kategori')->get($this->table)->result(); }
    public function insert($d)    { return $this->db->insert($this->table,$d); }
    public function update($id,$d){ $this->db->where('id_kategori',$id);return $this->db->update($this->table,$d); }
    public function delete($id)   { $this->db->where('id_kategori',$id);return $this->db->delete($this->table); }
}