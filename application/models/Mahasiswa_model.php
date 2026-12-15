<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('mahasiswa')
            ->row();
    }

    public function update_data($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('mahasiswa', $data);
    }
}
