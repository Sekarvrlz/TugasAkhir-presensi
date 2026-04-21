<?php

namespace App\Controllers;

use App\Models\OperatorModel;
use App\Models\GuruModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function landing()
    {
        if (session()->get('role') === 'admin') {
            return redirect()->to('/dashboard');
        } elseif (session()->get('role') === 'guru') {
            return redirect()->to('/dashboard-guru');
        }

        return view('landing'); // ✅ fix: ganti dari view('login') ke view('landing')
    }

    public function login()
    {
        return view('login');
    }

    public function loginProcess()
    {
        $session = session();

        $input    = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $attempts    = $session->get('login_attempts') ?? 0;
        $lastAttempt = $session->get('last_attempt') ?? 0;

        if ($attempts >= 5 && (time() - $lastAttempt) < 60) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan login. Coba lagi 1 menit.');
        }

        $operatorModel = new OperatorModel();
        $admin = $operatorModel->where('username', $input)->first();

        if ($admin && $password == $admin['password']) {
            $session->set([
                'id_admin'  => $admin['id_admin'],
                'username'  => $admin['username'],
                'role'      => 'admin',
                'logged_in' => true
            ]);

            $session->remove(['login_attempts', 'last_attempt']);
            return redirect()->to('/dashboard');
        }

        $guruModel = new GuruModel();
        $guru = $guruModel->where('email', $input)->first();

        if ($guru && password_verify($password, $guru['password'])) {
            $session->set([
                'npm'       => $guru['npm'],
                'nama'      => $guru['nama'],
                'email'     => $guru['email'],
                'role'      => 'guru',
                'logged_in' => true
            ]);

            $session->remove(['login_attempts', 'last_attempt']);
            return redirect()->to('/dashboard-guru');
        }

        $session->set('login_attempts', $attempts + 1);
        $session->set('last_attempt', time());

        sleep(2);

        return redirect()->back()->with('error', 'Username / Email atau password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}