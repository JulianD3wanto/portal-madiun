<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Polling extends CI_Controller {

    // Controller
$data['isBootstrap5'] = true; // Set true jika diperlukan
$this->load->view('your_view_file', $data);
    public function index() {
        $data['title'] = 'Infografis - Informasi Data';
        $data['description'] = description();
        $data['keywords'] = keywords();

        // Ambil data dari tabel infografis
        $data['infografis'] = $this->model_utama->get_infografis(array('aktif' => 'Y'));

        // Load template dan view
        $this->template->load('administrator/template', 'administrator/mod_infografis/view_infografis', $data);
    }

    public function tambah_infografis() {
        $data['title'] = 'Tambah Infografis';
        $config['upload_path'] = './uploads/infografis/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048; // Maksimum ukuran file 2MB

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            $data = array(
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'gambar' => $this->upload->data('file_name'),
                'aktif' => $this->input->post('aktif')
            );
            $this->model_utama->insert('infografis', $data);
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
            redirect('polling'); // Kembali ke halaman utama infografis
        } else {
            // Tampilkan error upload
            $data['error'] = $this->upload->display_errors();
            $this->template->load('administrator/template', 'administrator/mod_infografis/view_infografis_tambah', $data);
        }
    }

    public function edit_infografis($id) {
        $data['title'] = 'Edit Infografis';
        $config['upload_path'] = './uploads/infografis/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            $gambar = $this->upload->data('file_name');
        } else {
            $gambar = $this->input->post('gambar_lama'); // Gunakan gambar lama jika tidak ada file baru
        }

        $data = array(
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'gambar' => $gambar,
            'aktif' => $this->input->post('aktif')
        );

        $where = array('id' => $id); // Gunakan kolom ID
        $this->model_utama->update('infografis', $data, $where);
        $this->session->set_flashdata('success', 'Data berhasil diupdate!');
        redirect('polling');
    }

    public function delete_infografis($id) {
        $where = array('id' => $id); // Gunakan kolom ID
        $this->model_utama->delete('infografis', $where);
        $this->session->set_flashdata('success', 'Data berhasil dihapus!');
        redirect('polling');
    }
}
