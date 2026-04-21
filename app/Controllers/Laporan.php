<?php

namespace App\Controllers;

use App\Models\PresensiModel;

class Laporan extends BaseController
{
    public function laporan_preview()
    {
        $mulai   = $this->request->getGet('tanggal_mulai');
        $selesai = $this->request->getGet('tanggal_selesai');

        $model = new PresensiModel();

        $laporan = $model->getByTanggal($mulai, $selesai);

        return view('laporan_preview', [
            'laporan'         => $laporan,
            'presensi'        => $laporan,
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => $selesai,
        ]);
    }
}