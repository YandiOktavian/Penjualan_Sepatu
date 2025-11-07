<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ini method yang akan dipanggil dari route utama (/)
        return view('home.dashboard');
    }
}
