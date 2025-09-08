@extends('admin.layout')

@section('title','Pengelolaan Postingan')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Pengelolaan Postingan</h1>
        <a href="{{ route('admin.posts.create') }}" class="px-3 py-2 rounded bg-green-600 text-white text-sm">Tambah Postingan</a>
    </div>

    <div class="bg-white border rounded-lg divide-y">
        @forelse($posts as $post)
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Kategori: {{ $post->kategori }}</p>
                    <h3 class="text-lg font-semibold">{{ $post->judul }}</h3>
                    <p class="text-sm text-gray-600 line-clamp-2">{{ Str::limit($post->deskripsi, 140) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.posts.edit',$post) }}" class="px-3 py-1 text-sm rounded bg-blue-600 text-white">Edit</a>
                    <form method="POST" action="{{ route('admin.posts.destroy',$post) }}" onsubmit="return confirm('Hapus postingan?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 text-sm rounded bg-red-600 text-white">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-6 text-gray-500">Belum ada postingan.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
@endsection


