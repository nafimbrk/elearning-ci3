<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Settings_model');
		$this->load->model('Info_model');
		$this->load->model('User_model');
		$this->load->model('Kelas_model');
		$this->load->model('Mata_kuliah_model');
		$this->load->model('Kelas_mahasiswa_model');

		$this->load->model('Materi_model');
		$this->load->model('Tugas_model');
		$this->load->model('Tugas_mahasiswa_model');
	}
	public function index(){
    $dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
    $kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
    $materi = [];
    $tugas = [];
    $mahasiswa = [];
    
    foreach($kelas as $item){
        $materi = array_merge($materi,$this->Materi_model->get_all($item['id']));
        $tugas = array_merge($tugas,$this->Tugas_model->get_all($item['id']));
        $mahasiswa = array_merge($mahasiswa,$this->Kelas_mahasiswa_model->get_all($item['id']));
    }
    
    $this->load->view('boots-admin',[
        'pages'=>'dosen/dashboard',
        'active'=>'dashboard',
        'nav_'=>'dosen',
        'settings'=>$this->Settings_model->get_by_id(1),
        'pages_data' => [
            'kelas'=>count($kelas),        // Tambahan: Total kelas yang diampu
            'mahasiswa'=>count($mahasiswa),
            'materi'=>count($materi),
            'tugas'=>count($tugas),
        ]
    ]);
}
	public function mahasiswa(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	

		$k = $_GET['k'] ?? null; // pertemuan id
		$p = $_GET['p'] ?? null; // pertemuan id
		$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
		$kelas_dosen = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);

		$mahasiswa = [];
		foreach($kelas_dosen as $item){
			$mahasiswa = array_merge($mahasiswa, $this->Kelas_mahasiswa_model->get_all($item['id'], $k));
		}

		$this->load->view('boots-admin',[
			'pages'=>'dosen/mahasiswa/index',
			'active'=>'mahasiswa','settings'=>$this->Settings_model->get_by_id(1),
			'nav_'=>'dosen',
			'pages_data' => [
				'mahasiswa' => $mahasiswa,
				'kelas_dosen' => $kelas_dosen
			]
		]);
	}
	public function materi(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	
		$param = $_GET['t'] ?? null;
		if($param){
	
			// ✅ ADD
			if($param === 'add'){
				if($this->input->method() === 'post'){
					$data = $this->input->post();
	
					// Validasi pertemuan
					if($this->Materi_model->is_pertemuan_used($data['pertemuan_id'])){
						$this->session->set_flashdata('error','Pertemuan ini sudah memiliki materi, silakan pilih pertemuan lain.');
						return redirect('dosen/materi?t=add');
					}
	
					$data_to_add = [
						'judul' => $data['judul'],
						'deskripsi' => $data['deskripsi'],
						'pertemuan_id' =>$data['pertemuan_id']
					];
					$file_name = $this->upload_about_banner();
					if($file_name)
						$data_to_add['file'] = $file_name;
	
					$this->Materi_model->insert($data_to_add);
					$this->session->set_flashdata('success','Data berhasil ditambahkan!');
					return redirect('dosen/materi');
				}
	
				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
	
				$pertemuan = [];
				foreach($kelas as $item){
					$items = $this->Materi_model->get_pertemuan($item['id']);
					$items = array_filter($items, function($p){
						return !$this->Materi_model->is_pertemuan_used($p['id']);
					});
					$pertemuan = array_merge($pertemuan, $items);
				}
	
				$this->load->view('boots-admin',[
					'pages'=>'dosen/materi/add',
					'active'=>'materi','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data'=>[
						'pertemuan'=>$pertemuan,
						'kelas'=>$kelas
					]
				]);
			}
	
			// ✅ EDIT
			else if($param === 'edit'){
				$id = $_GET['id'];
				if($this->input->method() === 'post'){
					$data = $this->input->post();
	
					$materi_lama = $this->Materi_model->get_by_id($id);
					if($materi_lama['pertemuan_id'] != $data['pertemuan_id']){
						if($this->Materi_model->is_pertemuan_used($data['pertemuan_id'])){
							$this->session->set_flashdata('error','Pertemuan ini sudah memiliki materi, silakan pilih pertemuan lain.');
							return redirect('dosen/materi?t=edit&id='.$id);
						}
					}
	
					$data_to_update = [
						'judul'=>$data['judul'],
						'deskripsi'=>$data['deskripsi'],
						'pertemuan_id'=>$data['pertemuan_id']
					];
					$file_name = $this->upload_about_banner();
					if($file_name)
						$data_to_update['file'] = $file_name;
	
					$this->Materi_model->update($id,$data_to_update);
					$this->session->set_flashdata('success','Data berhasil diupdate!');
					return redirect('dosen/materi');
				}
	
				$materi = $this->Materi_model->get_by_id($id);
				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
	
				$pertemuan = [];
				foreach($kelas as $item){
					$pertemuan = array_merge($pertemuan, $this->Materi_model->get_pertemuan($item['id']));
				}
	
				$this->load->view('boots-admin',[
					'pages'=>'dosen/materi/edit',
					'active'=>'materi','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data' => [
						'materi' => $materi,
						'pertemuan'=> $pertemuan,
						'kelas'=>$kelas
					]
				]);
			}
	
			// ✅ DELETE
			else if($param === 'delete'){
				$id = $_GET['id'];
				$this->Materi_model->delete($id);
				$this->session->set_flashdata('success','Data berhasil dihapus!');
				return redirect('dosen/materi');
			}
		}
		// ✅ INDEX
		else{
			$k = $_GET['k'] ?? null;
			$p = $_GET['p'] ?? null;
			$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
			$kelas_dosen = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
	
			$pertemuan = [];
			$materi = [];
			foreach($kelas_dosen as $item){
				$kelas = $this->Kelas_model->get_by_id($item['id']);
				if($k){
					if($k === $kelas['id']){
						$pertemuan = array_merge($pertemuan, $this->Materi_model->get_pertemuan($kelas['id']));
					}
				}else{
					$pertemuan = array_merge($pertemuan, $this->Materi_model->get_pertemuan($item['id']));
				}
				$materi = array_merge($materi, $this->Materi_model->get_all($kelas['id'], $p, $k));
			}
	
			$this->load->view('boots-admin',[
				'pages'=>'dosen/materi/index',
				'active'=>'materi','settings'=>$this->Settings_model->get_by_id(1),
				'nav_'=>'dosen',
				'pages_data' => [
					'materi' => $materi,
					'pertemuan' => $pertemuan,
					'kelas_dosen' => $kelas_dosen
				]
			]);
		}
	}
	
	public function tugas(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	
		$param = $_GET['t'] ?? null;
		if($param){
			if($param === 'add'){
				if($this->input->method() === 'post'){
					$data = $this->input->post();
					// tambah data user
					$data_to_add = [
						'judul' => $data['judul'],
						'deskripsi' => $data['deskripsi'],
						'pertemuan_id' =>$data['pertemuan_id'],
						'minimal_pengerjaan' =>$data['minimal_pengerjaan'],
						'deadline' =>$data['deadline']
					];
					$file_name = $this->upload_about_banner();
					if($file_name)
						$data_to_add['file'] = $file_name;

					$this->Tugas_model->insert($data_to_add);
					
					$this->session->set_flashdata('success','Data berhasil ditambahkan!');
					return redirect('dosen/tugas');
				}

				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
				
				$pertemuan = [];
				
				foreach($kelas as $item){
					$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($item['id']));
				}
				$pertemuan = [];

foreach($kelas as $item){
    $pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($item['id']));
}

// Ambil semua ID pertemuan yang sudah dipakai untuk tugas
$used_pertemuan_ids = array_column($this->Tugas_model->get_all_pertemuan_ids(), 'pertemuan_id');

// Tandai pertemuan yang sudah digunakan
foreach ($pertemuan as &$p) {
    $p['sudah_dipakai'] = in_array($p['id'], $used_pertemuan_ids) ? true : false;
}
unset($p);

				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/tugas/add',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data'=>[
						'pertemuan'=>$pertemuan,
						'kelas'=>$kelas
					]
				]);
			}else if($param === 'edit'){
				$id = $_GET['id'];
				if($this->input->method() === 'post'){
					$data = $this->input->post();
					$data_to_update = [
						'judul'=>$data['judul'],
						'deskripsi'=>$data['deskripsi'],
						'pertemuan_id'=>$data['pertemuan_id'],
						'minimal_pengerjaan' =>$data['minimal_pengerjaan'],
						'deadline' =>$data['deadline']
					];
					$file_name = $this->upload_about_banner();
					if($file_name)
						$data_to_update['file'] = $file_name;
					$this->Tugas_model->update($id,$data_to_update);
					$this->session->set_flashdata('success','Data berhasil diupdate!');
					return redirect('dosen/tugas');
				}
				$tugas = $this->Tugas_model->get_by_id($id);
				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
				
				$pertemuan = [];
				
				foreach($kelas as $item){
					$pertemuan = array_merge($pertemuan, $this->Materi_model->get_pertemuan($item['id']));
				}
				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/tugas/edit',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data' => [
						'tugas' => $tugas,
						'pertemuan'=> $pertemuan,
						'kelas'=>$kelas
					]
				]);
			}else if($param === 'delete'){
				$id = $_GET['id'];
				$this->Tugas_model->delete($id);
				$this->session->set_flashdata('success','Data berhasil dihapus!');
					return redirect('dosen/tugas');
			}
		}else{
			// trapting the filter

			$k = $_GET['k'] ?? null; // pertemuan id
			$p = $_GET['p'] ?? null; // pertemuan id
			$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
			$kelas_dosen = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);

			$pertemuan = [];
			$tugas = [];
			foreach($kelas_dosen as $item){
				$kelas = $this->Kelas_model->get_by_id($item['id']);
				if($k){
					if($k === $kelas['id']){
						$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
					}
				}else{
					$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($item['id']));
				}
				$tugas = array_merge($tugas, $this->Tugas_model->get_all($kelas['id'], $p, $k));
			}

			$this->load->view('boots-admin',[
				'pages'=>'dosen/tugas/index',
				'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
				'nav_'=>'dosen',
				'pages_data' => [
					'tugas' => $tugas,
					'pertemuan' => $pertemuan,
					'kelas_dosen' => $kelas_dosen
				]
			]);
		}
	}
	public function penilaian(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	
		$param = $_GET['t'] ?? null;
		if($param){
			if($param === 'add'){
				if($this->input->method() === 'post'){
					$data = $this->input->post();
					// tambah data user
					$data_to_add = [
						'judul' => $data['judul'],
						'deskripsi' => $data['deskripsi'],
						'pertemuan_id' =>$data['pertemuan_id'],
						'minimal_pengerjaan' =>$data['minimal_pengerjaan'],
						'deadline' =>$data['deadline']
					];

					$this->Tugas_model->insert($data_to_add);
					
					$this->session->set_flashdata('success','Data berhasil ditambahkan!');
					return redirect('dosen/tugas');
				}
				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
				$pertemuan = $this->Tugas_model->get_pertemuan($kelas['id']);
				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/tugas/add',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data'=>[
						'pertemuan'=>$pertemuan
					]
				]);
			}else if($param === 'edit'){
				$id = $_GET['id'];
				if($this->input->method() === 'post'){
					$data = $this->input->post();
					$data_to_update = [
						'judul'=>$data['judul'],
						'deskripsi'=>$data['deskripsi'],
						'pertemuan_id'=>$data['pertemuan_id'],
						'minimal_pengerjaan' =>$data['minimal_pengerjaan'],
						'deadline' =>$data['deadline']
					];
					$this->Tugas_model->update($id,$data_to_update);
					$this->session->set_flashdata('success','Data berhasil diupdate!');
					return redirect('dosen/tugas');
				}
				$tugas = $this->Tugas_model->get_by_id($id);
				$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
				$kelas = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);
				$pertemuan = $this->Tugas_model->get_pertemuan($kelas['id']);
				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/tugas/edit',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data' => [
						'tugas' => $tugas,
						'pertemuan'=> $pertemuan
					]
				]);
			}else if($param === 'delete'){
				$id = $_GET['id'];
				$this->Tugas_model->delete($id);
				$this->session->set_flashdata('success','Data berhasil dihapus!');
					return redirect('dosen/tugas');
			}else if($param === 'submit'){
				$id = $_GET['id'];

				$nama_tugas = $this->Tugas_model->get_by_id($id)['judul'];
				$tugas = $this->Tugas_mahasiswa_model->get_all($id);
				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/penilaian/submit/index',
					'active'=>'penilaian','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data' => [
						'tugas' => $tugas,
						'nama_tugas' => $nama_tugas
					]
				]);
			}else if($param === 'submit-nilai'){
				$id = $_GET['id'];
				$id_tugas = $_GET['id-tugas'];

				if($this->input->method() === 'post'){
					$data = $this->input->post();
					$data_to_update = [
						'nilai'=>$data['nilai']
					];
					$this->Tugas_mahasiswa_model->update($id_tugas,$data_to_update);
					$this->session->set_flashdata('success','Data berhasil diupdate!');
					return redirect('dosen/penilaian?t=submit&id='.$id);
				}


				$tugas = $this->Tugas_mahasiswa_model->get_by_id($id_tugas);
				
				$this->load->view('boots-admin',[
					'pages'=>'dosen/penilaian/submit/detail',
					'active'=>'penilaian','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'dosen',
					'pages_data' => [
						'tugas' => $tugas,
						'nama_tugas' => $nama_tugas
					]
				]);
			}
		}else{
			// trapting the filter
			$k = $_GET['k'] ?? null; // pertemuan id
			$p = $_GET['p'] ?? null; // pertemuan id
			$dosen = $this->User_model->get_dosen_by_id($this->user['user_id']);
			$kelas_dosen = $this->Kelas_model->get_by_dosen_id($dosen['dosen_id']);

			$pertemuan = [];
			$tugas = [];
			foreach($kelas_dosen as $item){
				$kelas = $this->Kelas_model->get_by_id($item['id']);
				if($k){
					if($k === $kelas['id']){
						$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
					}
				}else{
					$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($item['id']));
				}
				$tugas = array_merge($tugas, $this->Tugas_model->get_all($kelas['id'], $p, $k));
			}

			$this->load->view('boots-admin',[
				'pages'=>'dosen/penilaian/index',
				'active'=>'penilaian','settings'=>$this->Settings_model->get_by_id(1),
				'nav_'=>'dosen',
				'pages_data' => [
					'tugas' => $tugas,
					'pertemuan' => $pertemuan,
					'kelas_dosen' => $kelas_dosen
				]
			]);
		}
	}
	public function upload_about_banner(){
		$config['upload_path']   = './assets/uploads/';
	    $config['allowed_types'] = '*';
	    $config['max_size']      = 102400;
	    $config['file_name']     = uniqid();

	    $this->upload->initialize($config);

	    if ($this->upload->do_upload('banner')) {
	        $file_data = $this->upload->data();
	        return $file_data['file_name'];
	    } else {
	        $error = $this->upload->display_errors();
	        return null;
	    }
	}
	public function media(){
		if($this->input->method() === 'post'){
			$media = $this->upload_about_banner();
			$url = 'error';
			if($media){
				$url = $media;
			}
			$this->session->set_flashdata('success','Media berhasil ditambahkan!');
			return redirect('dosen/media?result='.$url);
		}
		$this->load->view('boots-admin',[
			'pages'=>'dosen/media',
			'active'=>'media','settings'=>$this->Settings_model->get_by_id(1),
			'nav_'=>'dosen'
		]);
	}
	public function upload_profile(){
		$config['upload_path']   = './assets/uploads/';
    $config['allowed_types'] = 'jpeg|jpg|png|gif|pdf|mp4';
    $config['max_size']      = 102400;
    $config['file_name']     = uniqid();

    $this->upload->initialize($config);

    if ($this->upload->do_upload('foto')) {
        $file_data = $this->upload->data();
        return $file_data['file_name'];
    } else {
        $error = $this->upload->display_errors();
        return null;
    }
	}
	public function profile(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	
		$id = $this->user['user_id'];
		if($this->input->method() === 'post'){
			$data = $this->input->post();
			// update the user account
			$to_update_user = [
				'username'=>$data['username'],
				'email'=>$data['email']
			];
			if(!empty($data['password'])){
				$to_update_user['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
			}
			$this->User_model->update_user($id,$to_update_user);
			$this->user['username'] = $data['username'];
			$this->session->set_userdata('user',$this->user);
			// update the dosen data
			$foto = $this->upload_profile();
			$to_update_dosen = [
				'nidn'=>$data['nidn'],
				'nama'=>$data['nama'],
				'tgl_lahir'=>$data['tgl_lahir'],
				'no_hp'=>$data['no_hp'],
				'agama'=>$data['agama'],
				'alamat'=>$data['alamat'],
				'email'=>$data['email']
			];
			if($foto){
				$to_update_dosen['foto'] = $foto;
			}
			$this->User_model->update_dosen($id,$to_update_dosen);
			$this->session->set_flashdata('success','Data berhasil diupdate!');
			return redirect('dosen/profile');
		}
		$dosen = $this->User_model->get_dosen_by_id($id);
		$this->load->view('boots-admin',[
			'pages'=>'dosen/profile-edit',
			'active'=>'profile','settings'=>$this->Settings_model->get_by_id(1),
			'nav_'=>'dosen',
			'pages_data' => [
				'dosen' => $dosen
			]
		]);
	}

	public function kelas() {
    $t = $this->input->get('t');
    $id = $this->input->get('id');

    // Kalau param t=mhs, arahkan ke fungsi mhs
    if ($t === 'mhs' && $id) {
        return $this->mhs($id);
    }

    $user = $this->session->userdata('user');
    $user_id = isset($user['user_id']) ? $user['user_id'] : null;

    if (!$user_id) {
        show_error('User ID tidak ditemukan di session');
        return;
    }

    // Ambil id dosen
    $dosen = $this->db->get_where('dosen', ['user_id' => $user_id])->row_array();
    if (!$dosen) {
        show_error('Dosen tidak ditemukan untuk user ini');
        return;
    }

    $dosen_id = $dosen['id'];
    $kelas = $this->Kelas_model->get_all_by_dosen($dosen_id);

    $this->load->view('boots-prodi', [
        'pages' => 'dosen/kelas/index',
        'active' => 'kelas',
        'settings' => $this->Settings_model->get_by_id(1),
        'nav_' => 'dosen',
        'pages_data' => [
            'kelas' => $kelas
        ]
    ]);
}





public function mhs($kelas_id)
{
    // Validasi login
    $user = $this->session->userdata('user');
    if (empty($user['user_id'])) {
        show_error('User ID tidak ditemukan di session');
        return;
    }

    // Load model jika belum
    $this->load->model('Kelas_model');

    // Ambil data mahasiswa sesuai kelas
    $mahasiswa = $this->Kelas_model->get_mahasiswa_by_kelas($kelas_id);
    
    // Ambil data kelas untuk header
    $kelas = $this->Kelas_model->get_kelas_by_id($kelas_id);

    $this->load->view('boots-prodi', [
        'pages'    => 'dosen/kelas/mahasiswa/index',
        'active'   => 'kelas',
        'settings' => $this->Settings_model->get_by_id(1),
        'nav_'     => 'dosen',
        'pages_data' => [
            'mahasiswa' => $mahasiswa,
            'kelas' => $kelas,
        ],
    ]);
}


}
