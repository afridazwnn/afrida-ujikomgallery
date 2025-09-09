<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posts;
use App\Models\Kategori;
use App\Models\Galery;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Posts::with(['kategori', 'petugas', 'galery.foto'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.posts.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required|in:draft,published',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:12288'
        ]);

        // Get current authenticated petugas
        $petugas = Auth::user();
        
        $post = Posts::create([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori_id' => $validated['kategori_id'],
            'petugas_id' => $petugas->id,
            'status' => $validated['status'],
            'created_at' => now()
        ]);

        // Handle photo uploads
        if ($request->hasFile('fotos')) {
            $galery = Galery::create([
                'post_id' => $post->id,
                'position' => 1,
                'status' => 1
            ]);

  foreach ($request->file('fotos') as $index => $foto) {
    $filename = time() . '_' . $index . '.' . $foto->getClientOriginalExtension();
    $foto->storeAs('posts', $filename, 'public');

    Foto::create([
        'galery_id' => $galery->id,
        'file' => $filename, // simpan hanya nama file
        'judul' => $request->input('foto_judul.' . $index, '')
    ]);
}

        }

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil ditambahkan');
    }

    public function edit(Posts $post)
    {
        $kategoris = Kategori::all();
        $post->load(['kategori', 'galery.foto']);
        return view('admin.posts.edit', compact('post', 'kategoris'));
    }

    public function update(Request $request, Posts $post)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required|in:draft,published',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:12288'
        ]);

        $post->update([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori_id' => $validated['kategori_id'],
            'status' => $validated['status']
        ]);

        // Handle new photo uploads
        if ($request->hasFile('fotos')) {
            $galery = $post->galery()->first();
            if (!$galery) {
                $galery = Galery::create([
                    'post_id' => $post->id,
                    'position' => 1,
                    'status' => 1
                ]);
            }

            foreach ($request->file('fotos') as $index => $foto) {
                $filename = time() . '_' . $index . '.' . $foto->getClientOriginalExtension();
                $path = $foto->storeAs('posts', $filename, 'public');
                
                Foto::create([
                    'galery_id' => $galery->id,
                    'file' => $filename,
                    'judul' => $request->input('foto_judul.' . $index, '')
                ]);
            }
        }

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil diperbarui');
    }

    public function destroy(Posts $post)
    {
        // Delete associated photos
        foreach ($post->galery as $galery) {
            foreach ($galery->foto as $foto) {
                Storage::disk('public')->delete('posts/' . $foto->file);
            }
        }
        
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil dihapus');
    }

    public function deletePhoto(Foto $foto)
    {
        Storage::disk('public')->delete('posts/' . $foto->file);
        $foto->delete();
        return back()->with('success', 'Foto berhasil dihapus');
    }
}
