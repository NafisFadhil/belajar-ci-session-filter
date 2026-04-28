<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Main extends BaseController
{
    public function index()
    {
			return view('v_main');
    }

		private function angka($angka) {
			return $angka * $angka;
		}
}
