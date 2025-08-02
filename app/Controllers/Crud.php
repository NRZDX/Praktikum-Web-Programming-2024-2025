<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\ResponseInterface;

class Crud extends BaseController
{
    protected $db;
    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }
    public function index()
    {   
        $all = $this->db->findAll();
        // zainal fattah
        $data = [
            'mahasiswa' => $all
        ];

        return view('crud/view', $data);
    }

    public function show($id)
    {
        $data = [
            'mahasiswa' => $this->db->find($id)
        ];
        return view('crud/view', $data);
    }

    public function new()
    {
        return view('crud/upload');
    }

    public function create()
    {
        $nim = $this->request->getPost('nim');
        $nama = $this->request->getPost('nama');
        $prodi = $this->request->getPost('prodi');
        $universitas = $this->request->getPost('universitas');
        $nomor_handphone = $this->request->getPost('nomor_handphone');

        $upload = [
            'nim' => $nim,
            'nama' => $nama,
            'prodi' => $prodi,
            'universitas' => $universitas,
            'nomor_handphone' => $nomor_handphone,
        ];

        $this->db->insert($upload);

        return redirect()->to(base_url('/crud'));
    }

    public function edit($id)
    {
        $nim = $id;
        $a = $this->db->find($nim);
        $data = [
            'edit' => $a
        ];
        return view('crud/edit', $data);
    }

    public function update($id)
    {
        $nim = $id;
        $data = [
            'nama' => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ];

        $this->db->update($nim, $data);

        return redirect()->to(base_url('/crud'));
    }

    public function delete($id)
    {
        $nim = $id;
        $this->db->delete($nim);
        return redirect()->to(base_url('/crud'));
    }

    public function update_nim()
    {
        $old_nim = $this->request->getPost('old_nim');
        $new_nim = $this->request->getPost('nim');

        // Jika NIM tidak berubah, lakukan update biasa
        if ($old_nim === $new_nim) {
            $data = [
                'nama' => $this->request->getPost('nama'),
                'prodi' => $this->request->getPost('prodi'),
                'universitas' => $this->request->getPost('universitas'),
                'nomor_handphone' => $this->request->getPost('nomor_handphone'),
            ];
            $this->db->update($old_nim, $data);
        } else {
            // Jika NIM berubah, lakukan proses hapus-dan-sisipkan kembali
            $data = [
                'nim' => $new_nim,
                'nama' => $this->request->getPost('nama'),
                'prodi' => $this->request->getPost('prodi'),
                'universitas' => $this->request->getPost('universitas'),
                'nomor_handphone' => $this->request->getPost('nomor_handphone'),
            ];

            $this->db->delete($old_nim);
            $this->db->insert($data);
        }

        return redirect()->to(base_url('/crud'));
    }
}
