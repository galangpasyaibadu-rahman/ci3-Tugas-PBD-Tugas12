
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Database, session, dan form validation
        // sudah dimuat melalui autoload.php.
        $this->load->helper(array('form', 'url'));
    }

    // ==================================
    // LOGIN
    // ==================================
    public function login()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $email = strtolower(trim($this->input->post('email')));
        $password = $this->input->post('password');

        $user = $this->db->get_where(
            'users',
            array('email' => $email)
        )->row();

        if ($user && password_verify($password, $user->password)) {

            // Regenerasi session setelah login berhasil
            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'user_id'      => $user->id,
                'user_name'    => $user->name,
                'user_email'   => $user->email,
                'is_logged_in' => TRUE
            ));

            redirect('dashboard');
            return;
        }

        $this->session->set_flashdata(
            'error',
            'Email atau password salah!'
        );

        redirect('login');
    }


    // ==================================
    // REGISTRASI
    // ==================================
    public function register()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules(
            'name',
            'Nama',
            'required|trim|min_length[3]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        $this->form_validation->set_rules(
            'passconf',
            'Konfirmasi Password',
            'required|matches[password]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        $email = strtolower(trim($this->input->post('email')));

        // Memeriksa email yang sudah terdaftar
        $cek = $this->db->get_where(
            'users',
            array('email' => $email)
        )->row();

        if ($cek) {
            $this->session->set_flashdata(
                'error',
                'Email sudah terdaftar!'
            );

            redirect('register');
            return;
        }

        // Menyimpan data pengguna
        $data = array(
            'name' => $this->input->post('name', TRUE),
            'email' => $email,
            'password' => password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            )
        );

        $this->db->insert('users', $data);

        $this->session->set_flashdata(
            'success',
            'Registrasi berhasil. Silakan login.'
        );

        redirect('login');
    }


    // ==================================
    // FORGOT PASSWORD
    // ==================================
    public function forgot_password()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/forgot_password');
            return;
        }

        $email = strtolower(trim($this->input->post('email')));

        $user = $this->db->get_where(
            'users',
            array('email' => $email)
        )->row();

        if (!$user) {
            $this->session->set_flashdata(
                'error',
                'Email tidak terdaftar!'
            );

            redirect('forgot-password');
            return;
        }

        // Membuat token acak
        $token = bin2hex(random_bytes(32));

        // Token berlaku selama 1 jam
        $expired = date(
            'Y-m-d H:i:s',
            time() + 3600
        );

        $this->db->where('id', $user->id);

        $this->db->update('users', array(
            'reset_token' => $token,
            'reset_expires_at' => $expired
        ));

        // Link reset untuk pengujian lokal
        $reset_link = site_url(
            'reset-password/' . $token
        );

        $this->session->set_flashdata(
            'success',
            'Link reset password berhasil dibuat.'
        );

        $this->session->set_flashdata(
            'reset_link',
            $reset_link
        );

        redirect('forgot-password');
    }


    // ==================================
    // RESET PASSWORD
    // ==================================
    public function reset_password($token = NULL)
    {
        if (empty($token)) {
            redirect('forgot-password');
            return;
        }

        $user = $this->db->get_where(
            'users',
            array('reset_token' => $token)
        )->row();

        // Memeriksa token dan masa berlaku
        if (
            !$user ||
            empty($user->reset_expires_at) ||
            strtotime($user->reset_expires_at) < time()
        ) {
            $this->session->set_flashdata(
                'error',
                'Token tidak valid atau sudah kedaluwarsa!'
            );

            redirect('forgot-password');
            return;
        }

        $this->form_validation->set_rules(
            'password',
            'Password Baru',
            'required|min_length[6]'
        );

        $this->form_validation->set_rules(
            'passconf',
            'Konfirmasi Password',
            'required|matches[password]'
        );

        if ($this->form_validation->run() === FALSE) {

            $data['token'] = $token;

            $this->load->view(
                'auth/reset_password',
                $data
            );

            return;
        }

        // Membuat hash password baru
        $password_baru = password_hash(
            $this->input->post('password'),
            PASSWORD_DEFAULT
        );

        $this->db->where('id', $user->id);

        $this->db->update('users', array(
            'password' => $password_baru,
            'reset_token' => NULL,
            'reset_expires_at' => NULL
        ));

        $this->session->set_flashdata(
            'success',
            'Password berhasil diubah. Silakan login.'
        );

        redirect('login');
    }


    // ==================================
    // LOGOUT
    // ==================================
    public function logout()
    {
        // Menghapus seluruh session
        $this->session->sess_destroy();

        redirect('login');
    }

}
