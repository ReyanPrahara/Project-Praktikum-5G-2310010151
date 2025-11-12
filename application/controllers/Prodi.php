<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('prodi_view', $data);
    }

    public function tambah()
    {
        $this->load->view('prodi_tambah');
    }

    public function simpan()
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi', TRUE),
            'nama_prodi' => $this->input->post('nama_prodi', TRUE)
        ];
        $this->Prodi_model->simpan($data);
        redirect('prodi');
    }

    public function edit($id_prodi)
    {
        $data['prodi'] = $this->Prodi_model->getById($id_prodi);
        $this->load->view('prodi_edit', $data);
    }

    public function perbaharui($id_prodi)
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi', TRUE),
            'nama_prodi' => $this->input->post('nama_prodi', TRUE)
        ];
        $this->Prodi_model->perbaharui($id_prodi, $data);
        redirect('prodi');
    }

    public function hapus($id_prodi)
    {
        $this->Prodi_model->hapus($id_prodi);
        redirect('prodi');
    }
}
