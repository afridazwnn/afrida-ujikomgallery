<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // nanti bisa ambil data dari tabel posts, galery, dll
        return view('home');
    }
}
