<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_mahasiswa_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'kelas_mahasiswa';

    public function get_all($kelas_id, $k=null) {
        $this->db->select('
            kelas_mahasiswa.*,
            mahasiswa.*,
            kelas.nama_kelas,
            kelas_mahasiswa.id as kelas_mahasiswa_id,
            mahasiswa.id as mahasiswa_id
        ');
        $this->db->from($this->table);
        $this->db->join('mahasiswa', 'mahasiswa.id = kelas_mahasiswa.mahasiswa_id', 'left');
        $this->db->join('kelas', 'kelas.id = kelas_mahasiswa.kelas_id', 'left');
        $this->db->where('kelas_mahasiswa.kelas_id', $kelas_id);

        if(isset($k)){
            $this->db->where('kelas_mahasiswa.kelas_id', $k);
        }

        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_kelas_id_of_mahasiswa($mahasiswa_id){
        $this->db->select('
            kelas_mahasiswa.kelas_id,
            kelas.nama_kelas
        ');
        $this->db->from($this->table);
        $this->db->join('kelas', 'kelas.id = kelas_mahasiswa.kelas_id', 'left');
        $this->db->where('kelas_mahasiswa.mahasiswa_id', $mahasiswa_id);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_by_id($id) {
        $this->db->select('
            kelas.*
        ');
        $this->db->from($this->table);
        $this->db->where('kelas.id', $id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function get_by_dosen_id($dosen_id){
        $this->db->select('
            kelas.*
        ');
        $this->db->from('kelas');
        $this->db->where('kelas.dosen_id', $dosen_id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function insert($data) {
        $valid = $this->db->insert($this->table, $data);
        if($valid){
            return $this->db->insert_id();
        }
        return false;
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($kelas_id,$mahasiswa_id) {
        return $this->db->where(['kelas_id' => $kelas_id, 'mahasiswa_id' => $mahasiswa_id])
                    ->delete($this->table);
    }
}
