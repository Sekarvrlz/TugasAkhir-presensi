<?php
namespace App\Controllers;

use App\Models\PresensiModel;

class Presensi extends BaseController
{
    protected $presensiModel;

    public function __construct()
    {
        $this->presensiModel = new PresensiModel();
    }

    public function index()
    {
        $data['presensi'] = $this->presensiModel->getAll();
        return view('data_presensi', $data);
    }

    public function data()
    {
        $data['presensi'] = $this->presensiModel->getAll();
        return view('data_presensi', $data);
    }

    public function hapus($id)
    {
        $this->presensiModel->hapus($id);
        return redirect()->to(base_url('presensi'));
    }
}