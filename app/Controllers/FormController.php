<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class FormController extends BaseController
{
    public function index()
    {
        return view('form_mahasiswa');
    }

    public function submit()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'kelas' => $this->request->getPost('kelas'),
            'matakuliah' => $this->request->getPost('matakuliah'),
            'dosen' => $this->request->getPost('dosen'),
            'asisten' => $this->request->getPost('asisten'),
        ];

        return view('view_data', $data);
    }

    public function data()
    {
        // Jika ingin mengambil data dari DB bisa ditambahkan model di sini
        return view('view_data');
    }
}
