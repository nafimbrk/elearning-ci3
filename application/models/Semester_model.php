<?php
class Semester_model extends CI_Model {
    public function get_all() {
        return $this->db->get('semester')->result_array();
    }

    public function insert($data) {
        return $this->db->insert('semester', $data);
    }

    public function delete($id) {
        return $this->db->delete('semester', ['id' => $id]);
    }
}
