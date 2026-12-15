<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $this->load->view('mahasiswa/index');
    }

    public function get_mahasiswa($id = NULL)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            $this->json_response(array('error' => 'Data tidak ditemukan'));
            return;
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);
        if (!$mahasiswa) {
            $this->json_response(array('error' => 'Data tidak ditemukan'));
            return;
        }

        $this->json_response($mahasiswa);
    }

    public function update()
    {
        $id = $this->input->post('id');
        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        $id = is_string($id) ? trim($id) : '';
        $nim = is_string($nim) ? trim($nim) : '';
        $nama = is_string($nama) ? trim($nama) : '';
        $email = is_string($email) ? trim($email) : '';

        if (
            !ctype_digit($id) ||
            (int) $id < 1 ||
            $nim === '' ||
            $nama === '' ||
            $email === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $this->json_response(array(
                'status' => false,
                'pesan' => 'Data tidak valid',
                'csrfHash' => $this->security->get_csrf_hash()
            ));
            return;
        }

        if (!$this->Mahasiswa_model->get_by_id($id)) {
            $this->json_response(array(
                'status' => false,
                'pesan' => 'Data mahasiswa tidak ditemukan',
                'csrfHash' => $this->security->get_csrf_hash()
            ));
            return;
        }

        $updated = $this->Mahasiswa_model->update_data($id, array(
            'nim' => $nim,
            'nama' => $nama,
            'email' => $email
        ));

        $this->json_response(array(
            'status' => (bool) $updated,
            'pesan' => $updated
                ? 'Data berhasil diperbarui'
                : 'Data gagal diperbarui',
            'csrfHash' => $this->security->get_csrf_hash()
        ));
    }

    private function json_response($data)
    {
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
