<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'data_guru';
    protected $primaryKey = 'id_guru';

    protected $allowedFields = ['id_guru', 'nama', 'npm', 'email', 'password'];

    protected $useTimestamps = false;
}