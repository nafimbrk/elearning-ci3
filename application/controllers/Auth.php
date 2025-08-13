<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {
	public function __construct()
  {
    parent::__construct();
 		$this->load->model('User_model');
 		$this->load->model('Customer_detail_model');
 		$this->load->model('Settings_model');
  }
  public function pw_hash(){
  	$text = $this->input->get('text');
  	echo password_hash($text,PASSWORD_DEFAULT);
  }
	public function login(){
		// if($this->user){
		// 	redirect($this->user['role']);
		// }
		if($this->user){
    if($this->user['role'] == 'prodi'){
        redirect('prodi'); // ke dashboard prodi
    } else {
        redirect($this->user['role']);
    }
}
		if($this->input->method() === 'post'){
			$data = $this->input->post();
			$user = $this->User_model->find_by_username($data['username']);
			if($user){
				// if(password_verify($data['password'],$user['password'])){
				// 	$this->session->set_userdata('user',['username'=>$user['username'],'user_id'=>$user['id'],'role'=>$user['role'],'full_name'=>null,'foto'=>$user['foto_dosen'] ?? $user['foto_mahasiswa']]);
				// 	$this->session->set_flashdata('success','Login berhasil!');
				// 	redirect('/');
				// }else{
				// 	$this->session->set_flashdata('error','Password tidak valid!');
				// 	redirect('login');	
				// }
				if (password_verify($data['password'], $user['password'])) {
    $this->session->set_userdata('user', [
        'username'  => $user['username'],
        'user_id'   => $user['id'],
        'role'      => $user['role'],
        'full_name' => null,
        'foto'      => $user['foto_dosen'] ?? $user['foto_mahasiswa']
    ]);
    $this->session->set_flashdata('success', 'Login berhasil!');

    // Redirect berdasarkan role
    switch ($user['role']) {
        case 'admin':
            redirect('admin');
            break;
        case 'dosen':
            redirect('dosen');
            break;
        case 'mahasiswa':
            redirect('mahasiswa');
            break;
        case 'prodi': // role baru
            redirect('prodi');
            break;
        default:
            redirect('/');
    }
} else {
    $this->session->set_flashdata('error', 'Password tidak valid!');
    redirect('login');
}

			}else{
				$this->session->set_flashdata('error','Akun tidak ditemukan!');
				redirect('login');
			}
		}
		$setting_data = $this->Settings_model->get_by_id(1);
		return $this->load->view('pages/auth/login',['setting_data'=>$setting_data]);
	}
	public function register(){
		if($this->input->method() === 'post'){
			$data = $this->input->post();
			
			$user_id = $this->User_model->insert_user([
				'username' => $data['username'],
				'password' => password_hash($data['password'],PASSWORD_DEFAULT),
				'role'=>$data['role']
			]);

			if($data['role'] !== 'admin'){
				// save the customer detail data, if in condition
				$this->Customer_detail_model->insert_customer([
					'user_id'=>$user_id,
					'nama_lengkap'=>$data['full_name'],
					'telepon'=>$data['phone'],
					'alamat'=>$data['address']
				]);
			}

			$this->session->set_flashdata('success','Pendaftaran berhasil, silahkan login!');
			redirect('login');

		}else{
			$user_role = $this->input->get('role') ?? 'user';
			if(!isset($this->user) || $this->user['role'] !== 'admin'){
				$user_role = 'user';
			}
			$setting_data = $this->Settings_model->get_by_id(1);
			$this->load->view('pages/auth/register',[
				'user_role' => $user_role,'setting_data'=>$setting_data
			]);
		}
	}
	public function logout(){
		$this->session->sess_destroy();
		redirect('login');
	}
}
