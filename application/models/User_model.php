<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table = 'users';

    public function get_all_users() {
        $this->db->select('
            users.*
        ');
        $this->db->from($this->table);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_all_admin() {
        $this->db->select('
            users.*,
            dosen.*
        ');
        $this->db->from($this->table);
        $this->db->join('dosen', 'dosen.user_id = users.id', 'left');
        $this->db->where('users.role', 'user');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_all_mahasiswa() {
        $this->db->select('
            users.*,
            mahasiswa.*
        ');
        $this->db->from($this->table);
        $this->db->join('mahasiswa', 'mahasiswa.user_id = users.id', 'left');
        $this->db->where('users.role', 'mahasiswa');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_all_dosen() {
        $this->db->select('
            users.*,
            dosen.*,
            users.id as user_id
        ');
        $this->db->from($this->table);
        $this->db->join('dosen', 'dosen.user_id = users.id', 'left');
        $this->db->where('users.role', 'dosen');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_user_by_id($id) {
        $this->db->select('
            users.*
        ');
        $this->db->from($this->table);
        $this->db->where('users.id', $id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function get_mahasiswa_by_id($id) {
        $this->db->select('
            users.*,
            mahasiswa.*,
            mahasiswa.id as mahasiswa_id
        ');
        $this->db->from($this->table);
        $this->db->join('mahasiswa', 'mahasiswa.user_id = users.id', 'left');
        $this->db->where('users.id', $id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function get_dosen_by_id($id) {
        $this->db->select('
            users.*,
            dosen.*,
            dosen.id  as dosen_id
        ');
        $this->db->from($this->table);
        $this->db->join('dosen', 'dosen.user_id = users.id', 'left');
        $this->db->where('users.id', $id);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function find_by_username($username){
        $this->db->select('
            users.id,
            users.username,
            users.password,
            users.role,
            dosen.foto as foto_dosen,
            mahasiswa.foto as foto_mahasiswa
        ');
        $this->db->from($this->table);
        $this->db->join('dosen', 'dosen.user_id = users.id', 'left');
        $this->db->join('mahasiswa', 'mahasiswa.user_id = users.id', 'left');
        $this->db->where('users.username', $username);
        $query = $this->db->get();

        return $query->row_array();
    }

    public function insert_user($data) {
        $valid = $this->db->insert($this->table, $data);
        if($valid)
            return $this->db->insert_id();
        return false;
    }

    public function new_mahasiswa($data){
        return $this->db->insert('mahasiswa', $data);
    }

    public function new_dosen($data){
        return $this->db->insert('dosen', $data);
    }

    public function update_user($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function update_dosen($id, $data) {
        return $this->db->where('user_id', $id)->update('dosen', $data);
    }

    public function update_mahasiswa($id, $data) {
        return $this->db->where('user_id', $id)->update('mahasiswa', $data);
    }

    public function delete_user($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
