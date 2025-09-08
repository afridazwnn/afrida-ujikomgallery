<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posts;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Posts::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|in:berita,kejuaraan,ekstrakulikuler,agenda',
        ]);

        Posts::create([
            'judul' => $validated['title'],
            'deskripsi' => $validated['content'],
            'kategori' => $validated['category'],
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil ditambahkan');
    }

    public function edit(Posts $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Posts $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|in:berita,kejuaraan,ekstrakulikuler,agenda',
        ]);

        $post->update([
            'judul' => $validated['title'],
            'deskripsi' => $validated['content'],
            'kategori' => $validated['category'],
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil diperbarui');
    }

    public function destroy(Posts $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil dihapus');
    }
}


