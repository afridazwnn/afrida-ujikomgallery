@extends('admin.layout')

@section('title','Edit Postingan')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Postingan</h1>
    <form action="{{ route('admin.posts.update', $post) }}" method="POST" class="space-y-4 bg-white border rounded p-6">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title', $post->judul) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Kategori</label>
            <select name="category" class="w-full border rounded px-3 py-2" required>
                @foreach(['berita','kejuaraan','ekstrakulikuler','agenda'] as $cat)
                    <option value="{{ $cat }}" @selected($post->kategori === $cat)>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Konten</label>
            <textarea name="content" rows="6" class="w-full border rounded px-3 py-2" required>{{ old('content', $post->deskripsi) }}</textarea>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.posts.index') }}" class="px-3 py-2 rounded border">Batal</a>
            <button class="px-3 py-2 rounded bg-blue-600 text-white">Simpan</button>
        </div>
    </form>
@endsection


