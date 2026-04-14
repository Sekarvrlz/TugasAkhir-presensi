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
        $this->guruModel->save([
            'id_guru' => $this->request->getPost('id_guru'),
            'nama'    => $this->request->getPost('nama'),
            'email'   => $this->request->getPost('email'),
            'password'=> password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/guru/data');
    }

    public function hapus($id_guru)
    {
        $this->guruModel->delete($id_guru);
        return redirect()->to('/guru/data');
    }

    public function edit($id_guru)
    {
        $data['guru'] = $this->guruModel->find($id_guru);
        return view('edit_guru', $data);
    }

    public function update($id_guru)
    {
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        if($this->request->getPost('password')){
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->guruModel->update($id_guru, $data);

        return redirect()->to('/guru/data');
    }

    // LOGIN
    public function login()
    {
        return view('login_guru');
    }

    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $guru = $this->guruModel->where('email', $email)->first();

        if($guru){
            if(password_verify($password, $guru['password'])){
                
                session()->set([
                    'id_guru' => $guru['id_guru'],
                    'nama'    => $guru['nama'],
                    'npm'     => $guru['npm'],
                    'email'   => $guru['email'],
                    'login'   => true
                ]);

                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/guru/login');
    }
}