<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GuruModel;

class Guru extends BaseController
{
    protected $guruModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
    }

    // =========================
    // DATA GURU
    // =========================
    public function data()
    {
        $data['guru'] = $this->guruModel->findAll();
        return view('data_guru', $data);
    }

    public function tambah()
    {
        return view('tambah_guru');
    }

    public function simpan()
    {
        $npm = str_replace(' ', '', $this->request->getPost('npm'));

        if ($this->guruModel->find($npm)) {
            return redirect()->back()->with('error', 'Data sudah ada!');
        }

        $this->guruModel->insert([
            'npm'        => $npm,
            'nama'       => $this->request->getPost('nama'),
            'wali_kelas' => $this->request->getPost('wali_kelas'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

    public function hapus($npm)
    {
        $this->guruModel->delete($npm);
        return redirect()->to('/guru/data');
    }

    public function edit($npm)
    {
        $data['guru'] = $this->guruModel->find($npm);
        return view('edit_guru', $data);
    }

    public function update($npm)
    {
        $data = [
            'nama'       => $this->request->getPost('nama'),
            'wali_kelas' => $this->request->getPost('wali_kelas'),
            'email'      => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->guruModel->update($npm, $data);

        return redirect()->to('/guru/data')->with('success', 'Data berhasil diupdate!');
    }

    // =========================
    // LOGIN GURU (FIXED)
    // =========================
    public function login()
    {
        return view('login_guru');
    }

    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $guru = $this->guruModel->where('email', $email)->first();

        if ($guru) {

            if (password_verify($password, $guru['password'])) {

                // 🔥 INI YANG KAMU MINTA (SUDAH DITAMBAH ROLE)
                session()->set([
                    'npm'   => $guru['npm'],
                    'nama'  => $guru['nama'],
                    'email' => $guru['email'],
                    'role'  => 'guru',   // 🔥 PENTING BUAT HAK AKSES
                    'login' => true
                ]);

                return redirect()->to('/dashboard');
            }

            return redirect()->back()->with('error', 'Password salah');
        }

        return redirect()->back()->with('error', 'Email tidak ditemukan');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/guru/login');
    }
}