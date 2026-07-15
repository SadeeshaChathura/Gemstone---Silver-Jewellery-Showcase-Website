<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsletterModel extends Model
{
    protected $table            = 'tbl_newsletter_subscribers';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['email', 'ip_address'];
    protected $useTimestamps    = true;
    protected $createdField     = 'subscribed_at';
    protected $updatedField     = '';
}