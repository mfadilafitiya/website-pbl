<?php

namespace App\Controllers;

class Auth extends BaseController
{

    // HALAMAN LOGIN
    public function login()
    {
        return view('admin/login');
    }

    // PROSES LOGIN
    public function processLogin()
    {

        $username = $this->request->getPost('username');

        $password = $this->request->getPost('password');

        // LOGIN SEMENTARA

        if($username == 'admin' && $password == 'admin123'){

            session()->set([

                'username' => 'admin',

                'logged_in' => true

            ]);

            return redirect()->to('/admin/dashboard');

        }else{

            return redirect()->back()->with(
                'error',
                'Username atau Password salah!'
            );

        }

    }

    // LOGOUT
    public function logout()
    {

        session()->destroy();

        return redirect()->to('/admin/login');

    }

}