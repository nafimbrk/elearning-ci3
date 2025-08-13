<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Settings_model');
		$this->load->model('Info_model');
		$this->load->model('User_model');
		$this->load->model('Kelas_model');
		$this->load->model('Mata_kuliah_model');
		$this->load->model('Kelas_mahasiswa_model');
	}
	public function index()
	{
		$this->load->view('boots-admin', [
			'pages' => 'admin/dashboard',
			'active' => 'dashboard',
			'nav_' => 'admin',
			'settings' => $this->Settings_model->get_by_id(1),
			'pages_data' => [
				'kelas' => count($this->Kelas_model->get_all()),
				'mata_kuliah' => count($this->Mata_kuliah_model->get_all()),
				'dosen' => count($this->User_model->get_all_dosen()),
				'mahasiswa' => count($this->User_model->get_all_mahasiswa()),
			]
		]);
	}
	public function dosen()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$param = $_GET['t'] ?? null;
		if ($param) {
			if ($param === 'add') {
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// tambah data user
					$user = $this->User_model->insert_user([
						'username' => $data['username'],
						'email' => $data['email'],
						'password' => password_hash($data['password'], PASSWORD_DEFAULT),
						'role' => 'dosen'
					]);
					// handle foto profile
					$foto = $this->upload_profile();
					$this->User_model->new_dosen([
						'user_id' => $user,
						'nidn' => $data['nidn'],
						'nama' => $data['nama'],
						'tgl_lahir' => $data['tgl_lahir'],
						'no_hp' => $data['no_hp'],
						'agama' => $data['agama'],
						'alamat' => $data['alamat'],
						'email' => $data['email'],
						'foto' => $foto ?? '-'
					]);
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
					return redirect('admin/dosen');
				}
				$this->load->view('boots-admin', [
					'pages' => 'admin/dosen/add',
					'active' => 'dosen',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin'
				]);
			} else if ($param === 'edit') {
				$id = $_GET['id'];
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// update the user account
					$to_update_user = [
						'username' => $data['username'],
						'email' => $data['email']
					];
					if (!empty($data['password'])) {
						$to_update_user['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
					}
					$this->User_model->update_user($id, $to_update_user);
					// update the dosen data
					$foto = $this->upload_profile();
					$to_update_dosen = [
						'nidn' => $data['nidn'],
						'nama' => $data['nama'],
						'tgl_lahir' => $data['tgl_lahir'],
						'no_hp' => $data['no_hp'],
						'agama' => $data['agama'],
						'alamat' => $data['alamat'],
						'email' => $data['email']
					];
					if ($foto) {
						$to_update_dosen['foto'] = $foto;
					}
					$this->User_model->update_dosen($id, $to_update_dosen);
					$this->session->set_flashdata('success', 'Data berhasil diupdate!');
					return redirect('admin/dosen');
				}
				$dosen = $this->User_model->get_dosen_by_id($id);
				$this->load->view('boots-admin', [
					'pages' => 'admin/dosen/edit',
					'active' => 'dosen',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'dosen' => $dosen
					]
				]);
			} else if ($param === 'delete') {
				$id = $_GET['id'];
				$this->User_model->delete_user($id);
				$this->session->set_flashdata('success', 'Data berhasil dihapus!');
				return redirect('admin/dosen');
			}
		} else {
			$dosen = $this->User_model->get_all_dosen();
			$this->load->view('boots-admin', [
				'pages' => 'admin/dosen/index',
				'active' => 'dosen',
				'settings' => $this->Settings_model->get_by_id(1),
				'nav_' => 'admin',
				'pages_data' => [
					'dosen' => $dosen
				]
			]);
		}
	}
	public function mahasiswa()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$param = $_GET['t'] ?? null;
		if ($param) {
			if ($param === 'add') {
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// tambah data user
					$user = $this->User_model->insert_user([
						'username' => $data['username'],
						'email' => $data['email'],
						'password' => password_hash($data['password'], PASSWORD_DEFAULT),
						'role' => 'mahasiswa'
					]);
					// handle foto profile
					$foto = $this->upload_profile();
					$this->User_model->new_mahasiswa([
						'user_id' => $user,
						'npm' => $data['npm'],
						'nama' => $data['nama'],
						'tgl_lahir' => $data['tgl_lahir'],
						'no_hp' => $data['no_hp'],
						'agama' => $data['agama'],
						'alamat' => $data['alamat'],
						'email' => $data['email'],
						'tahun_masuk' => $data['tahun_masuk'],
						'foto' => $foto ?? '-'
					]);
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
					return redirect('admin/mahasiswa');
				}
				$this->load->view('boots-admin', [
					'pages' => 'admin/mahasiswa/add',
					'active' => 'mahasiswa',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin'
				]);
			} else if ($param === 'edit') {
				$id = $_GET['id'];
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// update the user account
					$to_update_user = [
						'username' => $data['username'],
						'email' => $data['email']
					];
					if (!empty($data['password'])) {
						$to_update_user['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
					}
					$this->User_model->update_user($id, $to_update_user);
					// update the dosen data
					$foto = $this->upload_profile();
					$to_update_mahasiswa = [
						'npm' => $data['npm'],
						'nama' => $data['nama'],
						'tgl_lahir' => $data['tgl_lahir'],
						'no_hp' => $data['no_hp'],
						'agama' => $data['agama'],
						'alamat' => $data['alamat'],
						'tahun_masuk' => $data['tahun_masuk'],
						'email' => $data['email']
					];
					if ($foto) {
						$to_update_dosen['foto'] = $foto;
					}
					$this->User_model->update_mahasiswa($id, $to_update_mahasiswa);
					$this->session->set_flashdata('success', 'Data berhasil diupdate!');
					return redirect('admin/mahasiswa');
				}
				$mahasiswa = $this->User_model->get_mahasiswa_by_id($id);
				$this->load->view('boots-admin', [
					'pages' => 'admin/mahasiswa/edit',
					'active' => 'mahasiswa',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'mahasiswa' => $mahasiswa
					]
				]);
			} else if ($param === 'delete') {
				$id = $_GET['id'];
				$this->User_model->delete_user($id);
				$this->session->set_flashdata('success', 'Data berhasil dihapus!');
				return redirect('admin/mahasiswa');
			}
		} else {
			$mahasiswa = $this->User_model->get_all_mahasiswa();
			$this->load->view('boots-admin', [
				'pages' => 'admin/mahasiswa/index',
				'active' => 'mahasiswa',
				'settings' => $this->Settings_model->get_by_id(1),
				'nav_' => 'admin',
				'pages_data' => [
					'mahasiswa' => $mahasiswa
				]
			]);
		}
	}
	public function mata_kuliah()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$param = $_GET['t'] ?? null;
		if ($param) {
			if ($param === 'add') {
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// tambah data user
					$this->Mata_kuliah_model->insert($data);
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
					return redirect('admin/mata-kuliah');
				}
				$this->load->view('boots-admin', [
					'pages' => 'admin/mata-kuliah/add',
					'active' => 'mata-kuliah',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin'
				]);
			} else if ($param === 'edit') {
				$id = $_GET['id'];
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// update the user account
					$this->Mata_kuliah_model->update($id, $data);
					$this->session->set_flashdata('success', 'Data berhasil diupdate!');
					return redirect('admin/mata-kuliah');
				}
				$mata_kuliah = $this->Mata_kuliah_model->get_by_id($id);
				$this->load->view('boots-admin', [
					'pages' => 'admin/mata-kuliah/edit',
					'active' => 'mata-kuliah',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'mata_kuliah' => $mata_kuliah
					]
				]);
			} else if ($param === 'delete') {
				$id = $_GET['id'];
				$this->Mata_kuliah_model->delete($id);
				$this->session->set_flashdata('success', 'Data berhasil dihapus!');
				return redirect('admin/mata-kuliah');
			}
		} else {
			$mata_kuliah = $this->Mata_kuliah_model->get_all();
			$this->load->view('boots-admin', [
				'pages' => 'admin/mata-kuliah/index',
				'active' => 'mata-kuliah',
				'settings' => $this->Settings_model->get_by_id(1),
				'nav_' => 'admin',
				'pages_data' => [
					'mata_kuliah' => $mata_kuliah
				]
			]);
		}
	}
	public function kelas()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$param = $_GET['t'] ?? null;
		if ($param) {
			if ($param === 'add') {
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					$this->Kelas_model->insert($data);
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
					return redirect('admin/kelas');
				}

				$settings = $this->Settings_model->get_by_id(1);

				$tahun_ajaran_aktif = $settings['semester'];

				$this->load->view('boots-admin', [
					'pages' => 'admin/kelas/add',
					'active' => 'kelas',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'dosen' => $this->User_model->get_all_dosen(),
						'mata_kuliah' => $this->Mata_kuliah_model->get_all(),
						'tahun_ajaran_aktif' => $tahun_ajaran_aktif
					]
				]);
			} else if ($param === 'edit') {
				$id = $_GET['id'];
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// update the user account
					$this->Kelas_model->update($id, $data);
					$this->session->set_flashdata('success', 'Data berhasil diupdate!');
					return redirect('admin/kelas');
				}
				$kelas = $this->Kelas_model->get_by_id($id);
				$this->load->view('boots-admin', [
					'pages' => 'admin/kelas/edit',
					'active' => 'kelas',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'kelas' => $kelas,
						'dosen' => $this->User_model->get_all_dosen(),
						'mata_kuliah' => $this->Mata_kuliah_model->get_all()
					]
				]);
			} else if ($param === 'delete') {
				$id = $_GET['id'];
				$this->Kelas_model->delete($id);
				$this->session->set_flashdata('success', 'Data berhasil dihapus!');
				return redirect('admin/kelas');
			} else if ($param === 'mahasiswa') {
				$id = $_GET['id'];
				$kelas = $this->Kelas_model->get_by_id($id);
				$mahasiswa = $this->Kelas_mahasiswa_model->get_all($id);
				$this->load->view('boots-admin', [
					'pages' => 'admin/kelas/mahasiswa/index',
					'active' => 'kelas',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'kelas' => $kelas,
						'mahasiswa' => $mahasiswa,
					]
				]);
			} else if ($param === 'mahasiswa-add') {
				$id = $_GET['id'];
				if ($this->input->method() === 'post') {
					$data = $this->input->post();
					// update the user account
					$this->Kelas_mahasiswa_model->insert($data);
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
					return redirect('admin/kelas?t=mahasiswa&id=' . $data['kelas_id']);
				}
				$this->load->view('boots-admin', [
					'pages' => 'admin/kelas/mahasiswa/add',
					'active' => 'kelas',
					'settings' => $this->Settings_model->get_by_id(1),
					'nav_' => 'admin',
					'pages_data' => [
						'kelas_' => $this->Kelas_model->get_by_id($id),
						'kelas' => $this->Kelas_model->get_all(),
						'mahasiswa' => $this->User_model->get_all_mahasiswa(),
					]
				]);
			} else if ($param === 'mahasiswa-delete') {
				$id = $_GET['id'];
				$id_mahasiswa = $_GET['mahasiswa_id'];
				$this->Kelas_mahasiswa_model->delete($id, $id_mahasiswa);
				$this->session->set_flashdata('success', 'Data berhasil dihapus!');
				return redirect('admin/kelas?t=mahasiswa&id=' . $id);
			}
		} else {
			$kelas = $this->Kelas_model->get_all();
			$this->load->view('boots-admin', [
				'pages' => 'admin/kelas/index',
				'active' => 'kelas',
				'settings' => $this->Settings_model->get_by_id(1),
				'nav_' => 'admin',
				'pages_data' => [
					'kelas' => $kelas
				]
			]);
		}
	}
	public function upload_about_banner()
	{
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
	public function upload_profile()
	{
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
	public function upload_multiple_question_media()
	{
		$config['upload_path']   = './assets/uploads/';
		$config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov|wmv|flv|mkv|mp3|wav|ogg|aac';
		$config['max_size']      = 102400; // 100MB in KB
		$this->load->library('upload');

		$uploaded_files = [];
		$files = $_FILES['question_media'];

		// Loop through multiple files
		for ($i = 0; $i < count($files['name']); $i++) {
			$_FILES['file']['name']     = $files['name'][$i];
			$_FILES['file']['type']     = $files['type'][$i];
			$_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
			$_FILES['file']['error']    = $files['error'][$i];
			$_FILES['file']['size']     = $files['size'][$i];

			$config['file_name'] = uniqid(); // Generate unique file name
			$this->upload->initialize($config);

			if ($this->upload->do_upload('file')) {
				$file_data = $this->upload->data();
				$file_name = $file_data['file_name'];
				$file_type = $this->classify_media_type($file_data['file_ext']); // Determine media type

				$uploaded_files[] = [$file_name, $file_type];
			} else {
				$uploaded_files[] = ['error' => $this->upload->display_errors()];
			}
		}

		return $uploaded_files;
	}
	private function classify_media_type($file_ext)
	{
		$file_ext = strtolower(str_replace('.', '', $file_ext)); // Remove dot and lowercase

		$image_exts = ['jpg', 'jpeg', 'png', 'gif'];
		$video_exts = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv'];
		$audio_exts = ['mp3', 'wav', 'ogg', 'aac'];

		if (in_array($file_ext, $image_exts)) {
			return 'image';
		} elseif (in_array($file_ext, $video_exts)) {
			return 'video';
		} elseif (in_array($file_ext, $audio_exts)) {
			return 'audio';
		} else {
			return 'unknown';
		}
	}
	public function settings()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$settings_data = $this->Settings_model->get_all();
		if (count($settings_data) > 0) {
			$settings_data = $settings_data[0];
		}
		if ($this->input->method() === 'post') {
			$data = $this->input->post();
			$file_name = $this->upload_about_banner();
			if ($file_name) {
				$data['web_icon'] = $file_name;
			}
			$response = $this->Settings_model->update($settings_data['id'], $data);
			$this->session->set_flashdata('success', 'Data berhasil disimpan!');
			return redirect('admin/settings');
		}
		$this->load->view('boots-admin', [
			'pages' => 'admin/settings',
			'active' => 'settings',
			'settings' => $this->Settings_model->get_by_id(1),
			'nav_' => 'admin',
			'pages_data' => [
				'settings_data' => $settings_data
			]
		]);
	}
	public function media()
	{
		if ($this->input->method() === 'post') {
			$media = $this->upload_about_banner();
			$url = 'error';
			if ($media) {
				$url = $media;
			}
			$this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
			return redirect('admin/media?result=' . $url);
		}
		$this->load->view('boots-admin', [
			'pages' => 'admin/media/add',
			'active' => 'media',
			'settings' => $this->Settings_model->get_by_id(1),
			'nav_' => 'admin'
		]);
	}
	public function profile()
	{
		if ($this->uri->segment(3)) {
			show_404();
		}

		$id = $this->user['user_id'];
		if ($this->input->method() === 'post') {
			$data = $this->input->post();
			// update the user account
			$to_update_user = [
				'username' => $data['username'],
				'email' => $data['email']
			];
			if (!empty($data['password'])) {
				$to_update_user['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
			}
			$this->User_model->update_user($id, $to_update_user);
			$this->user['username'] = $data['username'];
			$this->session->set_userdata('user', $this->user);
			$this->session->set_flashdata('success', 'Data berhasil diupdate!');
			return redirect('admin/profile');
		}
		$admin = $this->User_model->get_user_by_id($id);
		$this->load->view('boots-admin', [
			'pages' => 'admin/profile-edit',
			'active' => 'profile',
			'settings' => $this->Settings_model->get_by_id(1),
			'nav_' => 'admin',
			'pages_data' => [
				'admin' => $admin
			]
		]);
	}
}
