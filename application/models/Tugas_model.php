<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tugas_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'tugas';

    public function get_all($kelas_id, $p=null, $k=null) {
        $this->db->select('
            tugas.*,
            pertemuan.*,
            kelas.*,
            dosen.nama as nama_dosen,
            dosen.nidn as nidn_dosen,
            tugas.id as tugas_id,
            mata_kuliah.nama_matkul,
            mata_kuliah.kode_matkul,
            mata_kuliah.semester
        ');
        $this->db->from($this->table);
        $this->db->join('pertemuan', 'pertemuan.id = tugas.pertemuan_id', 'left');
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
        $this->db->select('
            pertemuan.*
        ');
        $this->db->from('pertemuan');
        $this->db->where('pertemuan.kelas_id', $kelas_id);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_by_id($id) {
        $this->db->select('
            tugas.*
        ');
        $this->db->from($this->table);
        $this->db->where('tugas.id', $id);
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
    public function get_all_pertemuan_ids() {
        return $this->db->select('pertemuan_id')->get('tugas')->result_array();
    }
    
}
