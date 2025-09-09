@extends('admin.layout')

@section('title','Edit Postingan')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Postingan</h1>
    
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white border rounded p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $post->judul) }}" 
                       class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="Masukkan judul postingan" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_id" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" 
                                {{ old('kategori_id', $post->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->judul }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Konten <span class="text-red-500">*</span></label>
            <textarea name="isi" rows="8" 
                      class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                      placeholder="Masukkan konten postingan" required>{{ old('isi', $post->isi) }}</textarea>
        </div>

        <!-- Existing Photos -->
        @if($post->galery->count() > 0)
            <div>
                <label class="block text-sm font-medium mb-2">Foto yang ada:</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($post->galery->first()->foto as $foto)
                        <div class="relative">
                            <img src="{{ asset('storage/posts/' . $foto->file) }}" 
                                 alt="{{ $foto->judul }}" 
                                 class="w-full h-24 object-cover rounded border">
                            <div class="mt-1 text-xs text-gray-600">{{ $foto->judul ?: 'Tanpa judul' }}</div>
                            <form method="POST" action="{{ route('admin.fotos.destroy', $foto) }}" 
                                  onsubmit="return confirm('Hapus foto ini?')" class="absolute top-1 right-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                                    ×
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-1">Tambah Foto Baru</label>
            <input type="file" name="fotos[]" multiple accept="image/*" 
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <p class="text-sm text-gray-500 mt-1">Pilih foto tambahan (maksimal 12MB per foto)</p>
        </div>

        <div id="foto-preview" class="hidden">
            <label class="block text-sm font-medium mb-2">Preview Foto Baru:</label>
            <div id="preview-container" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.posts.index') }}" 
               class="px-4 py-2 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                Update Postingan
            </button>
        </div>
    </form>

    <script>
        document.querySelector('input[name="fotos[]"]').addEventListener('change', function(e) {
            const files = e.target.files;
            const previewContainer = document.getElementById('preview-container');
            const fotoPreview = document.getElementById('foto-preview');
            
            previewContainer.innerHTML = '';
            
            if (files.length > 0) {
                fotoPreview.classList.remove('hidden');
                
                Array.from(files).forEach((file, index) => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const div = document.createElement('div');
                            div.className = 'relative';
                            div.innerHTML = `
                                <img src="${e.target.result}" class="w-full h-24 object-cover rounded border">
                                <input type="text" name="foto_judul[${index}]" 
                                       placeholder="Judul foto" 
                                       class="w-full mt-1 text-xs border rounded px-2 py-1">
                            `;
                            previewContainer.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            } else {
                fotoPreview.classList.add('hidden');
            }
        });
    </script>
@endsection


