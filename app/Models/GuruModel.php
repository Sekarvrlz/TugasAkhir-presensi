<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'data_guru';
    protected $primaryKey = 'npm';

    protected $allowedFields = [
        'npm',
        'nama',
        'wali_kelas',
        'email',
        'password'
    ];

    protected $useTimestamps = false;
}