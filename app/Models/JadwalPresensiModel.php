<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalPresensiModel extends Model
{
    protected $table      = 'jadwal_presensi';
    protected $primaryKey = 'id_presensi';
    protected $returnType = 'array';

    protected $allowedFields = [
        'jam_masuk',
        'jam_pulang'
    ];
}