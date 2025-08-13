<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends MY_Controller {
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
		$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
		$kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);
		$settings = $this->Settings_model->get_by_id(1); // Ambil semester aktif dari pengaturan
	
		$materi = 0;
		$tugas = 0;
		$kelas_mahasiswa_filtered = [];
	
		foreach($kelas_mahasiswa as $item){
			// Ambil kelas
			$kelas = $this->Kelas_model->get_by_id($item['kelas_id']);
	
			// Ambil mata kuliah
			$mata_kuliah = $this->Mata_kuliah_model->get_by_id($kelas['mata_kuliah_id']);
			$semester = (int) $mata_kuliah['semester'];
	
			// Filter hanya kelas sesuai semester aktif
			$is_valid = false;
			if ($settings['semester'] === 'ganjil' && $semester % 2 === 1) {
				$is_valid = true;
			} elseif ($settings['semester'] === 'genap' && $semester % 2 === 0) {
				$is_valid = true;
			}
	
			if ($is_valid) {
				$kelas_mahasiswa_filtered[] = $item;
	
				// Hanya hitung materi & tugas dari kelas semester aktif
				$materi += count($this->Materi_model->get_all($kelas['id']));
				$tugas += count($this->Tugas_model->get_all($kelas['id']));
			}
		}
	
		$this->load->view('boots-admin',[
			'pages' => 'mahasiswa/dashboard',
			'active' => 'dashboard',
			'nav_' => 'mahasiswa',
			'settings' => $settings,
			'pages_data' => [
				'tugas' => $tugas,
				'materi' => $materi,
				'kelas' => count($kelas_mahasiswa_filtered)
			]
		]);
	}
	
	public function materi(){
		if ($this->uri->segment(3)) {
			show_404();
		}
	
		$param = $_GET['t'] ?? null;
		if($param){
			if($param === 'detail'){
				$id = $_GET['id'];
				$kelas_id = $_GET['k'];
				
				$materi = $this->Materi_model->get_by_id($id);
				$pertemuan = $this->Materi_model->get_pertemuan($kelas_id);
				
				$this->load->view('boots-admin',[
					'pages'=>'mahasiswa/materi/detail',
					'active'=>'materi','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'mahasiswa',
					'pages_data' => [
						'materi' => $materi,
						'pertemuan'=> $pertemuan
					]
				]);
			}
		}else{
			// trapting the filter
			$k = $_GET['k'] ?? null; // pertemuan id
			$p = $_GET['p'] ?? null; // pertemuan id
			$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
			$kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);

			$settings = $this->Settings_model->get_by_id(1);
			$pertemuan = [];
			$materi = [];

			foreach($kelas_mahasiswa as $item){
			    $kelas = $this->Kelas_model->get_by_id($item['kelas_id']);
			    
			    if($k){
			        if($k === $item['kelas_id']){
			            $pertemuan = array_merge($pertemuan, $this->Materi_model->get_pertemuan($kelas['id']));
			        }
			    }

			    $all_materi = $this->Materi_model->get_all($kelas['id'], $p, $k);

			    $filtered_materi = array_filter($all_materi, function($m) use ($settings) {
			        $materi_semester = (int) $m['semester'];
			        if ($settings['semester'] === 'ganjil') {
			            return $materi_semester % 2 === 1;
			        } else if ($settings['semester'] === 'genap') {
			            return $materi_semester % 2 === 0;
			        }
			        return false;
			    });
			    $materi = array_merge($materi, $filtered_materi);
			}


			$this->load->view('boots-admin',[
				'pages'=>'mahasiswa/materi/index',
				'active'=>'materi','settings'=>$settings,
				'nav_'=>'mahasiswa',
				'pages_data' => [
					'materi' => $materi,
					'pertemuan' => $pertemuan,
					'kelas_mahasiswa' => $kelas_mahasiswa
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
			if($param === 'post-answer'){
				$id = $_GET['id'];

				if($this->input->method() === 'post'){
					$data = $this->input->post();
					$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
					// tambah data user
					$data_to_add = [
						'tugas_id' => $id,
						'mahasiswa_id' => $mahasiswa['mahasiswa_id']
					];

					$file_name = $this->upload_about_file();

					if(!empty($file_name)){
						$data_to_add['file'] = $file_name;
					}

					$this->Tugas_mahasiswa_model->insert($data_to_add);
					
					$this->session->set_flashdata('success','Data berhasil ditambahkan!');
					return redirect('mahasiswa/tugas?t=detail&id='.$id);
				}

				$tugas = $this->Tugas_model->get_by_id($id);

				if(time() > strtotime($tugas['deadline'])){
					$this->load->view('boots-admin',[
						'pages'=>'mahasiswa/tugas/deadline-overdue',
						'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
						'nav_'=>'mahasiswa',
					]);
					return;
				}else if(time() < strtotime($tugas['minimal_pengerjaan'])){
					$this->load->view('boots-admin',[
						'pages'=>'mahasiswa/tugas/not-yet',
						'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
						'nav_'=>'mahasiswa',
						'pages_data'=>['minimal_pengerjaan'=>$tugas['minimal_pengerjaan']]
					]);
					return;
				}
				
				$this->load->view('boots-admin',[
					'pages'=>'mahasiswa/tugas/submit',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'mahasiswa',
					'pages_data'=>[
						'pertemuan'=>$pertemuan
					]
				]);
			}else if($param === 'detail'){
				$id = $_GET['id'];
				
				$tugas = $this->Tugas_model->get_by_id($id);
				$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
				$kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);

				$pertemuan = [];
				foreach($kelas_mahasiswa as $item){
					$kelas = $this->Kelas_model->get_by_id($item['kelas_id']);
					if($k){
						if($k === $item['kelas_id']){
							$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
						}
					}else{
						$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
					}
				}

				$penilaian = $this->Tugas_mahasiswa_model->get_penilaian_by_id_kelas_id_mahasiswa($tugas['id'],$mahasiswa['mahasiswa_id']);

				if($penilaian){
					$tugas['status'] = 'Sudah Dikerjakan';
					$tugas['file'] = $penilaian['file'];
					$tugas['nilai'] = $penilaian['nilai'] ?? 'Belum Dinilai';
					$tugas['tanggal_kumpul'] = $penilaian['tanggal_kumpul'];
				}else{
					$tugas['status'] = 'Belum Dikerjakan';
				}
				
				$this->load->view('boots-admin',[
					'pages'=>'mahasiswa/tugas/detail',
					'active'=>'tugas','settings'=>$this->Settings_model->get_by_id(1),
					'nav_'=>'mahasiswa',
					'pages_data' => [
						'tugas' => $tugas,
						'pertemuan'=> $pertemuan
					]
				]);
			}else if($param === 'delete-answer'){
				$id = $_GET['id'];
				$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
				$this->Tugas_mahasiswa_model->delete($id,$mahasiswa['mahasiswa_id']);
				$this->session->set_flashdata('success','Data berhasil dihapus!');
				return redirect('mahasiswa/tugas?t=detail&id='.$id);
			}
		}else{
			// trapting the filter
			$k = $_GET['k'] ?? null; // pertemuan id
			$p = $_GET['p'] ?? null; // pertemuan id
			$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
			$kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);

			$settings = $this->Settings_model->get_by_id(1);
			$pertemuan = [];
			$tugas = [];
			foreach($kelas_mahasiswa as $item){
				$kelas = $this->Kelas_model->get_by_id($item['kelas_id']);
				if($k){
					if($k === $item['kelas_id']){
						$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
					}
				}

				$all_tugas = $this->Tugas_model->get_all($kelas['id'], $p, $k);

		    $filtered_tugas= array_filter($all_tugas, function($t) use ($settings) {
		        $tugas_semester = (int) $t['semester'];
		        if ($settings['semester'] === 'ganjil') {
		            return $tugas_semester % 2 === 1;
		        } else if ($settings['semester'] === 'genap') {
		            return $tugas_semester % 2 === 0;
		        }
		        return false;
		    });
		    $tugas = array_merge($tugas, $filtered_tugas);
			}

			// working on tugas status
			foreach($tugas as $index => $item){
				$penilaian = $this->Tugas_mahasiswa_model->get_penilaian_by_id_kelas_id_mahasiswa($item['tugas_id'],$mahasiswa['mahasiswa_id']);

				if($penilaian){
					$tugas[$index]['status'] = 'Sudah Dikerjakan';
				}else{
					$tugas[$index]['status'] = 'Belum Dikerjakan';
				}
			}

			$this->load->view('boots-admin',[
				'pages'=>'mahasiswa/tugas/index',
				'active'=>'tugas','settings'=>$settings,
				'nav_'=>'mahasiswa',
				'pages_data' => [
					'tugas' => $tugas,
					'pertemuan' => $pertemuan,
					'kelas_mahasiswa'=>$kelas_mahasiswa
				]
			]);
		}
	}
	public function penilaian(){

		if ($this->uri->segment(3)) {
			show_404();
		}
	
		
		$param = $_GET['t'] ?? null;
	
		// trapting the filter
		$k = $_GET['k'] ?? null; // pertemuan id
		$p = $_GET['p'] ?? null; // pertemuan id
		$mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
		$kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);

		$pertemuan = [];
		$tugas = [];
		foreach($kelas_mahasiswa as $item){
			$kelas = $this->Kelas_model->get_by_id($item['kelas_id']);
			if($k){
				if($k === $item['kelas_id']){
					$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
				}
			}else{
				$pertemuan = array_merge($pertemuan, $this->Tugas_model->get_pertemuan($kelas['id']));
			}
			$tugas = array_merge($tugas, $this->Tugas_model->get_all($kelas['id'], $p, $k));
		}

		// working on tugas status
		foreach($tugas as $index => $item){
			$penilaian = $this->Tugas_mahasiswa_model->get_penilaian_by_id_kelas_id_mahasiswa($item['tugas_id'],$mahasiswa['mahasiswa_id']);

			if($penilaian){
				$tugas[$index]['nilai'] = $penilaian['nilai'] ?? 'Belum Dinilai';
				$tugas[$index]['tanggal_kumpul'] = $penilaian['tanggal_kumpul'];
			}else{
				$tugas[$index]['nilai'] = 'Belum Dikerjakan';
				$tugas[$index]['tanggal_kumpul'] = '-';
			}
		}

		$this->load->view('boots-admin',[
			'pages'=>'mahasiswa/penilaian/index',
			'active'=>'penilaian','settings'=>$this->Settings_model->get_by_id(1),
			'nav_'=>'mahasiswa',
			'pages_data' => [
				'tugas' => $tugas,
				'pertemuan' => $pertemuan,
				'kelas_mahasiswa' => $kelas_mahasiswa
			]
		]);
	}
	public function upload_about_banner(){
		$config['upload_path']   = './assets/uploads/';
	    $config['allowed_types'] = 'jpeg|jpg|png|gif|pdf|mp4';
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
	public function upload_about_file(){
		$config['upload_path']   = './assets/uploads/';
	    $config['allowed_types'] = '*';
	    $config['max_size']      = 102400;
	    $config['file_name']     = uniqid();

	    $this->upload->initialize($config);

	    if ($this->upload->do_upload('file')) {
	        $file_data = $this->upload->data();
	        return $file_data['file_name'];
	    } else {
	        $error = $this->upload->display_errors();
	        return null;
	    }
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
			$to_update_mahasiswa = [
				'npm'=>$data['npm'],
				'nama'=>$data['nama'],
				'tgl_lahir'=>$data['tgl_lahir'],
				'no_hp'=>$data['no_hp'],
				'agama'=>$data['agama'],
				'alamat'=>$data['alamat'],
				'tahun_masuk'=>$data['tahun_masuk'],
				'email'=>$data['email']
			];
			if($foto){
				$to_update_mahasiswa['foto'] = $foto;
			}
			$this->User_model->update_mahasiswa($id,$to_update_mahasiswa);
			$this->session->set_flashdata('success','Data berhasil diupdate!');
			return redirect('mahasiswa/profile');
		}
		$mahasiswa = $this->User_model->get_mahasiswa_by_id($id);
		$this->load->view('boots-admin',[
			'pages'=>'mahasiswa/profile-edit',
			'active'=>'profile','settings'=>$this->Settings_model->get_by_id(1),
			'nav_'=>'mahasiswa',
			'pages_data' => [
				'mahasiswa' => $mahasiswa
			]
		]);
	}
	public function kelas($slug = null)
{
    // Jika ada parameter tambahan setelah /kelas/, tampilkan 404
    if ($slug !== null) {
        show_404();
    }

    // Ambil parameter query string seperti ?t=join&id=123
    $param = $this->input->get('t');
    $id = $this->input->get('id');

    $mahasiswa = $this->User_model->get_mahasiswa_by_id($this->user['user_id']);
    $kelas_mahasiswa = $this->Kelas_mahasiswa_model->get_kelas_id_of_mahasiswa($mahasiswa['mahasiswa_id']);

    if ($param) {
        if ($param === 'join' && $id) {
            $this->Kelas_mahasiswa_model->insert([
                'kelas_id' => $id,
                'mahasiswa_id' => $mahasiswa['mahasiswa_id'],
            ]);
            $this->session->set_flashdata('success', 'Berhasil bergabung ke kelas');
            return redirect('mahasiswa/kelas');
        } elseif ($param === 'out' && $id) {
            $this->Kelas_mahasiswa_model->delete($id, $mahasiswa['mahasiswa_id']);
            $this->session->set_flashdata('success', 'Berhasil keluar dari kelas');
            return redirect('mahasiswa/kelas');
        }
    }

    $settings = $this->Settings_model->get_by_id(1);
    $kelas_all = $this->Kelas_model->get_all();

    // Filter kelas berdasarkan semester aktif
    $kelas = array_filter($kelas_all, function ($k) use ($settings) {
        $semester = (int) $k['semester'];
        if ($settings['semester'] === 'ganjil') {
            return $semester % 2 === 1;
        } elseif ($settings['semester'] === 'genap') {
            return $semester % 2 === 0;
        }
        return false;
    });

    // Tandai kelas yang sudah diikuti
    foreach ($kelas as $k_index => $k) {
        foreach ($kelas_mahasiswa as $km) {
            if ($k['id'] === $km['kelas_id']) {
                $kelas[$k_index]['active'] = true;
                break;
            }
        }
    }

    // Tampilkan view
    $this->load->view('boots-admin', [
        'pages' => 'mahasiswa/kelas/index',
        'active' => 'kelas',
        'settings' => $settings,
        'nav_' => 'mahasiswa',
        'pages_data' => [
            'kelas' => $kelas
        ]
    ]);
}

}
