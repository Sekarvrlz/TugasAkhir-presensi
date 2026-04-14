<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table      = 'presensi';
    protected $primaryKey = 'id_absensi';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_siswa',
        'id_guru',
        'id_presensi',
        'tanggal',
        'waktu',
        'status'
    ];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false; // Ubah ke true jika kolom tersedia

    /**
     * Base query untuk menghindari duplikasi JOIN
     */
    private function baseQuery()
    {
        return $this->db->table($this->table)
            ->select('
                presensi.*,
                siswa.nama AS nama_siswa,
                data_guru.nama AS nama_guru,
                jadwal_presensi.jam_masuk,
                jadwal_presensi.jam_pulang
            ')
            ->join('siswa', 'siswa.id_siswa = presensi.id_siswa', 'left')
            ->join('data_guru', 'data_guru.id_guru = presensi.id_guru', 'left')
            ->join('jadwal_presensi', 'jadwal_presensi.id_presensi = presensi.id_presensi', 'left');
    }

    /**
     * Mengambil semua data presensi
     */
    public function getAll()
    {
        return $this->baseQuery()
            ->orderBy('presensi.tanggal', 'DESC')
            ->orderBy('presensi.waktu', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengambil satu data presensi berdasarkan ID
     */
    public function getById($id)
    {
        return $this->baseQuery()
            ->where('presensi.id_absensi', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Mengambil data presensi berdasarkan rentang tanggal
     */
    public function getByTanggal($mulai = null, $selesai = null)
    {
        $builder = $this->baseQuery();

        if (!empty($mulai) && !empty($selesai)) {
            $builder->where('presensi.tanggal >=', $mulai)
                    ->where('presensi.tanggal <=', $selesai);
        }

        return $builder
            ->orderBy('presensi.tanggal', 'ASC')
            ->orderBy('presensi.waktu', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengambil data presensi berdasarkan bulan dan tahun
     */
    public function getByBulan($bulan, $tahun)
    {
        return $this->baseQuery()
            ->where('MONTH(presensi.tanggal)', $bulan)
            ->where('YEAR(presensi.tanggal)', $tahun)
            ->orderBy('presensi.tanggal', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Menghitung jumlah presensi berdasarkan status pada tanggal tertentu
     */
    public function countByStatus($tanggal = null)
    {
        $tanggal = $tanggal ?? date('Y-m-d');

        $builder = $this->db->table($this->table)
            ->select('status, COUNT(*) as jumlah')
            ->where('tanggal', $tanggal)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $result = [
            'Hadir' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Tidak Hadir' => 0
        ];

        foreach ($builder as $row) {
            $result[$row['status']] = $row['jumlah'];
        }

        return $result;
    }

    /**
     * Mengambil jumlah presensi berdasarkan status per hari
     * Digunakan untuk dashboard (grafik atau ringkasan data)
     */
    public function getPresensiPerHari($tanggal = null)
    {
        $tanggal = $tanggal ?? date('Y-m-d');

        $statusCounts = $this->countByStatus($tanggal);

        return [
            'masuk' => $statusCounts['Hadir'],
            'tidak' => $statusCounts['Izin'] +
                       $statusCounts['Sakit'] +
                       $statusCounts['Tidak Hadir']
        ];
    }
}