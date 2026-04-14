<?php
namespace App\Controllers;
use App\Models\PresensiModel;

class Dashboard extends BaseController
{
    protected $presensiModel;

    public function __construct()
    {
        $this->presensiModel = new PresensiModel();
    }

    public function index()
    {
        // Ambil jumlah presensi berdasarkan status per hari
        $dataPresensi = $this->presensiModel->getPresensiPerHari();

        // Kirim ke view
        $data = [
            'masuk' => $dataPresensi['masuk'],
            'tidak' => $dataPresensi['tidak']
        ];

        return view('dashboard', $data);
    }
}