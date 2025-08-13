<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_detail_model extends CI_Model {

    private $table = 'customers';

    public function get_all_customers() {
        return $this->db->get($this->table)->result_array();
    }

    public function get_customer_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function insert_customer($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update_customer($id, $data) {
        return $this->db->where('user_id', $id)->update($this->table, $data);
    }

    public function delete_customer($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
