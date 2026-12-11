<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Login extends BaseController
{
    public function index(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('/'));
        }

        helper('form');

        return view('auth/login');
    }

    public function attempt(): RedirectResponse
    {
        $rules = [
            'username' => 'required|max_length[50]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('login'))->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $user = db_connect()->table('users')
            ->where('username', trim((string) $this->request->getPost('username')))
            ->get()
            ->getRowArray();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->to(site_url('login'))->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'userId'     => (int) $user['id'],
            'fullName'   => $user['full_name'],
        ]);

        return redirect()->to(site_url('/'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
