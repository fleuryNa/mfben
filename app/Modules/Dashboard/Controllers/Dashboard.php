<?php

namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', ['title' => 'Tableau de bord | MFBEN']);
    }
}
