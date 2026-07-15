<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'tbl_register_users';
    protected $primaryKey = 'idtbl_register_users';

    protected $allowedFields = [
        'fullname',
        'username',
        'password',
        'status'
    ];
}