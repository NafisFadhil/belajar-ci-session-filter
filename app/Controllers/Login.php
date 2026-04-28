<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function index()
    {
        return view('v_login');
    }

    public function auth()
    {
				$validation = \Config\Services::validation();
				$validation->setRules([
					'email' => 'required|valid_email',
					'password' => 'required|min_length[8]',
				]);
				if (!$validation->withRequest($this->request)->run()) {
					return redirect()->to('login')->withInput()->with('errors', $validation->getErrors());
				}
				
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
				echo $email . " " . $password;
    }
}
