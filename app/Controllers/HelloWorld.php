<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class HelloWorld extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Latihan View',
            'content' => view('32602300034_NaufalFairuzaj')
        ];
        return view('layout/layout', $data);
    }

    public function halodunia()
    {
        return view('halloworld');
    }
}