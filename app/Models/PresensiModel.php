<?php
namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'id_absensi';
    protected $allowedFields = ['id_siswa', 'id_guru', 'tanggal', 'waktu', 'status'];

    public function getAll()
    {
        return $this->db->table('presensi')
            ->select('presensi.*, siswa.nama as nama_siswa, data_guru.nama as nama_guru')
            ->join('siswa', 'siswa.id_siswa = presensi.id_siswa', 'left')
            ->join('data_guru', 'data_guru.id_guru = presensi.id_guru', 'left') // ganti guru -> data_guru
            ->get()
            ->getResult();
    }
    public function hapus($id)
    {
        return $this->delete($id);
    }

    public function getPresensiPerHari()
    {
        $days = ['Senin','Selasa','Rabu','Kamis','Jumat'];
        $masuk = [];
        $tidak = [];

        foreach($days as $day) {
            // Ubah nama hari menjadi format DATE MySQL jika perlu
            // Misal kita ambil data per hari minggu lalu
            $countMasuk = $this->where('status','Hadir')
                ->where('DAYNAME(tanggal)',$day)
                ->countAllResults();

            $countTidak = $this->where('status !=','Hadir')
                ->where('DAYNAME(tanggal)',$day)
                ->countAllResults();

            $masuk[] = $countMasuk;
            $tidak[] = $countTidak;
        }

        return ['masuk'=>$masuk,'tidak'=>$tidak];
    }
}