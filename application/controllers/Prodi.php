<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('user')) {
            redirect('auth', 'refresh');
        }

        $this->load->model('ProdiModel');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['prodi'] = $this->ProdiModel->getAll();

        $header['title'] = 'Program Studi';

        $this->load->view('layout/header', $header);
        $this->load->view('prodi/index', $data);
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $data = [
            'button' => 'Simpan',
            'action' => base_url('prodi/simpan')
        ];

        $header['title'] = 'Tambah Program Studi';

        $this->load->view('layout/header', $header);
        $this->load->view('prodi/form', $data);
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $data = [
            'prodi_name' => $this->input->post('prodi_name')
        ];

        $this->db->insert('prodi', $data);

        redirect('prodi');
    }

    public function ubah($id)
    {
        $data = [
            'button' => 'Update',
            'action' => base_url('prodi/update/'.$id),
            'prodi'  => $this->ProdiModel->getById($id)
        ];

        $header['title'] = 'Ubah Program Studi';

        $this->load->view('layout/header', $header);
        $this->load->view('prodi/form', $data);
        $this->load->view('layout/footer');
    }

    public function update($id)
    {
        $data = [
            'prodi_name' => $this->input->post('prodi_name')
        ];

        $this->db->where('prodi_id', $id);
        $this->db->update('prodi', $data);

        redirect('prodi');
    }

    public function hapus($id)
    {
        $this->db->where('prodi_id', $id);
        $this->db->delete('prodi');

        redirect('prodi');
    }
}