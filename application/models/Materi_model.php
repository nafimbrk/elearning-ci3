<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Materi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'materi';

    public function get_all($kelas_id, $p=null, $k=null) {
        $this->db->select('
            materi.*,
            pertemuan.*,
            kelas.*,
            dosen.nama as nama_dosen,
            dosen.nidn as nidn_dosen,
            materi.id as materi_id,
            mata_kuliah.kode_matkul,
            mata_kuliah.nama_matkul,
            mata_kuliah.semester
        ');
        $this->db->from($this->table);
        $this->db->join('pertemuan', 'pertemuan.id = materi.pertemuan_id', 'left');
        $this->db->join('kelas', 'kelas.id = pertemuan.kelas_id', 'left');
        $this->db->join('dosen', 'dosen.id = kelas.dosen_id', 'left');
        $this->db->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id', 'left');
        $this->db->where('kelas.id', $kelas_id);
        if(isset($k)){
            $this->db->where('kelas.id', $k);
        }
        if(isset($p)){
            $this->db->where('pertemuan.id', $p);
        }
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_pertemuan($kelas_id){
        $this->db->select('pertemuan.*');
        $this->db->from('pertemuan');
        $this->db->where('pertemuan.kelas_id', $kelas_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_by_id($id) {
        $this->db->select('materi.*');
        $this->db->from($this->table);
        $this->db->where('materi.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function insert($data) {
        $valid = $this->db->insert($this->table, $data);
        if($valid)
            return $this->db->insert_id();
        return false;
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    // ✅ Tambahan: Cek apakah pertemuan sudah digunakan
    public function is_pertemuan_used($pertemuan_id) {
        $this->db->from($this->table);
        $this->db->where('pertemuan_id', $pertemuan_id);
        return $this->db->count_all_results() > 0;
    }
}
