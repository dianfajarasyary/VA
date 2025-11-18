<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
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
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['title_web'] = 'Dashboard ';
		$this->data['count_pengguna'] = $this->db->query("SELECT * FROM tbl_user")->num_rows();
		$this->data['count_pekerja'] = $this->db->query("SELECT * FROM tbl_pekerja")->num_rows();
		$this->data['count_sewa'] = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
		JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE status_sewa = 'Disewa'")->num_rows();
		$this->data['count_kembali'] = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
		JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE status_sewa = 'Di Kembalikan'")->num_rows();
		$this->load->view('header_view', $this->data);
		$this->load->view('sidebar_view', $this->data);
		$this->load->view('dashboard_view', $this->data);
		$this->load->view('footer_view', $this->data);
	}
}