<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Anggota_model extends CI_Model
{
    private $table = 'anggota';
    public function get_all()  { return $this->db->order_by('id_anggota','DESC')->get($this->table)->result(); }
    public function get_by_id($id) { return $this->db->where('id_anggota',$id)->get($this->table)->row(); }
    public function get_dropdown() { return $this->db->select('id_anggota, CONCAT(no_anggota," - ",nama) AS label')->get($this->table)->result(); }
    public function insert($d)   { return $this->db->insert($this->table, $d); }
    public function update($id,$d){ $this->db->where('id_anggota',$id); return $this->db->update($this->table,$d); }
    public function delete($id)  { $this->db->where('id_anggota',$id); return $this->db->delete($this->table); }
}

