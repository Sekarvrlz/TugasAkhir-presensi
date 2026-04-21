<?php

namespace App\Controllers;

use App\Models\PresensiModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;

class Dashboard extends BaseController
{
    // ======================
    // DASHBOARD ADMIN
    // ======================
    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $guruModel = new GuruModel();
        $siswaModel = new SiswaModel();
        $presensiModel = new PresensiModel();

        $data = [
            'total_guru'     => $guruModel->countAll(),
            'total_siswa'    => $siswaModel->countAll(),
            'total_presensi' => $presensiModel->countAll()
        ];

        return view('dashboard', $data);
    }

    // ======================
    // DASHBOARD GURU
    // ======================
    public function guru()
    {
        if (session()->get('role') !== 'guru') {
            return redirect()->to('/login');
        }

        $presensiModel = new PresensiModel();

        $data = [
            'title'    => 'Dashboard Guru',
            'presensi' => $presensiModel->findAll()
        ];

        return view('dashboard_guru', $data);
    }
}