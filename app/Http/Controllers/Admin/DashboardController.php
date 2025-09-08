<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posts;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Posts::latest()->paginate(10);
        return view('admin.dashboard', compact('posts'));
    }
}


