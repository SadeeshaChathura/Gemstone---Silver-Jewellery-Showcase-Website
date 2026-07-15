<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use CodeIgniter\HTTP\RequestInterface;


class About extends BaseController
{
    public function index(): string
    {
        return view('about');
    }        

}
