<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use CodeIgniter\HTTP\RequestInterface;

class Contact extends BaseController
{
    public function index()
    {
        return view('contact');
    }

}