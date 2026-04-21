<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table      = 'presensi';
    protected $primaryKey = 'id_presensi'; // FIX: lebih cocok dengan tabel kamu

    protected $allowedFields = [
        'no_induk',
        'id_guru',
        'tanggal',
        'waktu',
        'status'
    ];

    // =========================
    // BASE QUERY (JOIN SISWA)
    // =========================
    public function baseQuery()
    {
        return $this->db->table('presensi p')
            ->select('p.*, s.nama, s.kelas')
            ->join('siswa s', 's.no_induk = p.no_induk', 'left');
    }

    // =========================
    // AMBIL SEMUA DATA
    // =========================
    public function getAll()
    {
        return $this->baseQuery()
            ->orderBy('p.tanggal', 'DESC')
            ->orderBy('p.waktu', 'DESC')
            ->get()
            ->getResultArray();
    }

    // =========================
    // FILTER TANGGAL
    // =========================
    public function getByTanggal($mulai = null, $selesai = null)
    {
        $builder = $this->baseQuery();

        if (!empty($mulai)) {
            $builder->where('p.tanggal >=', $mulai);
        }

        if (!empty($selesai)) {
            $builder->where('p.tanggal <=', $selesai);
        }

        return $builder->get()->getResultArray();
    }
}