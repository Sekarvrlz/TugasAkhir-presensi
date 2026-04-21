<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'no_induk';
    protected $allowedFields = ['nama', 'no_induk', 'kelas', 'foto', 'id_rfid'];

    // (optional) kalau mau dipakai nanti
    public function getWithPresensi()
    {
        return $this->db->table('presensi')
            ->select('presensi.*, siswa.nama, siswa.kelas')
            ->join('siswa', 'siswa.no_induk = presensi.id_siswa', 'left')
            ->get()
            ->getResultArray();
    }
}