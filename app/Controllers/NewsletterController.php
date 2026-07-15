<?php

namespace App\Controllers;

use App\Models\NewsletterModel;
use CodeIgniter\Controller;

class NewsletterController extends Controller
{
    public function subscribe()
    {
        $model = new NewsletterModel();

        $email = $this->request->getPost('email');

        // Validate email
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email|max_length[255]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Please enter a valid email address.'
            ]);
        }

        // Check if already subscribed
        $existing = $model->where('email', $email)->first();
        if ($existing) {
            return $this->response->setJSON([
                'status'  => 'warning',
                'message' => 'This email is already subscribed!'
            ]);
        }

        // Insert subscriber
        $data = [
            'email'      => $email,
            'ip_address' => $this->request->getIPAddress(),
        ];

        $model->insert($data);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Thank you for subscribing!'
        ]);
    }
}