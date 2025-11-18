<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //validasi jika user belum login
        $this->data['CI'] = &get_instance();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->model('M_login');
        $this->load->model('M_Admin');
    }

    public function index()
    {
        $this->data['title_web'] = 'Masuk';
        // masuk pertama kali di web
        $this->load->view('auth/login_view', $this->data);
    }
// perintah untuk membuat login
    public function auth()
    {
        $user = htmlspecialchars($this->input->post('user', TRUE), ENT_QUOTES); //aturan buat membaca sama tdknya sama yg didatabase
        $pass = htmlspecialchars($this->input->post('pass', TRUE), ENT_QUOTES);
        // auth
        //aturan baca user dibaca persis biar kaya didatabase
        $proses_login = $this->db->query("SELECT * FROM tbl_user WHERE user='$user' AND pass = md5('$pass')");
        $row = $proses_login->num_rows();
        if ($row > 0) {
            $hasil_login = $proses_login->row_array();

            // create session
            $this->session->set_userdata('masuk_sistem_rekam', TRUE); // sosha masuk sosha
            $this->session->set_userdata('level', $hasil_login['level']); //membaca levelnya apa
            $this->session->set_userdata('ses_id', $hasil_login['id_user']); // ngasilin yg sesuai
            $this->session->set_userdata('anggota_id', $hasil_login['anggota_id']);
// jika berhasil login masuk ke dashboard
            echo '<script>window.location="' . base_url() . 'dashboard";</script>';
        } else {
//jika login gagal ttp ke halaman itu
            echo '<script>alert("Login Gagal, Periksa Kembali Username dan Password Anda");
            window.location="' . base_url() . '"</script>';
        }
    }
// buat nampilin form
    public function regis()
    {
        $this->data['title_web'] = 'Daftar';
        $this->load->view('auth/regis_view', $this->data);
    }

    public function registrasi()
    {
        //buat bikin id anggota
        $id = $this->M_Admin->buat_kode('tbl_user', 'AG', 'id_user', 'ORDER BY id_user DESC LIMIT 1');
        $nama = htmlentities($this->input->post('name', TRUE));
        $user = htmlentities($this->input->post('username', TRUE));
        $tmp_lahir = htmlentities($this->input->post('tmp_lahir', TRUE));
        $tgl_lahir = htmlentities($this->input->post('tgl_lahir', TRUE));
        $email = htmlentities($this->input->post('email', TRUE));
        $level = 'Customer';
        $telepon = htmlentities($this->input->post('no_tlpn', TRUE));
        $alamat = htmlentities($this->input->post('alamat', TRUE));
        $jenkel = htmlentities($this->input->post('jenkel', TRUE));
        $pass = htmlentities($this->input->post('password', TRUE));
//buat memvalidasi data
//required : datanya harus terisi ga bole kosong
// trim : gabole ada spasinya
//valid email : email buat di validin kalo itu email @
//passconf - matches nyesuaiin sm yg dimau
        $this->form_validation->set_rules('name','Nama Lengkap','required');
        $this->form_validation->set_rules('username','Username','required');
        $this->form_validation->set_rules('tmp_lahir','Tempat Lahir','required');
        $this->form_validation->set_rules('tgl_lahir','Tanggal Lahir','required');
        $this->form_validation->set_rules('email','Email','trim|required|valid_email');
        $this->form_validation->set_rules('no_tlpn','No Telepon','required');
        $this->form_validation->set_rules('alamat','Alamat','required');
        $this->form_validation->set_rules('password','Password','required');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'trim|required|matches[password]');
//jika data yg di running itu ga bener ttp akan stay di form regist
        if ($this->form_validation->run() == FALSE) {
            $this->data['title_web'] = 'Daftar';
            $this->load->view('auth/regis_view', $this->data);
        } else { // tapi jika kondisinya lain dia akan manggil tabel user, user sm emailnya, trs bwhnya buat ngecek user sm emailnya udh pernah di pake apa blm
            $dd = $this->db->query("SELECT * FROM tbl_user WHERE user = '$user' OR email = '$email'");
            if ($dd->num_rows() > 0) {
                $this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
                <p> Gagal Update User : ' . $nama . ' !, Username / Email Anda Sudah Terpakai</p>
                </div></div>');
                redirect(base_url('login/regis'));
            } else { //untuk menginput foto
                $nmfile = time() . '-' . $_FILES['foto']['name']; //name : foto yg ditampilin didatabase nama fotonya
                $config['upload_path']          = './assets_style/image/'; //lokasi 
                $config['allowed_types']        = 'jpg|png|jpeg'; //buat jenisnya
                $config['file_name']             = $nmfile;
                $this->load->library('upload', $config); //mengupload ke databasenya
    
                //jika salah maka gagal
                if (!$this->upload->do_upload('foto')) { 
                    $error = array('error' => $this->upload->display_errors());
                    $this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-warning">
                            <p> Gagal Daftar User : ' . $nama . ' !, Gambar gagal diupload! </p>
                            </div></div>');
                    redirect(base_url('login/regis'));
                // upload semua data ke database
                } else {
                    $da = array('upload_data' => $this->upload->data());
                    $data = array(
                        'anggota_id' => $id,
                        'nama' => $nama,
                        'user' => $user,
                        'pass' => md5($pass),
                        'level' => $level,
                        'tempat_lahir' => $tmp_lahir,
                        'tgl_lahir' => $tgl_lahir,
                        'level' => $level,
                        'email' => $email,
                        'telepon' => $telepon,
                        'foto' => $nmfile,
                        'jenkel' => $jenkel,
                        'alamat' => $alamat,
                        'tgl_bergabung' => date('Y-m-d')
                    );
    // masukin ke tabel 
                    $this->db->insert('tbl_user', $data);
                    $this->_sendEmail($email);
                    $this->session->set_flashdata('pesan', '<div id="notifikasi"><div class="alert alert-success">
                            <p> Daftar User telah berhasil!</p>
                            </div></div>');
                    redirect(base_url('login'));
                }
            }
        }

        
    }

    private function _sendEmail($email)
    {

        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_user' => 'sigajah.aira@gmail.com',
            'smtp_pass' => 'phbwdrnloitvnrdj', //verifikasi 3 langkah
            'smtp_port' => 465,
            'mailtype'  => 'html',
            'charset'    => 'iso-8859-1',
            'wordwrap'   => TRUE,
            'newline'     => "\r\n"
        );
//minta data
        $this->load->library('email', $config);
        $this->email->from('sigajah.aira@gmail.com', 'SIGAJAH');
        $this->email->to($email);
        $this->email->subject('Pemberitahuan Pendaftaran Customer');
        $this->email->message('Silahkan login untuk melakukan transaksi : 
			<a href="' . site_url() . '" >Link</a>');

        if ($this->email->send()) {
            return true;
        } else {
            echo $this->email->print_debugger();
            die;
        }
    }

    public function logout()
    { //destroy : dirusak misal login trs mau logout dirusak
        $this->session->sess_destroy();
        echo '<script>window.location="' . base_url() . '";</script>';
    }
}