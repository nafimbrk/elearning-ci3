<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mata_kuliah_model extends CI_Model {

    private $table = 'mata_kuliah';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Mengambil semua data mata kuliah
     * @return array
     */
    public function get_all() {
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Mengambil satu data mata kuliah berdasarkan ID
     * @param int $id
     * @return array|null
     */
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    /**
     * Menambahkan data mata kuliah baru
     * @param array $data
     * @return int|false
     */
    public function insert($data) {
        $valid = $this->db->insert($this->table, $data);
        return $valid ? $this->db->insert_id() : false;
    }

    /**
     * Mengupdate data mata kuliah
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    /**
     * Menghapus data mata kuliah
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
