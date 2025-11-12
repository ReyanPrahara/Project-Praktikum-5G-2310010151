<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    // Fungsi menampilkan semua data mahasiswa beserta nama prodi
    public function lihatData()
    {
        // SELECT mahasiswa.*, prodi.nama_prodi 
        // FROM mahasiswa 
        // LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function metodeResult()
    {
        return $this->db->get('mahasiswa')->result();
    }

    public function metodeRow()
    {
        return $this->db->where('NIM', '2310010151')->get('mahasiswa')->row();
    }

    public function metodeResultArray()
    {
        return $this->db->get('mahasiswa')->result_array();
    }

    public function metodeRowArray()
    {
        return $this->db->where('NIM', '2310010151')->get('mahasiswa')->row_array();
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function getByNIM($nim)
    {
        return $this->db->get_where('mahasiswa', ['NIM' => $nim])->row();
    }

    public function perbaharui($nim, $data)
    {
        return $this->db->update('mahasiswa', $data, ['NIM' => $nim]);
    }

    public function hapus($nim)
    {
        return $this->db->delete('mahasiswa', ['NIM' => $nim]);
    }
}
