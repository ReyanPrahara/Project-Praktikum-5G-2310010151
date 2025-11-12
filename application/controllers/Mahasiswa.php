<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Prodi_model'); // ✅ Tambahan: agar bisa ambil data prodi
    }

    public function index()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();
        $this->load->view('mahasiswa_view', $data);
    }

    public function tambah()
    {
        $data['prodi'] = $this->Prodi_model->lihatData(); // ✅ ambil semua data prodi
        $this->load->view('mahasiswa_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'NIM'       => $this->input->post('nim', TRUE),
            'nama_mhs'  => $this->input->post('nama_mhs', TRUE),
            'id_prodi'  => $this->input->post('id_prodi', TRUE) // ✅ ambil dari dropdown prodi
        ];

        $this->Mahasiswa_model->simpan($data);
        redirect('mahasiswa');
    }
    public function edit($id)
    {
    // Ambil semua data prodi untuk dropdown
        $data['prodi'] = $this->Prodi_model->lihatData();
    
    // Ambil data mahasiswa berdasarkan NIM atau ID
        $data['mahasiswa'] = $this->Mahasiswa_model->getByNIM($id);
    
    // Kirim data ke view
        $this->load->view('mahasiswa_edit', $data);
    }

    public function perbaharui($id)
    {
        $data = [
            'nama_mhs' => $this->input->post('nama_mhs', TRUE),
            'id_prodi' => $this->input->post('id_prodi', TRUE) // ambil dari dropdown
    ];

        $this->Mahasiswa_model->perbaharui($id, $data);
        redirect('mahasiswa');
    }

    public function hapus($nim)
    {
        $this->Mahasiswa_model->hapus($nim);
        redirect('mahasiswa');
    }

    public function cetak()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();
        $this->load->view('mahasiswa_print', $data);
}

}
