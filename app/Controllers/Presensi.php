<?php

namespace App\Controllers;

use App\Models\PresensiModel;
use App\Models\SiswaModel;
use App\Models\JadwalPresensiModel;
use App\Models\GuruModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Presensi extends BaseController
{
    protected $presensiModel;
    protected $siswaModel;
    protected $jadwalModel;
    protected $guruModel;

    public function __construct()
    {
        $this->presensiModel = new PresensiModel();
        $this->siswaModel    = new SiswaModel();
        $this->jadwalModel   = new JadwalPresensiModel();
        $this->guruModel     = new GuruModel();
    }

    // =======================
    // DATA PRESENSI
    // =======================
    public function index()
    {
        $data = [
            'title'     => 'Data Presensi',
            'presensi'  => $this->presensiModel->getAll()
        ];

        return view('data_presensi', $data);
    }

    public function data()
    {
        return $this->index();
    }

    // =======================
    // TAMBAH
    // =======================
    public function tambah()
    {
        $data = [
            'title'  => 'Tambah Presensi',
            'siswa'  => $this->siswaModel->findAll(),
            'guru'   => $this->guruModel->findAll(),
            'jadwal' => $this->jadwalModel->findAll(),
        ];

        return view('tambah_presensi', $data);
    }

    public function simpan()
    {
        $this->presensiModel->insert([
            // ✅ FIX: pakai no_induk
            'no_induk'    => $this->request->getPost('no_induk'),
            'id_guru'     => $this->request->getPost('id_guru'),
            'id_presensi' => $this->request->getPost('id_presensi'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'waktu'       => date('H:i:s'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to(base_url('presensi'))
            ->with('success', 'Data presensi berhasil ditambahkan');
    }

    // =======================
    // EDIT
    // =======================
    public function edit($id)
    {
        $presensi = $this->presensiModel->find($id);

        if (!$presensi) {
            throw PageNotFoundException::forPageNotFound('Data tidak ditemukan');
        }

        $data = [
            'title'     => 'Edit Presensi',
            'presensi'  => $presensi,
            'siswa'     => $this->siswaModel->findAll(),
            'guru'      => $this->guruModel->findAll(),
            'jadwal'    => $this->jadwalModel->findAll(),
        ];

        return view('edit_presensi', $data);
    }

    public function update($id)
    {
        $this->presensiModel->update($id, [
            // ✅ FIX
            'no_induk'    => $this->request->getPost('no_induk'),
            'id_guru'     => $this->request->getPost('id_guru'),
            'id_presensi' => $this->request->getPost('id_presensi'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to(base_url('presensi'))
            ->with('success', 'Data berhasil diupdate');
    }

    // =======================
    // HAPUS
    // =======================
    public function hapus($id)
    {
        $presensi = $this->presensiModel->find($id);

        if (!$presensi) {
            throw PageNotFoundException::forPageNotFound('Data tidak ditemukan');
        }

        $this->presensiModel->delete($id);

        return redirect()->to(base_url('presensi'))
            ->with('success', 'Data berhasil dihapus');
    }

    // =======================
    // RIWAYAT
    // =======================
    public function riwayat()
    {
        $mulai   = $this->request->getGet('tanggal_mulai');
        $selesai = $this->request->getGet('tanggal_selesai');

        $data = [
            'title'            => 'Riwayat Presensi',
            'presensi'         => $this->presensiModel->getByTanggal($mulai, $selesai),
            'tanggal_mulai'    => $mulai,
            'tanggal_selesai'  => $selesai
        ];

        return view('riwayat_presensi', $data);
    }

    public function cetak()
    {
        if (session()->get('role') !== 'guru') {
            return redirect()->to('/logout');
        }

        $tanggal_mulai   = $this->request->getGet('tanggal_mulai');
        $tanggal_selesai = $this->request->getGet('tanggal_selesai');

        $db = \Config\Database::connect();
        $builder = $db->table('presensi p');

        $builder->select('p.tanggal, p.status, s.nama');
        $builder->join('siswa s', 's.no_induk = p.no_induk');

        if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
            $builder->where('p.tanggal >=', $tanggal_mulai);
            $builder->where('p.tanggal <=', $tanggal_selesai);
        }

        $builder->orderBy('s.nama', 'ASC');

        $data['laporan'] = $builder->get()->getResultArray();

        return view('laporan_preview_guru', $data);
    }
    // =======================
    // PREVIEW
    // =======================
    public function laporanPreview()
    {
        $tanggal_mulai   = $this->request->getGet('tanggal_mulai');
        $tanggal_selesai = $this->request->getGet('tanggal_selesai');

        $db = \Config\Database::connect();

        $builder = $db->table('presensi p');

        $builder->select('p.tanggal, p.status, s.nama');

        // ✅ FIX TOTAL
        $builder->join('siswa s', 's.no_induk = p.no_induk');

        $builder->where('p.tanggal >=', $tanggal_mulai);
        $builder->where('p.tanggal <=', $tanggal_selesai);

        $builder->orderBy('s.nama', 'ASC');

        $data['laporan'] = $builder->get()->getResultArray();

        return view('presensi/laporan_print', $data);
    }
}