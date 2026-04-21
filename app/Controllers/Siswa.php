<?php

namespace App\Controllers;

use App\Models\SiswaModel;

class Siswa extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    // Menampilkan data siswa
    public function data()
    {
        $data['siswa'] = $this->siswaModel
            ->orderBy('no_induk', 'DESC')
            ->findAll();

        return view('data_siswa', $data);
    }

    // Form tambah siswa
    public function tambah()
    {
        return view('tambah_siswa');
    }

    // Menyimpan data siswa
    public function simpan()
    {
        $this->siswaModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'no_induk' => $this->request->getPost('no_induk'),
            'kelas'    => $this->request->getPost('kelas'),
            'id_rfid'  => $this->request->getPost('id_rfid'),
            'foto'     => $this->request->getPost('foto'),
        ]);

        return redirect()->to(site_url('siswa/data'))
                         ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // ✅ Menampilkan form edit
    public function edit($id)
    {
        $siswa = $this->siswaModel->find($id);

        if (!$siswa) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                "Data siswa dengan ID $id tidak ditemukan"
            );
        }

        return view('edit_siswa', ['siswa' => $siswa]);
    }

    // ✅ Proses update data siswa
    public function update($id)
    {
        $siswa = $this->siswaModel->find($id);

        if (!$siswa) {
            return redirect()->to(site_url('siswa/data'))
                             ->with('error', 'Data siswa tidak ditemukan.');
        }

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'no_induk' => $this->request->getPost('no_induk'),
            'kelas'    => $this->request->getPost('kelas'),
            'id_rfid'  => $this->request->getPost('id_rfid'),
        ];

        $this->siswaModel->update($id, $data);

        return redirect()->to(site_url('siswa/data'))
                         ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus data siswa
    public function hapus($id)
    {
        $siswa = $this->siswaModel->find($id);

        if ($siswa && !empty($siswa['foto']) && file_exists(FCPATH . 'uploads/' . $siswa['foto'])) {
            unlink(FCPATH . 'uploads/' . $siswa['foto']);
        }

        $this->siswaModel->delete($id);

        return redirect()->to(site_url('siswa/data'))
                         ->with('success', 'Data siswa berhasil dihapus.');
    }
}