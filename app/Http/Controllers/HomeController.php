<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\Kategori;
use App\Models\Ekstrakurikuler;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil postingan yang sudah published
        $posts = Posts::with(['kategori', 'galery.foto'])
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Ambil postingan berdasarkan kategori untuk tab
        $beritaPosts = Posts::with(['kategori', 'galery.foto'])
            ->where('status', 'published')
            ->whereHas('kategori', function($query) {
                $query->where('judul', 'Berita');
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $kejuaraanPosts = Posts::with(['kategori', 'galery.foto'])
            ->where('status', 'published')
            ->whereHas('kategori', function($query) {
                $query->where('judul', 'Kejuaraan');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $eskulPosts = Posts::with(['kategori', 'galery.foto'])
            ->where('status', 'published')
            ->whereHas('kategori', function($query) {
                $query->where('judul', 'Ekstrakurikuler');
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $agendaPosts = Posts::with(['kategori', 'galery.foto'])
            ->where('status', 'published')
            ->whereHas('kategori', function($query) {
                $query->where('judul', 'Agenda');
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Ambil data ekstrakurikuler aktif
        $ekstrakurikulers = Ekstrakurikuler::where('status', true)
            ->orderBy('nama')
            ->get();

        return view('home', compact('posts', 'beritaPosts', 'kejuaraanPosts', 'eskulPosts', 'agendaPosts', 'ekstrakurikulers'));
    }
}
