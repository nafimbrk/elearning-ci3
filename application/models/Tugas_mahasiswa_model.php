<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tugas_mahasiswa_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'tugas_mahasiswa';

    public function get_all($tugas_id) {
        $this->db->select('
            tugas_mahasiswa.*,
            tugas.*,
            mahasiswa.*,
            tugas_mahasiswa.id as tugas_mahasiswa_id,
            tugas.id as tugas_id,
            mahasiswa.id as mahasiswa_id,
            pertemuan.pertemuan_ke as pertemuan_ke,
        ');
        $this->db->from($this->table);
        $this->db->join('tugas', 'tugas.id = tugas_mahasiswa.tugas_id', 'left');
        $this->db->join('mahasiswa', 'mahasiswa.id = tugas_mahasiswa.mahasiswa_id', 'left');
        $this->db->join('pertemuan', 'pertemuan.id = tugas.pertemuan_id', 'left');
        $this->db->where('tugas.id', $tugas_id);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_penilaian_by_id_kelas_id_mahasiswa($tugas_id, $mahasiswa_id){
        $this->db->select('
            tugas_mahasiswa.*
        ');
        $this->db->from($this->table);
        $this->db->where('tugas_mahasiswa.tugas_id', $tugas_id);
        $this->db->where('tugas_mahasiswa.mahasiswa_id', $mahasiswa_id);
        $query = $this->db->get();

        return $query->row_array();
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
            tugas_mahasiswa.*
        ');
        $this->db->from($this->table);
        $this->db->where('tugas_mahasiswa.id', $id);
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

    public function delete($tugas_id,$mahasiswa_id) {
        return $this->db->where(['tugas_id' => $tugas_id, 'mahasiswa_id'=>$mahasiswa_id])->delete($this->table);
    }
}
