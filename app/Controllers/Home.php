<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{

    public function index(): string
    {
        return view('index');
    }  

    public function register()
    {
        $userModel = new UserModel();

        $data = [
            'fullname' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 1
        ];

        $userModel->insert($data);

        return redirect()->to('login')->with('success','Account created successfully');
    }

    public function login()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username',$username)->first();

        if($user && password_verify($password,$user['password']))
        {
            session()->set([
                'userid' => $user['idtbl_register_users'],
                'fullname' => $user['fullname'],
                'loggedin' => true
            ]);

            return redirect()->to('/');
        }
        else
        {
            return redirect()->to('/')->with('error','Invalid email or password');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success','Logged out successfully');
    }

}