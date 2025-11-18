<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		//validasi jika user belum login
		$this->data['CI'] = &get_instance();
		$this->load->helper(array('form', 'url'));
		$this->load->model('M_Admin');
		$this->load->library(array('cart'));
		$this->load->library('CustomPDF');
		if ($this->session->userdata('masuk_sistem_rekam') != TRUE) {
			$url = base_url('login');
			redirect($url);
		}
	}
//buat bell notif
	public function cek_notif()
	{
		$data = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
		JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE tbl_status_pembayaran.status_pembayaran != 'Lunas' AND (status_sewa = 'Bekerja' OR status_sewa = 'Menunggu')")->num_rows();
		echo json_encode($data);
	}

	public function index()
	{
		$this->data['title_web'] = 'Data Sewa';
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$anggota_id = $this->session->userdata('anggota_id');
// nampilin data sewa buat pemilik admin customer dan pekerja
		if ($this->session->userdata('level') == 'Customer') {
			$this->data['sewa'] = $this->db->query(
				"SELECT DISTINCT `sewa_id`, tbl_sewa.anggota_id,
				`status_sewa`,`status_pembayaran`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali`
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				WHERE status_sewa = 'Menunggu' OR status_sewa = 'Bekerja' 
				AND tbl_sewa.anggota_id = '$anggota_id' ORDER BY sewa_id DESC"
			);
		} elseif ($this->session->userdata('level') == 'Admin' or $this->session->userdata('level') == 'Pemilik') {
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`,
				`status_sewa`,`status_pembayaran`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali`, `status_pembayaran`
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE (status_sewa = 'Menunggu' OR status_sewa = 'Bekerja') ORDER BY sewa_id DESC");
		} else {
			$this->data['sewa'] = $this->db->query(
				"SELECT DISTINCT `sewa_id`, tbl_sewa.anggota_id, `nama`,`anggota_id_pekerja`,
				`status_sewa`,`status_pembayaran`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali`
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				JOIN tbl_user ON tbl_user.anggota_id=tbl_sewa.anggota_id_pekerja 
				WHERE (tbl_status_pembayaran.status_pembayaran = 'Pembayaran Cash' OR tbl_status_pembayaran.status_pembayaran = 'Lunas') AND (status_sewa = 'Bekerja')
				AND tbl_sewa.anggota_id_pekerja = '$anggota_id' ORDER BY sewa_id DESC"
			);
		}

		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('sewa/sewa_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}
// laporan kerja
	public function kembali()
	{
		$this->data['title_web'] = 'Data Pengembalian';
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$anggota_id = $this->session->userdata('anggota_id');
		//ketika yg login customer, data yg dimunculkan adalah..
		// where : ketika kondisi nya tabel sewa status sewanya selesai atau dibatalkan, order by diurutkan dr yg terkecil smpe ke besar brdasarkan id sewa
		// customer hanya memunculkan pekerja yang dia sewa
		if ($this->session->userdata('level') == 'Customer') {
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`,`nama`, tbl_sewa.anggota_id_pekerja, 
				`status_sewa`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali` ,`tgl_lahir`,`jenkel`
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				JOIN tbl_user ON tbl_user.anggota_id=tbl_sewa.anggota_id_pekerja 
				WHERE tbl_sewa.anggota_id = '$anggota_id' AND (status_sewa = 'Selesai' OR status_sewa = 'Dibatalkan') 
				ORDER BY id_sewa DESC");
		// ketika login kondisinya admin atau pemilik dipanggil semua data (laporan)
		} elseif ($this->session->userdata('level') == 'Admin' or $this->session->userdata('level') == 'Pemilik') {
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`,`nama`,`jenkel`,`tgl_lahir`, tbl_sewa.anggota_id_pekerja, 
				`status_sewa`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				JOIN tbl_user ON tbl_user.anggota_id=tbl_sewa.anggota_id_pekerja  
				WHERE (status_sewa = 'Selesai' OR status_sewa = 'Dibatalkan') ORDER BY id_sewa DESC");
		} else {
			//ketika login kondisinya pekerja memunculkan data customer 
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`,`nama`, tbl_sewa.anggota_id,anggota_id_pekerja, 
				`status_sewa`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali` ,`tgl_lahir`,`jenkel`
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				JOIN tbl_user ON tbl_user.anggota_id=tbl_sewa.anggota_id 
				WHERE tbl_sewa.anggota_id_pekerja = '$anggota_id' AND (status_sewa = 'Selesai' OR status_sewa = 'Dibatalkan') 
				ORDER BY id_sewa DESC");
		}

		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('kembali/home', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function filterlaporan()
	{
		if ($this->session->userdata('level') == 'Admin' or $this->session->userdata('level') == 'Pemilik' or $this->session->userdata('level') == 'Customer') {
			$bulan = $this->input->post('bulan');
			$tahun = $this->input->post('tahun');
			$this->data['title_web'] = 'Data Pengembalian';
			$this->data['idbo'] = $this->session->userdata('ses_id');
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`,`nama`,`jenkel`,`tgl_lahir`, tbl_sewa.anggota_id_pekerja, 
				`status_sewa`, `tgl_sewa`, `lama_sewa`, `jam_mulai`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				JOIN tbl_user ON tbl_user.anggota_id=tbl_sewa.anggota_id_pekerja  
				WHERE (status_sewa = 'Selesai' OR status_sewa = 'Dibatalkan') AND MONTH(tgl_kembali)=$bulan AND YEAR(tgl_kembali)=$tahun ORDER BY id_sewa DESC");

			$this->load->view('header_view', $this->data);
			$this->load->view('sidebar_view', $this->data);
			$this->load->view('kembali/home', $this->data);
			$this->load->view('footer_view', $this->data);
		} else {
			echo '<script>alert("DETAIL TIDAK DITEMUKAN");window.location="' . base_url('dashboard') . '"</script>';
		}
	}

	public function sewa()
	{
		// nop untuk mbikin kode sewa
		//idbo ngeload yg lg login saat ini
		// tabel user memanggil meng gate dr model m_admin
		// pekerja = mengambil data dari tabel user yang levelnya pekerja dan manggil id customer bukan anggota id pekerja dr tabel sewa
		// yg ditampilkan hanya yg status sewanya bekerja atau menunggu
		$this->data['nop'] = $this->M_Admin->buat_kode('tbl_sewa', 'SW', 'id_sewa', 'ORDER BY id_sewa DESC LIMIT 1');
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['user'] = $this->M_Admin->get_table('tbl_user');
		$this->data['pekerja'] =  $this->db->query("SELECT * FROM `tbl_user` WHERE level='Pekerja' AND tbl_user.status='Aktif'
													AND anggota_id NOT IN (SELECT anggota_id_pekerja FROM tbl_sewa 
													JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
													WHERE status_sewa='Bekerja' OR status_sewa = 'Menunggu')");
// judul
		$this->data['title_web'] = 'Tambah Sewa ';
//buat ngeload viewnya
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('sewa/tambah_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function hapussewa()
	{
		//buat nampilin data sewa
		$sewa_id = $this->input->get('sewa_id');
		$this->db->query("DELETE FROM tbl_sewa WHERE sewa_id='$sewa_id'");
		$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
		<p> Data sewa telah berhasil dihapus!</p>
		</div></div>');
		redirect(base_url('transaksi'));
	}

	public function detailsewa()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$id = $this->uri->segment('3');
		if ($this->session->userdata('level') == 'Customer') {
			//manggil data yg dihitung pas nyewa 4 8 jam
			$count = $this->db->get_where('tbl_sewa', [
				'sewa_id' => $id,
				'anggota_id' => $this->session->userdata('anggota_id')
			])->num_rows();
			if ($count > 0) {
				$this->data['sewa'] = $this->db->query(
					"SELECT DISTINCT `sewa_id`, tbl_sewa.id_status_sewa,
				`anggota_id`, `status_sewa`,tbl_sewa.id_status_pembayaran,
				`tgl_sewa`, `lama_sewa`, `jam_mulai`, `bukti_bayar`,
				`tgl_balik`, `tgl_kembali`,`total_bayar`,
				`metode_pembayaran` , `status_pembayaran`,`keterangan_pembayaran`,`bukti_bayar`
				FROM tbl_sewa 
				JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				WHERE sewa_id = ? AND anggota_id =?",
				//manggil sesuai id yg sedang dipilih
					array($id, $this->session->userdata('anggota_id'))
				)->row();
			}
		} else {
			//selain customer untuk tampilan detail sewa
			$count = $this->M_Admin->CountTableId('tbl_sewa', 'sewa_id', $id);
			if ($count > 0) {
				$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`, 
				tbl_sewa.anggota_id, `status_sewa`,tbl_sewa.id_status_pembayaran, 
				`tgl_sewa`, `lama_sewa`, `jam_mulai`, tbl_sewa.id_status_sewa,
				`tgl_balik`, `tgl_kembali`, `total_bayar`, `bukti_bayar`,
				`metode_pembayaran` , `status_pembayaran` ,`keterangan_pembayaran`,`bukti_bayar` 
				FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
				WHERE sewa_id = '$id'")->row();
			}
		}
		$this->data['sidebar'] = 'kembali';
		$this->data['title_web'] = 'Detail Sewa';
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('sewa/detail', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function update_sewa()
	{
		$sewa_id = $this->input->post('sewa_id');
//buat manggil email
		$dt = $this->db->query("SELECT email FROM tbl_user JOIN tbl_sewa ON tbl_sewa.anggota_id_pekerja=tbl_user.anggota_id WHERE sewa_id='$sewa_id'")->row();
//konfimasi pembayaran
		$id_pembayaran = $this->input->post('id_status_pembayaran');
		if ($id_pembayaran == 5) {
			//blm masukin bukti masih dihalaman customer kalo udh msk ke admin
			$notif = 'customer';
		} else {
			$notif = 'admin';
		}
		$sewaid = $this->input->post('sewa_id');
		$ket_pembayaran = $this->input->post('keterangan_pembayaran');
		$id_status_sewa = $this->input->post('id_status_sewa');
		$data = array(
			'id_status_pembayaran' => $id_pembayaran,
			'keterangan_pembayaran' => $ket_pembayaran,
			'id_status_sewa' => $id_status_sewa,
			'notif' => $notif
		);

		$this->db->where('sewa_id', $sewaid);
		$this->db->update('tbl_sewa', $data);
		//status ganti ngirim email
		if (($id_pembayaran == '3' and $id_status_sewa == '2') or ($id_pembayaran == '4' and $id_status_sewa == '2')) {
			$this->_sendEmail($dt->email);
		}

		$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
						<p> Data sewa telah berhasil diubah!</p>
						</div></div>');
		redirect(base_url('transaksi/detailsewa/' . $sewa_id));
	}


	public function kembalisewa()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$id = $this->uri->segment('3');
		$count = $this->M_Admin->CountTableId('tbl_sewa', 'sewa_id', $id);
		//exit(var_dump($count));
		if ($count > 0) {
			$this->data['sewa'] = $this->db->query("SELECT DISTINCT `sewa_id`, 
			`anggota_id`, `status_sewa`, 
			`tgl_sewa`, `lama_sewa`, `jam_mulai`,
			`tgl_balik`, `tgl_kembali`, `metode_pembayaran` 
			FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
			JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran 
			WHERE sewa_id = '$id'")->row();
		} else {
			echo '<script>alert("DETAIL TIDAK DITEMUKAN");window.location="' . base_url('transaksi') . '"</script>';
		}
		$this->data['title_web'] = 'Kembali Sewa Pekerja ';
		$this->data['rating'] = $this->M_Admin->get_rating();
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('sewa/kembali', $this->data);
		$this->load->view('footer_view', $this->data);
	}

	public function prosessewa()
	{
		$post = $this->input->post();

		if (!empty($post['tambah'])) {

			$tgl = $post['tgl'];
			$tgl2 = date('Y-m-d', strtotime('+' . $post['lama'] . ' days', strtotime($tgl)));

			$hasil_cart = array_values(unserialize($this->session->userdata('cart')));
			if ($post['metode_pembayaran'] == 'Cash') {
				$metode_pembayaran = '3';
			} else {
				$metode_pembayaran = '1'; //proses menunggu
			}
			foreach ($hasil_cart as $isi) {
				$id_pekerja = $isi['anggota_id'];
				$metodepemb = htmlentities($post['metode_pembayaran']);
				$data[] = array(
					'sewa_id' => htmlentities($post['nosewa']),
					'anggota_id' => htmlentities($post['anggota_id']),
					'anggota_id_pekerja' => $id_pekerja,
					'tgl_sewa' => htmlentities($post['tgl']),
					'jam_mulai' => htmlentities($post['jam']),
					'lama_sewa' => htmlentities($post['lama']),
					'metode_pembayaran' => $metodepemb,
					'total_bayar' =>  $isi['tarif'] * htmlentities($post['lama']),
					'id_status_pembayaran'  => $metode_pembayaran,
					'tgl_kembali'  => '0',
					'notif'  => 'admin',
				);
				//ngirim email baru kl dh selese nyewa
				$m = $this->db->query("SELECT email FROM tbl_user WHERE anggota_id='$id_pekerja'")->row()->email;
				$this->_sendEmailSewaBaru($m, $metodepemb);
			}
			//masukin database cart (keranjang tambah sewa)
			$total_array = count($data);
			if ($total_array != 0) {
				$this->db->insert_batch('tbl_sewa', $data);
				$cart = array_values(unserialize($this->session->userdata('cart')));
				for ($i = 0; $i < count($cart); $i++) {
					unset($cart[$i]);
				}
			}

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Sewa Pekerja Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi/detailsewa/' . $post['nosewa']));
		}

		if ($this->input->get('sewa_id')) {
			$this->M_Admin->delete_table('tbl_sewa', 'sewa_id', $this->input->get('sewa_id'));

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
			<p>  Hapus Transaksi Sewa Pekerja Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi'));
		}
//set kembalikan pekerja 
		if ($this->input->post('kembali')) {
			$id = $this->input->post('id_sewa');
			$email = $this->input->post('email');
			$rating = $this->input->post('rating');
			$kritik = $this->input->post('kritik');
			$anggota_id_pekerja = $this->input->post('anggota_id_pekerja');
			$saran = $this->input->post('saran');
			$sewa = $this->db->query("SELECT  * FROM tbl_sewa WHERE sewa_id = '$id'");
			if ($this->input->post('bukti_bayar')) {
				// setting konfigurasi upload
				$nmfile = time() . '-' . $_FILES['bukti_bayar']['name'];
				$config['upload_path']          = './assets_style/image/buktitransfer/';
				$config['allowed_types']        = 'jpg|png|jpeg';
				$config['file_name'] 			= $nmfile;
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('bukti_bayar')) {
					exit(var_dump("a"));
					//$error = array('error' => $this->upload->display_errors());

					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
							<p> ' . $this->upload->display_errors() . ' </p>
							</div></div>');
					redirect(base_url('transaksi/kembalisewa/' . $id_sewa));
				} else {
					$data = array(
						'id_status_sewa' => 3,
						'id_rating'  => $rating,
						'kritik'  => $kritik,
						'saran'  => $saran,
						'bukti_bayar'  => $nmfile,
						'tgl_kembali'  => date('Y-m-d'),
						'notif'  => 'admin',
					);
//update database
					$total_array = count($data);
					if ($total_array != 0) {
						$this->db->where('sewa_id', $id);
						$this->db->update('tbl_sewa', $data);
					}

					$this->_sendEmail($email);
					$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
				<p> Sewa Pekerja Selesai !</p>
				</div></div>');
					redirect(base_url('transaksi'));
				}
			} else {
				$data = array(
					'id_status_sewa' => 3,
					'id_rating'  => $rating,
					'kritik'  => $kritik,
					'saran'  => $saran,
					'tgl_kembali'  => date('Y-m-d'),
					'notif'  => 'admin',
				);

				$total_array = count($data);
				if ($total_array != 0) {
					$this->db->where('sewa_id', $id);
					$this->db->update('tbl_sewa', $data);
				}

				$this->_sendEmail($email);
				$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
			<p> Sewa Pekerja Selesai !</p>
			</div></div>');
				redirect(base_url('transaksi'));
			}
		}
	}

	private function _sendEmail($email)
	{

		$config = array(
			'protocol'  => 'smtp',
			'smtp_host' => 'ssl://smtp.googlemail.com',
			'smtp_user' => 'sigajah.aira@gmail.com',
			'smtp_pass' => 'phbwdrnloitvnrdj',
			'smtp_port' => 465,
			'mailtype'  => 'html',
			'charset'    => 'iso-8859-1',
			'wordwrap'   => TRUE,
			'newline'     => "\r\n"
		);

		$this->load->library('email', $config);
		$this->email->from('sigajah.aira@gmail.com', 'SIGAJAH');
		$this->email->to($email);
		$this->email->subject('Pemberitahuan Pengembalian Pekerja');
		$this->email->message('Silahkan login untuk melihat detail pengembalian : 
			<a href="' . site_url() . '" >Link</a>');

		if ($this->email->send()) {
			return true;
		} else {
			echo $this->email->print_debugger();
			die;
		}
	}

	private function _sendEmailSewaBaru($email, $metodepemb)
	{

		$config = array(
			'protocol'  => 'smtp',
			'smtp_host' => 'ssl://smtp.googlemail.com',
			'smtp_user' => 'sigajah.aira@gmail.com',
			'smtp_pass' => 'phbwdrnloitvnrdj',
			'smtp_port' => 465,
			'mailtype'  => 'html',
			'charset'    => 'iso-8859-1',
			'wordwrap'   => TRUE,
			'newline'     => "\r\n"
		);

		$this->load->library('email', $config);
		$this->email->from('sigajah.aira@gmail.com', 'SIGAJAH');
		$this->email->to($email);
		$this->email->subject('Pemberitahuan Sewa Baru Masuk!');
		$this->email->message('Anda mendapatkan pemberitahuan tentang sewa baru dengan metode pembayaran ' . $metodepemb . '. Silahkan login untuk melihat detail sewa : 
			<a href="' . site_url() . '" >Link</a>');

		if ($this->email->send()) {
			return true;
		} else {
			echo $this->email->print_debugger();
			die;
		}
	}

	public function result()
	{
		$user = $this->M_Admin->get_tableid_edit('tbl_user', 'anggota_id', $this->input->post('kode_anggota'));
		error_reporting(0);
		if ($user->nama != null) {
			echo '<table class="table table-striped">
						<tr>
							<td>Nama Anggota</td>
							<td>:</td>
							<td>' . $user->nama . '</td>
						</tr>
						<tr>
							<td>Telepon</td>
							<td>:</td>
							<td>' . $user->telepon . '</td>
						</tr>
						<tr>
							<td>E-mail</td>
							<td>:</td>
							<td>' . $user->email . '</td>
						</tr>
						<tr>
							<td>Alamat</td>
							<td>:</td>
							<td>' . $user->alamat . '</td>
						</tr>
						<tr>
							<td>Level</td>
							<td>:</td>
							<td>' . $user->level . '</td>
						</tr>
					</table>';
		} else {
			echo 'Anggota Tidak Ditemukan !';
		}
	}
// buat yg gada di tabel user buat pekerja, tarif deskripsi dll.
	public function pekerja()
	{
		$id = $this->input->post('kode_pekerja');
		$lama = $this->input->post('lama');

		$row = $this->db->query("SELECT * FROM tbl_pekerja as p right join tbl_user as u on p.anggota_id=u.anggota_id WHERE u.anggota_id ='$id'");
		//exit(var_dump($row->result()));
		if ($row->num_rows() > 0) {
			$tes = $row->row();
			$item = array(
				'id'      => $id,
				'quantity' => '1',
				'anggota_id' => $tes->anggota_id,
				'tarif' => $tes->tarif,
				'name'    => $tes->nama,
				'lama'    => $lama
			);
			if (!$this->session->has_userdata('cart')) {
				$cart = array($item);
				$this->session->set_userdata('cart', serialize($cart));
			} else {
				$index = $this->exists($id);
				$cart = array_values(unserialize($this->session->userdata('cart')));
				if ($index == -1) {
					array_push($cart, $item);
					$this->session->set_userdata('cart', serialize($cart));
				} else {
					$cart[$index]['quantity']++;
					$this->session->set_userdata('cart', serialize($cart));
				}
			}
		} else {
			//exit(var_dump('a'));
		}
	}

	public function pekerja_list()
	{
?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Anggota</th>
            <th>Nama Pekerja</th>
            <th>Tarif/Jam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
				$where = array(
					'level' => 'Pemilik'
				);
				$rekening = $this->M_Admin->get_where($where)->rekening;
				$no = 1;
				$lm = 0;
				$lama = $this->uri->segment('3');
				foreach (array_values(unserialize($this->session->userdata('cart'))) as $items) {
					$lm = +$items['tarif'];
				?>
        <tr>
            <td><?= $no; ?></td>
            <td><?= $items['anggota_id']; ?></td>
            <td><?= $items['name']; ?></td>
            <td><?= "Rp " . number_format($items['tarif'], 2, ',', '.'); ?></td>
            <td style="width:17%">
                <a href="javascript:void(0)" id="delete_pekerja<?= $no; ?>" data_<?= $no; ?>="<?= $items['id']; ?>"
                    class="btn btn-danger btn-sm">
                    <i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <script>
        $(document).ready(function() {
            $("#delete_pekerja<?= $no; ?>").click(function(e) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('transaksi/del_cart'); ?>",
                    data: 'kode_pekerja=' + $(this).attr("data_<?= $no; ?>"),
                    beforeSend: function() {},
                    success: function(html) {
                        $("#tampil").html(html);
                    }
                });
            });
        });
        </script>
        <?php $no++;
				} ?>
        <!-- <tr>
            <td>Total Bayar</td>
            <td colspan="4"><?= "Rp " . number_format($lama * $lm, 2, ',', '.') ?></td>
        </tr>
        <tr>
            <td colspan="5">Jika anda memilih Pembayaran dengan <b>Metode Transfer</b>, silahkan transfer jumlah bayar
                ke Rekening <b><?= $rekening ?></b></td>
        </tr>
        <tr>
            <td colspan="5">Jika memilih Pembayaran dengan <b>Metode Cash</b>, silahkan melalukan pembayaran secara cash
                ke pekerja sesuai nominal diatas. Pastikan anda menerima nota dari pekerja</td>
        </tr> -->
    </tbody>
</table>
<?php foreach (array_values(unserialize($this->session->userdata('cart'))) as $items) { ?>
<input type="hidden" value="<?= $items['id']; ?>" name="idpekerja[]">
<?php } ?>
<div id="tampil"></div>
<?php
	}

	public function uploadbukti()
	{
		$id_sewa = $this->input->post('id_sewa');
		// setting konfigurasi upload
		$nmfile = time() . '-' . $_FILES['bukti']['name'];
		$config['upload_path']          = './assets_style/image/buktitransfer/';
		$config['allowed_types']        = 'jpg|png|jpeg';
		$config['file_name'] 			= $nmfile;
		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('bukti')) {
			$error = array('error' => $this->upload->display_errors());

			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
						<p> Gambar gagal diupload! </p>
						</div></div>');
			redirect(base_url('transaksi/detailsewa/' . $id_sewa));
		} else {
			$q = $this->db->QUERY("SELECT * from tbl_sewa WHERE sewa_id='$id_sewa'");
			if ($q->num_rows() >= 1) {
				if (file_exists("./assets_style/image/buktitransfer/" . $q->row()->bukti_bayar)) {
					unlink("./assets_style/image/buktitransfer/" . $q->row()->bukti_bayar);
				}
			}
			$da = array('upload_data' => $this->upload->data());
			$data = array(
				'bukti_bayar' => $nmfile,
				'id_status_pembayaran' => 2,
				'notif' => 'admin'
			);
			$this->M_Admin->update_table('tbl_sewa', 'sewa_id', $id_sewa, $data);
			$this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
						<p> Upload bukti transfer telah berhasil !</p>
						</div></div>');
			redirect(base_url('transaksi/detailsewa/' . $id_sewa));
		}
	}
//cetak bukti
	public function buktikembali()
	{
		$id_sewa = $this->input->get('sewa');
		$data = $this->M_Admin->get_sewa($id_sewa);
		//exit(json_encode($data));

		$pdf = new FPDF('P', 'mm', array(90, 190));
		$pdf->AddPage();
		//$pdf->SetMargins(5,5);

		foreach ($data as $d) {

			$pdf->SetFont('Arial', 'B', 12);
			//$pdf->Image('assets_style/image/kop.jpg',5,5,70,10);
			$pdf->Cell(70, 0, 'CV AIRA PATRA',  0, 1, 'C');
			$pdf->Ln(4);
			$pdf->SetFont('Arial', 'B', 7);
			$pdf->Cell(70, 0, 'Jl. Papandayan No.22, Kec. Cilacap Tengah, Kab. Cilacap, 53212',  0, 1, 'C');
			$pdf->Ln(3);
			$pdf->Cell(70, 0, 'TELEPON : 0813-2771-8183',  0, 1, 'C');

			$pdf->SetLineWidth(1);
			$pdf->Line(6, 20, 85, 20);
			$pdf->SetLineWidth(0);
			$pdf->Line(7, 21, 85, 21);
			$pdf->Cell(10, 2, '', 0, 1);

			$pdf->SetFont('Arial', 'BU', 10);
			$pdf->Ln(10);
			$NILAI = '02';
			$pdf->Cell(70, 0, 'TANDA TERIMA SEWA PEKERJA', 0, 1, 'C');

			$pdf->SetFont('Arial', 'B', 10);
			$pdf->Ln(10);
			$pdf->Cell(70, 0, 'NO: ' . $d['sewa_id'] . '', 0, 1, 'R');

			// $pdf->SetFont('Arial', '', 12);
			// $pdf->Ln(10);
			// $pdf->Cell(70, 0, 'AAA', 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(10);
			$pdf->Cell(70, 0, 'Kepada Yth. :', 0, 1, 'L');

			$pdf->SetFont('Arial', '', 14);
			$pdf->Ln(6);
			$pdf->Cell(70, 0, $d['nama'] . ' - ' . $d['anggota_id'], 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(10);
			$pdf->Cell(70, 0, 'Dengan ini kami beritahukan, bahwa Anda', 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(5);
			$pdf->Cell(70, 0, 'telah melakukan sewa pekerja:', 0, 1, 'L');

			$qw = $this->db->query("SELECT anggota_id_pekerja, nama from tbl_sewa as s join tbl_user as u on u.anggota_id=s.anggota_id_pekerja WHERE s.sewa_id='" . $d['sewa_id'] . "'")->result();
			foreach ($qw as $isi) {
			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(5);
			$pdf->Cell(30, 0, 'Nama', 0, 0, 'L');
			$pdf->Cell(30, 0, $isi->nama, 0, 0, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(5);
			$pdf->Cell(30, 0, 'Kode Pekerja', 0, 0, 'L');
			$pdf->Cell(40, 0, $isi->anggota_id_pekerja, 0, 1, 'L');
			}
			$pdf->Ln(5);
			$pdf->Cell(30, 0, 'Tanggal Sewa', 0, 0, 'L');
			$pdf->Cell(15, 0, date('d-m-Y', strtotime($d['tgl_sewa'])), 0, 0, 'L');

			$pdf->Ln(5);
			$pdf->Cell(30, 0, 'Tanggal Kembali', 0, 0, 'L');
			$pdf->Cell(40, 0, date('d-m-Y', strtotime($d['tgl_kembali'])), 0, 1, 'L');

			$pdf->Ln(8);
			$pdf->Cell(70, 0, 'Telah menyelesaikan pekerjaan dengan :', 0, 1, 'L');

			$pdf->Ln(5);
			$pdf->Cell(25, 0, 'Rating', 0, 0, 'L');
			$pdf->SetFont('Arial', 'B', 10);
			$pdf->Cell(45, 0, $d['rating'], 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(5);
			$pdf->Cell(25, 0, 'Kritik', 0, 0, 'L');
			$pdf->SetFont('Arial', 'B', 10);
			$pdf->Cell(45, 0, $d['kritik'], 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(5);
			$pdf->Cell(25, 0, 'Saran', 0, 0, 'L');
			$pdf->SetFont('Arial', 'B', 10);
			$pdf->Cell(45, 0, $d['saran'], 0, 1, 'L');

			$pdf->SetFont('Arial', '', 10);
			$pdf->Ln(15);
			$pdf->Cell(70, 0, 'Cilacap,   ' . date('d/m/Y', strtotime($d['tgl_kembali'])), 0, 1, 'R');

			$pdf->Ln(8);
			$pdf->Cell(35, 0, '', 0, 0, 'C');
			$pdf->Cell(35, 0, 'CV AIRA PATRA', 0, 1, 'C');

			$pdf->Ln(10);
			$pdf->SetFont('Arial', 'U', 10);
			$pdf->Cell(35, 0, '', 0, 0, 'C');
			$pdf->Cell(35, 0, '( ' . 'ttd' . ' )', 0, 1, 'C');
			$pdf->Output();
		}
	}

	public function del_cart()
	{
		error_reporting(0);
		$id = $this->input->post('kode_pekerja');
		$index = $this->exists($id);
		$cart = array_values(unserialize($this->session->userdata('cart')));
		unset($cart[$index]);
		$this->session->set_userdata('cart', serialize($cart));
		// redirect('jual/tambah');
		echo '<script>$("#result_pekerja").load("' . base_url('transaksi/pekerja_list') . '");</script>';
	}

	private function exists($id)
	{
		$cart = array_values(unserialize($this->session->userdata('cart')));
		//exit(var_dump($cart));
		for ($i = 0; $i < count($cart); $i++) {
			if ($cart[$i]['id'] == $id) {
				return $i;
			}
		}
		return -1;
	}
}