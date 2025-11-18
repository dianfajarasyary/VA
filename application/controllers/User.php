<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		//validasi jika user belum login
		$this->data['CI'] = &get_instance();
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->load->model('M_Admin');
		if ($this->session->userdata('masuk_sistem_rekam') != TRUE) {
			$url = base_url('login');
			redirect($url);
		}
	}

	public function index()
	{
		if ($this->session->userdata('level') != 'Admin') {
			echo '<script>alert("halaman tidak ditemukan");window.location="' . base_url('dashboard') . '";</script>';
		} else {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$this->data['user'] = $this->M_Admin->get_table('tbl_user');
			$this->data['pekerja'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Pekerja'")->result_array();
			$this->data['customer'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Customer'")->result_array();
			$this->data['admin'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Admin'")->result_array();

			$this->data['title_web'] = 'Data User ';
			$this->load->view('header_view', $this->data);
			$this->load->view('sidebar_view', $this->data);
			$this->load->view('user/user_view', $this->data);
			$this->load->view('footer_view', $this->data);
		}
	}

	public function customer()
	{
		//cuma admin yg dapat memproses semua data
		if ($this->session->userdata('level') != 'Admin') {
			//mencoba login atau akses tp levelnya bkn admin
			echo '<script>alert("halaman tidak ditemukan");window.location="' . base_url('dashboard') . '";</script>';
		} else {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$this->data['user'] = $this->M_Admin->get_table('tbl_user');
			// tampilan pengguna sesuai dengan level
			//menampilkan data pengguna dr tabel user ketika levelnya pekerja, jd yg tmpil hnya level pekerja.
			$this->data['pekerja'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Pekerja'")->result_array();
			$this->data['customer'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Customer'")->result_array();
			$this->data['admin'] =  $this->db->query("SELECT *FROM tbl_user WHERE level='Admin'")->result_array();
// ngeload view
			$this->data['title_web'] = 'Data User ';
			$this->load->view('header_view', $this->data);
			$this->load->view('sidebar_view', $this->data);
			$this->load->view('user/customer', $this->data);
			$this->load->view('footer_view', $this->data);
		}
	}

	public function tambah()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['user'] = $this->M_Admin->get_table('tbl_user');
		$this->data['kategori'] = $this->M_Admin->get_table('tbl_kategori');

		$this->data['title_web'] = 'Tambah User ';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('user/tambah_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function add()
	{
		$id = $this->M_Admin->buat_kode('tbl_user', 'AG', 'id_user', 'ORDER BY id_user DESC LIMIT 1');
		$nama = htmlentities($this->input->post('nama', TRUE));
		$user = htmlentities($this->input->post('user', TRUE));
		$pass = md5(htmlentities($this->input->post('pass', TRUE)));
		$level = htmlentities($this->input->post('level', TRUE));
		$jenkel = htmlentities($this->input->post('jenkel', TRUE));
		$telepon = htmlentities($this->input->post('telepon', TRUE));
		$status = htmlentities($this->input->post('status', TRUE));
		$alamat = htmlentities($this->input->post('alamat', TRUE));
		$kategori = htmlentities($this->input->post('kategori', TRUE));
		$email = $_POST['email'];

		$dd = $this->db->query("SELECT * FROM tbl_user WHERE user = '$user' OR email = '$email'");
		if ($dd->num_rows() > 0) {
			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
			<p> Gagal Update User : ' . $nama . ' !, Username / Email Anda Sudah Terpakai</p>
			</div></div>');
			redirect(base_url('user/tambah'));
		} else {
			$nmfile = time() . '-' . $_FILES['gambar']['name'];
			$config['upload_path']          = './assets_style/image/';
			$config['allowed_types']        = 'jpg|png|jpeg';
			$config['file_name'] 			= $nmfile;
			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('gambar')) {
				$error = array('error' => $this->upload->display_errors());

				$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
						<p> Gagal Update User : ' . $nama . ' !, Gambar gagal diupload! </p>
						</div></div>');
				redirect(base_url('user/tambah'));
			} else {
				$da = array('upload_data' => $this->upload->data());
				$data = array(
					'anggota_id' => $id,
					'nama' => $nama,
					'user' => $user,
					'pass' => $pass,
					'level' => $level,
					'tempat_lahir' => $_POST['lahir'],
					'tgl_lahir' => $_POST['tgl_lahir'],
					'level' => $level,
					'email' => $_POST['email'],
					'telepon' => $telepon,
					'foto' => $nmfile,
					'jenkel' => $jenkel,
					'alamat' => $alamat,
					'tgl_bergabung' => date('Y-m-d')
				);

				$this->db->insert('tbl_user', $data);

				if ($level == 'Pekerja') {
					$dt = array(
						'anggota_id' => $id,
						'id_kategori' => $kategori,
						'tarif' => $_POST['tarif'],
						'deskripsi' => $_POST['deskripsi'],
					);
					$this->db->insert('tbl_pekerja', $dt);
				}

				$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
						<p> Daftar User telah berhasil !</p>
						</div></div>');
				redirect(base_url('user'));
			}
		}
	}

	public function edit()
	{
		if ($this->session->userdata('level') == 'Admin') {
			if ($this->uri->segment('3') == '') {
				echo '<script>alert("halaman tidak ditemukan");window.location="' . base_url('user') . '";</script>';
			}
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->uri->segment('3'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->uri->segment('3'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		} elseif ($this->session->userdata('level') == 'Customer') {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->uri->segment('3'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->session->userdata('ses_id'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		} elseif ($this->session->userdata('level') == 'Pemilik') {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->uri->segment('3'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->session->userdata('ses_id'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		} else {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->uri->segment('3'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->session->userdata('ses_id'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		}
		$this->data['title_web'] = 'Edit User ';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('user/edit_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function detail()
	{
		if ($this->session->userdata('level') == 'Pemilik') {
			if ($this->uri->segment('3') == '') {
				echo '<script>alert("halaman tidak ditemukan");window.location="' . base_url('user') . '";</script>';
			}
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->uri->segment('3'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->uri->segment('3'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		} elseif ($this->session->userdata('level') == 'Customer') {
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$count = $this->M_Admin->CountTableId('tbl_user', 'id_user', $this->session->userdata('ses_id'));
			if ($count > 0) {
				$this->data['user'] = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->session->userdata('ses_id'));
			} else {
				echo '<script>alert("USER TIDAK DITEMUKAN");window.location="' . base_url('user') . '"</script>';
			}
		}
		$this->data['title_web'] = 'Print Kartu Anggota ';
		$this->load->view('user/detail', $this->data);
	}

	public function upd()
	{
		$nama = htmlentities($this->input->post('nama', TRUE));
		$user = htmlentities($this->input->post('user', TRUE));
		$pass = htmlentities($this->input->post('pass'));
		$level = htmlentities($this->input->post('level', TRUE));
		$jenkel = htmlentities($this->input->post('jenkel', TRUE));
		$telepon = htmlentities($this->input->post('telepon', TRUE));
		$status = htmlentities($this->input->post('status', TRUE));
		$alamat = htmlentities($this->input->post('alamat', TRUE));
		$id_user = htmlentities($this->input->post('id_user', TRUE));
		$anggota_id = htmlentities($this->input->post('anggota_id', TRUE));


		// setting konfigurasi upload
		$nmfile = time() . '-' . str_replace(' ', '_', $_FILES['gambar']['name']);
		$config['upload_path']          = './assets_style/image/';
		$config['allowed_types']        = 'jpg|png|jpeg';
		$config['file_name'] 			= $nmfile;
		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('gambar')) {

			if ($this->input->post('pass') !== '') {
				$data = array(
					'nama' => $nama,
					'user' => $user,
					'pass' => md5($pass),
					'tempat_lahir' => $_POST['lahir'],
					'tgl_lahir' => $_POST['tgl_lahir'],
					'level' => $level,
					'email' => $_POST['email'],
					'telepon' => $telepon,
					'jenkel' => $jenkel,
					'alamat' => $alamat,
					'status' => $status
				);
				$this->M_Admin->update_table('tbl_user', 'id_user', $id_user, $data);
				if ($level = 'Pekerja') {
					$deskripsi = htmlentities($this->input->post('deskripsi', TRUE));
					$tarif = htmlentities($this->input->post('tarif', TRUE));
					$dt = array(
						'tarif' => $tarif,
						'deskripsi' => $deskripsi,
					);
					$this->M_Admin->update_table('tbl_pekerja', 'anggota_id', $anggota_id, $dt);
				}
				if ($this->session->userdata('level') == 'Pemilik') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Admin') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Customer') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				}  elseif ($this->session->userdata('level') == 'Pekerja') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				}
			} else {
				$data = array(
					'nama' => $nama,
					'user' => $user,
					'tempat_lahir' => $_POST['lahir'],
					'tgl_lahir' => $_POST['tgl_lahir'],
					'level' => $level,
					'email' => $_POST['email'],
					'telepon' => $telepon,
					'jenkel' => $jenkel,
					'alamat' => $alamat,
					'status' => $status
				);
				$this->M_Admin->update_table('tbl_user', 'id_user', $id_user, $data);
				if ($level = 'Pekerja') {
					$deskripsi = htmlentities($this->input->post('deskripsi', TRUE));
					$tarif = htmlentities($this->input->post('tarif', TRUE));
					$dt = array(
						'tarif' => $tarif,
						'deskripsi' => $deskripsi,
					);
					$this->M_Admin->update_table('tbl_pekerja', 'anggota_id', $anggota_id, $dt);
				}
				if ($this->session->userdata('level') == 'Pemilik') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Admin') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Customer') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Pekerja') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} 
			}
		} else {
			if (file_exists("./assets_style/image/" . $this->input->post('foto'))) {
				unlink('./assets_style/image/' . $this->input->post('foto'));
			}

			if ($this->input->post('pass') !== '') {
				$data = array(
					'nama' => $nama,
					'user' => $user,
					'tempat_lahir' => $_POST['lahir'],
					'tgl_lahir' => $_POST['tgl_lahir'],
					'pass' => md5($pass),
					'level' => $level,
					'email' => $_POST['email'],
					'telepon' => $telepon,
					'jenkel' => $jenkel,
					'alamat' => $alamat,
					'foto' => $nmfile,
					'status' => $status
				);
				$this->M_Admin->update_table('tbl_user', 'id_user', $id_user, $data);
				if ($level = 'Pekerja') {
					$deskripsi = htmlentities($this->input->post('deskripsi', TRUE));
					$tarif = htmlentities($this->input->post('tarif', TRUE));
					$dt = array(
						'tarif' => $tarif,
						'deskripsi' => $deskripsi,
					);
					$this->M_Admin->update_table('tbl_pekerja', 'anggota_id', $anggota_id, $dt);
				}
				if ($this->session->userdata('level') == 'Pemilik') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Admin') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Customer') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Pekerja') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				}
			} else {
				$data = array(
					'nama' => $nama,
					'user' => $user,
					'tempat_lahir' => $_POST['lahir'],
					'tgl_lahir' => $_POST['tgl_lahir'],
					'level' => $level,
					'email' => $_POST['email'],
					'telepon' => $telepon,
					'jenkel' => $jenkel,
					'alamat' => $alamat,
					'foto' => $nmfile,
					'status' => $status
				);

				$this->M_Admin->update_table('tbl_user', 'id_user', $id_user, $data);
				if ($level = 'Pekerja') {
					$deskripsi = htmlentities($this->input->post('deskripsi', TRUE));
					$tarif = htmlentities($this->input->post('tarif', TRUE));
					$dt = array(
						'tarif' => $tarif,
						'deskripsi' => $deskripsi,
					);
					$this->M_Admin->update_table('tbl_pekerja', 'anggota_id', $anggota_id, $dt);
				}
				if ($this->session->userdata('level') == 'Pemilik') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Admin') {

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Customer') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				} elseif ($this->session->userdata('level') == 'Pekerja') {
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
					<p> Berhasil Update User : ' . $nama . ' !</p>
					</div></div>');
					redirect(base_url('user/edit/' . $id_user));
				}
			}
		}
	}


	public function del()
	{
		if ($this->uri->segment('3') == '') {
			echo '<script>alert("halaman tidak ditemukan");window.location="' . base_url('user') . '";</script>';
		}

		$user = $this->M_Admin->get_tableid_edit('tbl_user', 'id_user', $this->uri->segment('3'));
		unlink('./assets_style/image/' . $user->foto);
		$this->M_Admin->delete_table('tbl_user', 'id_user', $this->uri->segment('3'));

		$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
		<p> Berhasil Hapus User !</p>
		</div></div>');
		redirect(base_url('user'));
	}
}