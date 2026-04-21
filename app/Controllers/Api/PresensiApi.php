<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class PresensiApi extends ResourceController
{
    protected $format = 'json';

    public function test()
    {
        return $this->respond([
            'status' => 'API jalan bro'
        ]);
    }

    public function store()
    {
        $db = \Config\Database::connect();

        $data = $this->request->getJSON(true);

        if (!isset($data['id_siswa']) || !isset($data['status'])) {
            return $this->fail([
                'message' => 'Data tidak lengkap'
            ], 400);
        }

        $db->table('presensi')->insert([
            'id_siswa' => $data['id_siswa'],
            'tanggal'  => date('Y-m-d'),
            'waktu'    => date('H:i:s'),
            'status'   => $data['status']
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Presensi berhasil disimpan'
        ]);
    }
}