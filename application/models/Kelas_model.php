<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'kelas';

    public function get_all() {
        $this->db->select('
            kelas.*,
            mata_kuliah.nama_matkul as mata_kuliah,
            mata_kuliah.semester as semester,
            mata_kuliah.sks as jumlah_sks,
            dosen.nama as dosen,
            kelas.id as kelas_id
        ');
        $this->db->from($this->table);
        $this->db->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id', 'left');
        $this->db->join('dosen', 'dosen.id = kelas.dosen_id', 'left');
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

        return $query->result_array();
    }

    public function get_by_mahasiswa_id($mahasiswa_id){
        $this->db->select('
            kelas.*
        ');
        $this->db->from('kelas');
        $this->db->where('kelas.dosen_id', $mahasiswa_id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function insert($data) {
        $valid = $this->db->insert($this->table, $data);
        if($valid){
            $id = $this->db->insert_id();
            $this->db->query("CALL GeneratePertemuanByKelas(".$id.")");
            return $id;
        }
        return false;
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

	public function get_all_by_dosen($dosen_id)
{
    $this->db->select('
        kelas.id AS kelas_id,
        kelas.nama_kelas,
        mata_kuliah.nama_matkul,
        mata_kuliah.semester,
        kelas.tahun_ajaran,
        mata_kuliah.sks
    ');
    $this->db->from('kelas');
    $this->db->join('mata_kuliah', 'kelas.mata_kuliah_id = mata_kuliah.id');
    $this->db->where('kelas.dosen_id', $dosen_id);

    $query = $this->db->get();

    return $query->result_array();
}





public function get_mahasiswa_by_kelas($kelas_id)
{
    // Query sederhana seperti manual query
    $sql = "SELECT m.*, km.kelas_id 
            FROM mahasiswa m 
            JOIN kelas_mahasiswa km ON (km.mahasiswa_id = m.id) 
            WHERE km.kelas_id = ?";
    
    return $this->db->query($sql, [$kelas_id])->result_array();
}

// Method baru untuk mengambil data kelas
public function get_kelas_by_id($kelas_id)
{
    $this->db->select('
        kelas.id AS kelas_id,
        kelas.nama_kelas,
        mata_kuliah.nama_matkul,
        mata_kuliah.semester,
        kelas.tahun_ajaran,
        mata_kuliah.sks
    ');
    $this->db->from('kelas');
    $this->db->join('mata_kuliah', 'kelas.mata_kuliah_id = mata_kuliah.id');
    $this->db->where('kelas.id', $kelas_id);

    $query = $this->db->get();
    
    // Perbaikan error handling
    if ($this->db->error()['code'] !== 0) {
        $error = $this->db->error();
        log_message('error', 'Database Error in get_kelas_by_id - Code: ' . $error['code']);
        log_message('error', 'Database Error in get_kelas_by_id - Message: ' . $error['message']);
        return array();
    }

    return $query->row_array();
}




}
