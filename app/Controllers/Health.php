<?php

namespace App\Controllers;

class Health extends BaseController
{
    public function index(): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setJSON(['status' => 'ok']);
    }
}
