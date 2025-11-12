<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model {

    public function lihatData()
    {
        return $this->db->get('prodi')->result();
    }

    public function simpan($data)
    {
        return $this->db->insert('prodi', $data);
    }

    public function getById($id_prodi)
    {
        return $this->db->get_where('prodi', ['id_prodi' => $id_prodi])->row();
    }

    public function perbaharui($id_prodi, $data)
    {
        return $this->db->update('prodi', $data, ['id_prodi' => $id_prodi]);
    }

    public function hapus($id_prodi)
    {
        return $this->db->delete('prodi', ['id_prodi' => $id_prodi]);
    }
}
