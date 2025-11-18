<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		//validasi jika user belum login
		$this->data['CI'] = &get_instance();
		$this->load->helper(array('form', 'url'));
		$this->load->model('M_Admin');
		if ($this->session->userdata('masuk_sistem_rekam') != TRUE) {
			$url = base_url('login');
			redirect($url);
		}
	}

	public function index()
	{
		$this->data['id_kategori'] = $this->uri->segment('3');
		$this->data['pekerja'] =  $this->db->query("SELECT * FROM tbl_user WHERE level = 'Pekerja' ORDER BY anggota_id DESC");
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
		$this->data['title_web'] = 'Data Pekerja';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('pekerja/pekerja_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function filter()
	{
		$id_kategori = $this->input->post('filter');
		$this->data['pekerja'] =  $this->db->query("SELECT * FROM tbl_pekerja AS p JOIN tbl_user AS u ON p.anggota_id=u.anggota_id JOIN tbl_kategori as k on p.id_kategori=k.id_kategori WHERE level = 'Pekerja' AND p.id_kategori='$id_kategori' ORDER BY p.anggota_id DESC");
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
		$this->data['title_web'] = 'Data Pekerja';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('pekerja/filter', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	// public function filter()
	// {
	// 	$this->data['id_kategori'] = $this->input->post('id_kategori');
	// 	$this->data['pekerja'] =  $this->db->query("SELECT * FROM tbl_user WHERE level = 'Pekerja' ORDER BY anggota_id DESC");
	// 	$filter = $this->input->post('filter');
	// 	$this->data['idbo'] = $this->session->userdata('ses_id');
	// 	$this->data['title_web'] = 'Data Pekerja';
	// 	$this->load->view('header_view', $this->data);
	// 	$this->load->view('sidebar_view', $this->data);
	// 	if($filter=='ratingtinggi'){
	// 		$this->data['filter'] = 'DESC';
	// 		$this->load->view('pekerja/ratingtinggi', $this->data);
	// 	}elseif($filter=='ratingrendah'){
	// 		$this->data['filter'] = 'ASC';
	// 		$this->load->view('pekerja/ratingtinggi', $this->data);
	// 	}elseif($filter=='hargatinggi'){
	// 		$this->data['filter'] = 'DESC';
	// 		$this->load->view('pekerja/filter_harga', $this->data);
	// 	}elseif($filter=='hargarendah'){
	// 		$this->data['filter'] = 'ASC';
	// 		$this->load->view('pekerja/filter_harga', $this->data);
	// 	}
	// 	$this->load->view('footer_view', $this->data);
	// }
	
	public function pekerjadetail()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$count = $this->M_Admin->CountTableId('tbl_pekerja', 'anggota_id', $this->uri->segment('3'));
		if ($count > 0) {
			$this->data['pekerja'] = $this->M_Admin->get_pekerja_byid('tbl_pekerja', 'tbl_pekerja.anggota_id', $this->uri->segment('3'));

			$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
		} else {
			echo '<script>alert("PEKERJA TIDAK DITEMUKAN");window.location="' . base_url('data') . '"</script>';
		}

		$this->data['title_web'] = 'Detail Pekerja';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('pekerja/detail', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function pekerjaedit()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$count = $this->M_Admin->CountTableId('tbl_pekerja', 'id_pekerja', $this->uri->segment('3'));
		if ($count > 0) {

			$this->data['pekerja'] = $this->M_Admin->get_tableid_edit('tbl_pekerja', 'id_pekerja', $this->uri->segment('3'));

			$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
		} else {
			echo '<script>alert("PEKERJA TIDAK DITEMUKAN");window.location="' . base_url('data') . '"</script>';
		}

		$this->data['title_web'] = 'Edit Pekerja';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('pekerja/edit_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function pekerjatambah()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
// kats buat memanggil kategori pekerja mau kategori apa
		$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();

// buat ngeload viewnya
		$this->data['title_web'] = 'Tambah Pekerja';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('pekerja/tambah_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}


	public function prosespekerja()
	{
		if (!empty($this->input->get('pekerja_id'))) {

			$pekerja = $this->M_Admin->get_tableid_edit('tbl_pekerja', 'id_pekerja', htmlentities($this->input->get('pekerja_id')));

			$this->M_Admin->delete_table('tbl_pekerja', 'id_pekerja', $this->input->get('pekerja_id'));

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
			<p> Berhasil Hapus Pekerja !</p>
			</div></div>');
			redirect(base_url('data'));
		}
		if (!empty($this->input->post('tambah'))) {

			$post = $this->input->post();
			// setting konfigurasi upload
			$config['upload_path'] = './assets_style/image/pekerja/';
			$config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc';
			$config['encrypt_name'] = TRUE; //nama yang terupload nantinya
			// load library upload
			$this->load->library('upload', $config);
			$pekerja_id = $this->M_Admin->buat_kode('tbl_pekerja', 'PK', 'id_pekerja', 'ORDER BY id_pekerja DESC LIMIT 1');

			// upload gambar 1
			if (!empty($_FILES['gambar']['name'] && $_FILES['lampiran']['name'])) {

				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}
				$data = array(
					'pekerja_id' => $pekerja_id,
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => $file1['upload_data']['file_name'],
					'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} elseif (!empty($_FILES['gambar']['name'])) {
				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}
				$data = array(
					'pekerja_id' => $pekerja_id,
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => $file1['upload_data']['file_name'],
					'lampiran' => '0',
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} elseif (!empty($_FILES['lampiran']['name'])) {

				$this->upload->initialize($config);

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				$this->upload->do_upload('lampiran');
				$file2 = array('upload_data' => $this->upload->data());
				$data = array(
					'pekerja_id' => $pekerja_id,
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => '0',
					'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} else {
				$data = array(
					'pekerja_id' => $pekerja_id,
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => '0',
					'lampiran' => '0',
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			}

			$this->db->insert('tbl_pekerja', $data);

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Pekerja Sukses !</p>
			</div></div>');
			redirect(base_url('data'));
		}

		if (!empty($this->input->post('edit'))) {
			$post = $this->input->post();
			// setting konfigurasi upload
			$config['upload_path'] = './assets_style/image/pekerja/';
			$config['allowed_types'] = 'gif|jpg|jpeg|png';
			$config['encrypt_name'] = TRUE; //nama yang terupload nantinya
			// load library upload
			$this->load->library('upload', $config);
			// upload gambar 1
			if (!empty($_FILES['gambar']['name'] && $_FILES['lampiran']['name'])) {

				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				$gambar = './assets_style/image/pekerja/' . htmlentities($post['gmbr']);
				if (file_exists($gambar)) {
					unlink($gambar);
				}

				$lampiran = './assets_style/image/pekerja/' . htmlentities($post['lamp']);
				if (file_exists($lampiran)) {
					unlink($lampiran);
				}

				$data = array(
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => $file1['upload_data']['file_name'],
					'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} elseif (!empty($_FILES['gambar']['name'])) {
				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}


				$gambar = './assets_style/image/pekerja/' . htmlentities($post['gmbr']);
				if (file_exists($gambar)) {
					unlink($gambar);
				}

				$data = array(
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'sampul' => $file1['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} elseif (!empty($_FILES['lampiran']['name'])) {

				$this->upload->initialize($config);

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				$lampiran = './assets_style/image/pekerja/' . htmlentities($post['lamp']);
				if (file_exists($lampiran)) {
					unlink($lampiran);
				}

				// script uplaod file kedua
				$this->upload->do_upload('lampiran');
				$file2 = array('upload_data' => $this->upload->data());

				$data = array(
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			} else {
				$data = array(
					'id_kategori' => htmlentities($post['kategori']),
					'isbn' => htmlentities($post['isbn']),
					'title'  => htmlentities($post['title']),
					'pengarang' => htmlentities($post['pengarang']),
					'penerbit' => htmlentities($post['penerbit']),
					'thn_pekerja' => htmlentities($post['thn']),
					'isi' => $this->input->post('ket'),
					'jml' => htmlentities($post['jml']),
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			}

			$this->db->where('id_pekerja', htmlentities($post['edit']));
			$this->db->update('tbl_pekerja', $data);

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Pekerja Sukses !</p>
			</div></div>');
			redirect(base_url('data'));
		}
	}

	public function kategori()
	{

		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['kategori'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC");

		if (!empty($this->input->get('id'))) {
			$id = $this->input->get('id');
			$count = $this->M_Admin->CountTableId('tbl_kategori', 'id_kategori', $id);
			if ($count > 0) {
				$this->data['kat'] = $this->db->query("SELECT *FROM tbl_kategori WHERE id_kategori='$id'")->row();
			} else {
				echo '<script>alert("KATEGORI TIDAK DITEMUKAN");window.location="' . base_url('data/kategori') . '"</script>';
			}
		}

		$this->data['title_web'] = 'Data Kategori ';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('kategori/kat_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}
//buat ngedit proses kategorinya
	public function katproses()
	{
		if (!empty($this->input->post('tambah'))) {
			$post = $this->input->post();
			$data = array(
				'nama_kategori' => htmlentities($post['kategori']),
			);

			$this->db->insert('tbl_kategori', $data);


			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori'));
		}

		if (!empty($this->input->post('edit'))) {
			$post = $this->input->post();
			$data = array(
				'nama_kategori' => htmlentities($post['kategori']),
			);
			$this->db->where('id_kategori', htmlentities($post['edit']));
			$this->db->update('tbl_kategori', $data);


			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori'));
		}

		if (!empty($this->input->get('kat_id'))) {
			$this->db->where('id_kategori', $this->input->get('kat_id'));
			$this->db->delete('tbl_kategori');

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
			<p> Hapus Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori'));
		}
	}
}