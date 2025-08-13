<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Settings_model');
		$this->load->model('Info_model');
	}
	public function index() {
		if ($this->user) {
			return redirect('/' . $this->user['role']);
		}
	
		$setting_data = $this->Settings_model->get_by_id(1);
		$info_list = $this->Info_model->get_all(); // Opsional, jika ingin menampilkan info
	
		$this->load->view('pages/home', [
			'setting_data' => $setting_data,
			'info_list' => $info_list
		]);
	}
	
	public function upload_image_froala() {
      $config['upload_path']   = './assets/uploads/';
	    $config['allowed_types'] = '*';
	    $config['max_size']      = 102400;
	    $config['file_name']     = uniqid();

	    $this->upload->initialize($config);

	    if (!$this->upload->do_upload('image')) {
          http_response_code(500);
          echo json_encode(['error' => $this->upload->display_errors()]);
      } else {
          $data = $this->upload->data();
          echo json_encode([
              'link' => base_url($target_path . 'assets/uploads/' . $data['file_name'])
          ]);
      }
    }
}
