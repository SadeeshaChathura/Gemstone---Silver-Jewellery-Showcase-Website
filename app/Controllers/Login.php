<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use CodeIgniter\HTTP\RequestInterface;


class Login extends BaseController
{
    public function index(): string
    {
        return view('login');
    }        

}
