
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper('url');

        // Cek session login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }
    }

    public function index()
    {
        // Mencegah halaman tersimpan di cache browser
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: 0');

        // Mengambil data pengguna dari session
        $data['nama'] = $this->session->userdata('user_name');
        $data['email'] = $this->session->userdata('user_email');

        // Memanggil halaman dashboard
        $this->load->view('auth/dashboard', $data);
    }
}
