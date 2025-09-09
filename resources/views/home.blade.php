@extends('layouts.app')

@section('content')
    <!-- Hero Section - Exact match to mockup -->
    <section class="relative h-[500px] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/hero-campus.jpg') }}')">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="text-center text-white">
                <p class="text-lg mb-2 font-light">Welcome KR4B4T at</p>
                <h1 class="text-6xl font-bold leading-tight">
                    Sekolah Pusat<br>
                    <span class="font-serif">Keunggulan</span>
                </h1>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section - Exact match to mockup -->
    <section id="visi" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left side - Image grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="aspect-square rounded-2xl overflow-hidden">
                        <img src="{{ asset('images/visi-1.jpg') }}" alt="Visi 1" class="w-full h-full object-cover">
                    </div>
                    <div class="aspect-square rounded-2xl overflow-hidden">
                        <img src="{{ asset('images/visi-2.jpg') }}" alt="Visi 2" class="w-full h-full object-cover">
                    </div>
                    <div class="aspect-square rounded-2xl overflow-hidden">
                        <img src="{{ asset('images/visi-3.jpg') }}" alt="Visi 3" class="w-full h-full object-cover">
                    </div>
                    <div class="aspect-square rounded-2xl overflow-hidden">
                        <img src="{{ asset('images/visi-4.jpg') }}" alt="Visi 4" class="w-full h-full object-cover">
                    </div>
                </div>
                
                <!-- Right side - Content -->
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">VISI MISI</h2>
                    <p class="text-gray-700 text-lg mb-6">
                Dedikasi terhadap kualitas layanan pelanggan tertinggi yang disampaikan dengan kehangatan.
            </p>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Meningkatkan kualitas pendidikan
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Mengembangkan kompetensi siswa
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Menciptakan lingkungan belajar yang kondusif
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Membangun karakter yang unggul
                        </li>
            </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section with Tabs - Exact match to mockup -->
    <section id="berita" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Tab Navigation -->
            <div class="flex justify-center mb-8">
                <div class="flex bg-white rounded-lg shadow-sm border">
                    <button id="tab-berita" class="tab-btn px-6 py-3 text-sm font-medium text-blue-600 bg-blue-50 border-b-2 border-blue-600 rounded-l-lg" data-tab="berita">
                        📰 Berita
                    </button>
                    <button id="tab-kejuaraan" class="tab-btn px-6 py-3 text-sm font-medium text-gray-600 hover:text-blue-600" data-tab="kejuaraan">
                        🏆 Kejuaraan
                    </button>
                    <button id="tab-eskul" class="tab-btn px-6 py-3 text-sm font-medium text-gray-600 hover:text-blue-600" data-tab="eskul">
                        ⚽ Eskul
                    </button>
                    <button id="tab-agenda" class="tab-btn px-6 py-3 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-r-lg" data-tab="agenda">
                        📅 Agenda
                    </button>
                </div>
            </div>
            
            <!-- Tab Content -->
            <div id="tab-content">
                <!-- Berita Content -->
                <div id="content-berita" class="tab-content active">
                    <!-- View All News Button -->
                    <div class="text-center mb-8">
                        <a href="{{ route('gallery') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            Lihat Semua Berita →
                        </a>
                    </div>
                    
                    @if($beritaPosts->count() > 0)
                        @foreach($beritaPosts as $index => $post)
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center {{ $index > 0 ? 'mt-8' : '' }}">
                                <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                    @if($post->galery->count() > 0 && $post->galery->first()->foto->count() > 0)
                                        <img src="{{ asset('storage/posts/' . $post->galery->first()->foto->first()->file) }}" 
                                             alt="{{ $post->judul }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                            <span class="text-gray-500 text-lg">Tidak ada foto</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                        {{ $post->judul }}
                                    </h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        {{ Str::limit($post->isi, 200) }}
                                    </p>
                                    <div class="mt-4 text-sm text-gray-500">
                                        {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="aspect-[4/3] bg-gradient-to-br from-blue-100 to-green-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-gray-500 text-lg mb-2">Belum ada berita</p>
                                    <p class="text-gray-400 text-sm">Silakan tambahkan berita melalui admin panel</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Kejuaraan Content -->
                <div id="content-kejuaraan" class="tab-content hidden">
                    <div class="text-center mb-8">
                        <a href="{{ route('gallery', ['category' => 'Kejuaraan']) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            Lihat Semua Kejuaraan →
                        </a>
                    </div>
                    
                    @if($kejuaraanPosts->count() > 0)
                        @foreach($kejuaraanPosts as $index => $post)
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center {{ $index > 0 ? 'mt-8' : '' }}">
                                <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                    @if($post->galery->count() > 0 && $post->galery->first()->foto->count() > 0)
                                        <img src="{{ asset('storage/posts/' . $post->galery->first()->foto->first()->file) }}" 
                                             alt="{{ $post->judul }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-yellow-100 to-orange-100 flex items-center justify-center">
                                            <span class="text-gray-500 text-lg">Tidak ada foto</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                        {{ $post->judul }}
                                    </h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        {{ Str::limit($post->isi, 200) }}
                                    </p>
                                    <div class="mt-4 text-sm text-gray-500">
                                        {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="aspect-[4/3] bg-gradient-to-br from-yellow-100 to-orange-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-gray-500 text-lg mb-2">Belum ada kejuaraan</p>
                                    <p class="text-gray-400 text-sm">Silakan tambahkan kejuaraan melalui admin panel</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Eskul Content -->
                <div id="content-eskul" class="tab-content hidden">
                    <div class="text-center mb-8">
                        <a href="{{ route('gallery', ['category' => 'Ekstrakurikuler']) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            Lihat Semua Ekstrakurikuler →
                        </a>
                    </div>
                    
                    @if($eskulPosts->count() > 0)
                        @foreach($eskulPosts as $index => $post)
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center {{ $index > 0 ? 'mt-8' : '' }}">
                                <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                    @if($post->galery->count() > 0 && $post->galery->first()->foto->count() > 0)
                                        <img src="{{ asset('storage/posts/' . $post->galery->first()->foto->first()->file) }}" 
                                             alt="{{ $post->judul }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center">
                                            <span class="text-gray-500 text-lg">Tidak ada foto</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                        {{ $post->judul }}
                                    </h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        {{ Str::limit($post->isi, 200) }}
                                    </p>
                                    <div class="mt-4 text-sm text-gray-500">
                                        {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="aspect-[4/3] bg-gradient-to-br from-green-100 to-blue-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-gray-500 text-lg mb-2">Belum ada ekstrakurikuler</p>
                                    <p class="text-gray-400 text-sm">Silakan tambahkan ekstrakurikuler melalui admin panel</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Agenda Content -->
                <div id="content-agenda" class="tab-content hidden">
                    <div class="text-center mb-8">
                        <a href="{{ route('gallery', ['category' => 'Agenda']) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            Lihat Semua Agenda →
                        </a>
                    </div>
                    
                    @if($agendaPosts->count() > 0)
                        @foreach($agendaPosts as $index => $post)
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center {{ $index > 0 ? 'mt-8' : '' }}">
                                <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                    @if($post->galery->count() > 0 && $post->galery->first()->foto->count() > 0)
                                        <img src="{{ asset('storage/posts/' . $post->galery->first()->foto->first()->file) }}" 
                                             alt="{{ $post->judul }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                                            <span class="text-gray-500 text-lg">Tidak ada foto</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                        {{ $post->judul }}
                                    </h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        {{ Str::limit($post->isi, 200) }}
                                    </p>
                                    <div class="mt-4 text-sm text-gray-500">
                                        {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="aspect-[4/3] bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-gray-500 text-lg mb-2">Belum ada agenda</p>
                                    <p class="text-gray-400 text-sm">Silakan tambahkan agenda melalui admin panel</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Kejuaraan Section - Dynamic content from database -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">KEJUARAAN</h2>
            
            @if($kejuaraanPosts->count() > 0)
                <div class="flex items-center">
                    <!-- Left Button -->
                    <button id="prevBtn" class="flex-shrink-0 mr-4 bg-white shadow-lg rounded-full p-3 hover:bg-gray-50 transition-colors border border-gray-200 z-10">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Carousel Container -->
                    <div class="flex-1 overflow-hidden">
                        <div id="carouselTrack" class="flex transition-transform duration-300 ease-in-out">
                        @foreach($kejuaraanPosts as $index => $post)
                            <div class="w-full md:w-1/3 flex-shrink-0 px-3">
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                    <!-- Image Container -->
                                    <div class="aspect-[4/3] relative overflow-hidden">
                                        @if($post->galery->count() > 0 && $post->galery->first()->foto->count() > 0)
                                            <img src="{{ asset('storage/posts/' . $post->galery->first()->foto->first()->file) }}" 
                                                 alt="{{ $post->judul }}" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br 
                                                @if($index % 5 == 0) from-blue-100 to-blue-200
                                                @elseif($index % 5 == 1) from-green-100 to-green-200
                                                @elseif($index % 5 == 2) from-indigo-100 to-indigo-200
                                                @elseif($index % 5 == 3) from-purple-100 to-purple-200
                                                @else from-pink-100 to-pink-200
                                                @endif
                                                flex items-center justify-center">
                                                <div class="w-16 h-16 bg-white/30 rounded-full flex items-center justify-center">
                                                    <span class="text-2xl">🏆</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Content Container -->
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                🏆 Kejuaraan
                                            </span>
                                            <span class="text-gray-500 text-xs">
                                                {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                                            </span>
                                        </div>
                                        
                                        <h3 class="font-bold text-lg text-gray-900 mb-3 line-clamp-2 leading-tight">
                                            {{ $post->judul }}
                                        </h3>
                                        
                                        <p class="text-gray-600 text-sm line-clamp-3 leading-relaxed mb-4">
                                            {{ Str::limit($post->isi, 120) }}
                                        </p>
                                        
                                        <div class="flex items-center justify-between">
                                            <a href="#berita" onclick="showKejuaraanTab()" class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                                                Baca Selengkapnya →
                                            </a>
                                            <div class="flex items-center text-gray-400 text-xs">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                                </svg>
                                                Lihat Detail
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        </div>
                    </div>
                    
                    <!-- Right Button -->
                    <button id="nextBtn" class="flex-shrink-0 ml-4 bg-white shadow-lg rounded-full p-3 hover:bg-gray-50 transition-colors border border-gray-200 z-10">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Placeholder Card 1 -->
                        <div class="aspect-[4/3] bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-end p-6">
                            <p class="text-gray-800 font-medium">Belum ada data kejuaraan</p>
                        </div>
                        <!-- Placeholder Card 2 -->
                        <div class="aspect-[4/3] bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-end p-6">
                            <p class="text-gray-800 font-medium">Silakan tambahkan melalui admin panel</p>
                        </div>
                        <!-- Placeholder Card 3 -->
                        <div class="aspect-[4/3] bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-2xl flex items-end p-6">
                            <p class="text-gray-800 font-medium">Kategori: Kejuaraan</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- View All Button -->
            <div class="text-center mt-8">
                <a href="{{ route('gallery', ['category' => 'Kejuaraan']) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua Kejuaraan →
                </a>
            </div>
        </div>
    </section>

    <!-- Ekstrakurikuler Section - Exact match to mockup -->
    <section id="ekskul" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">EKSTRAKULIKULER</h2>
            
            @if($ekstrakurikulers->count() > 0)
                <div class="flex items-center">
                    <!-- Left Button -->
                    <button id="prevBtnEkskul" class="flex-shrink-0 mr-4 bg-white shadow-lg rounded-full p-3 hover:bg-gray-50 transition-colors border border-gray-200 z-10">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Carousel Container -->
                    <div class="flex-1 overflow-hidden">
                        <div id="carouselTrackEkskul" class="flex transition-transform duration-300 ease-in-out">
                            @foreach($ekstrakurikulers as $ekstrakurikuler)
                                <div class="w-1/2 md:w-1/3 lg:w-1/5 flex-shrink-0 px-2">
                                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                        <div class="aspect-square relative">
                                            @if($ekstrakurikuler->foto)
                                                <img src="{{ asset('storage/ekstrakurikuler/' . $ekstrakurikuler->foto) }}" 
                                                     alt="{{ $ekstrakurikuler->nama }}" 
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                                                        <span class="text-white text-lg">⚽</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-4">
                                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $ekstrakurikuler->nama }}</h3>
                                            <p class="text-gray-600 text-xs mb-3">{{ Str::limit($ekstrakurikuler->deskripsi, 60) }}</p>
                                            @if($ekstrakurikuler->pembina)
                                                <p class="text-gray-500 text-xs mb-1">Pembina: {{ $ekstrakurikuler->pembina }}</p>
                                            @endif
                                            @if($ekstrakurikuler->hari_kegiatan)
                                                <p class="text-gray-500 text-xs mb-3">{{ $ekstrakurikuler->hari_kegiatan }} 
                                                    @if($ekstrakurikuler->jam_mulai)
                                                        {{ $ekstrakurikuler->jam_mulai }}
                                                        @if($ekstrakurikuler->jam_selesai)
                                                            - {{ $ekstrakurikuler->jam_selesai }}
                                                        @endif
                                                    @endif
                                                </p>
                                            @endif
                                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-xs">Read More →</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Right Button -->
                    <button id="nextBtnEkskul" class="flex-shrink-0 ml-4 bg-white shadow-lg rounded-full p-3 hover:bg-gray-50 transition-colors border border-gray-200 z-10">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="text-gray-500 text-lg mb-2">Belum ada ekstrakurikuler</div>
                    <div class="text-gray-400 text-sm">Silakan tambahkan ekstrakurikuler melalui admin panel</div>
                </div>
            @endif
            
            <!-- View All Button -->
            <div class="text-center mt-8">
                <a href="{{ route('gallery', ['category' => 'Ekstrakurikuler']) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua Ekstrakulikuler →
                </a>
            </div>
        </div>
    </section>

    <!-- Agenda Section - Enhanced Design -->
    <section id="agenda" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">AGENDA SEKOLAH</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Left side - Agenda List -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Agenda Terdekat</h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 p-6 bg-gradient-to-r from-green-50 to-green-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Rantang Berbagi</h4>
                                <p class="text-sm text-gray-600">15 Oktober 2025</p>
                                <p class="text-sm text-gray-700 mt-1">Program berbagi makanan untuk sesama</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Upacara Bendera</h4>
                                <p class="text-sm text-gray-600">20 Oktober 2025</p>
                                <p class="text-sm text-gray-700 mt-1">Upacara bendera rutin setiap Senin</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 p-6 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Workshop Teknologi</h4>
                                <p class="text-sm text-gray-600">25 Oktober 2025</p>
                                <p class="text-sm text-gray-700 mt-1">Pelatihan teknologi terbaru untuk siswa</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 p-6 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Pameran Karya Siswa</h4>
                                <p class="text-sm text-gray-600">30 Oktober 2025</p>
                                <p class="text-sm text-gray-700 mt-1">Pameran hasil karya siswa SMKN 4 Bogor</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right side - Calendar -->
                <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-gray-200 rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">OKTOBER 2025</h3>
                        <p class="text-gray-600">Kalender Akademik</p>
                    </div>
                    
                    <!-- Calendar Grid -->
                    <div class="grid grid-cols-7 gap-2 text-center">
                        <!-- Days of week -->
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">S</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">M</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">T</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">W</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">T</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">F</div>
                        <div class="text-sm font-bold text-gray-600 py-3 bg-gray-100 rounded-lg">S</div>
                        
                        <!-- Calendar dates -->
                        <div class="py-3 text-gray-400 text-sm">29</div>
                        <div class="py-3 text-gray-400 text-sm">30</div>
                        <div class="py-3 text-gray-400 text-sm">31</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 roundedimage.pngr-pointer transition-colors">1</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">2</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">3</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">4</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">5</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">6</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">7</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">8</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">9</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">10</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">11</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">12</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">13</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">14</div>
                        <div class="py-3 text-gray-900 text-sm bg-green-200 text-green-800 rounded-lg font-semibold">15</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">16</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">17</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">18</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">19</div>
                        <div class="py-3 text-gray-900 text-sm bg-blue-200 text-blue-800 rounded-lg font-semibold">20</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">21</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">22</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">23</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">24</div>
                        <div class="py-3 text-gray-900 text-sm bg-purple-200 text-purple-800 rounded-lg font-semibold">25</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">26</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">27</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">28</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">29</div>
                        <div class="py-3 text-gray-900 text-sm bg-orange-200 text-orange-800 rounded-lg font-semibold">30</div>
                        <div class="py-3 text-gray-900 text-sm hover:bg-blue-100 rounded-lg cursor-pointer transition-colors">31</div>
                    </div>
                    
                    <!-- Legend -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Keterangan:</h4>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-200 rounded"></div>
                                <span class="text-gray-600">Rantang Berbagi</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-blue-200 rounded"></div>
                                <span class="text-gray-600">Upacara Bendera</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-purple-200 rounded"></div>
                                <span class="text-gray-600">Workshop</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-orange-200 rounded"></div>
                                <span class="text-gray-600">Pameran</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alumni Testimonials Section -->
    <section id="testimonials" class="py-16 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-4">TESTIMONI ALUMNI</h2>
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">
                Dengarkan pengalaman dan kesuksesan para alumni SMKN 4 Bogor yang telah berkarya di berbagai bidang
            </p>
            
            <!-- Testimonials Carousel -->
            <div class="relative">
                <div class="testimonials-track flex gap-6 animate-scroll">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">AS</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Ahmad Syahrul</h4>
                                <p class="text-xs text-gray-600">Alumni 2019 - Software Engineer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "SMKN 4 Bogor memberikan fondasi kuat dalam teknologi. Sekarang bekerja sebagai Software Engineer di perusahaan multinasional."
                        </p>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">SP</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Sari Permata</h4>
                                <p class="text-xs text-gray-600">Alumni 2020 - UI/UX Designer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Pengalaman di SMKN 4 Bogor mengajarkan tidak hanya skill teknis, tapi juga soft skill yang berguna dalam dunia kerja."
                        </p>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">RH</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Rizki Hidayat</h4>
                                <p class="text-xs text-gray-600">Alumni 2018 - Digital Marketing</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Guru-guru sangat mendukung dan memotivasi. Mereka membantu menemukan passion di bidang digital marketing."
                        </p>
                    </div>

                    <!-- Testimonial 4 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">DF</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Dedi Firmansyah</h4>
                                <p class="text-xs text-gray-600">Alumni 2019 - Automotive Tech</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Fasilitas praktek yang lengkap mempersiapkan dengan baik untuk terjun ke industri otomotif."
                        </p>
                    </div>

                    <!-- Testimonial 5 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">LM</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Lisa Maharani</h4>
                                <p class="text-xs text-gray-600">Alumni 2020 - Entrepreneur</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Program magang membuka peluang karir luar biasa. Sekarang memiliki bisnis kuliner sendiri."
                        </p>
                    </div>

                    <!-- Testimonial 6 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">BP</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Bayu Pratama</h4>
                                <p class="text-xs text-gray-600">Alumni 2021 - Product Manager</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Ekstrakurikuler robotika menumbuhkan minat di bidang teknologi. Sekarang bekerja di startup teknologi."
                        </p>
                    </div>

                    <!-- Testimonial 7 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">AN</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Andi Nugraha</h4>
                                <p class="text-xs text-gray-600">Alumni 2020 - Data Analyst</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Pembelajaran matematika dan statistik di SMKN 4 Bogor sangat membantu karir saya sebagai Data Analyst."
                        </p>
                    </div>

                    <!-- Testimonial 8 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">MW</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Maya Wulandari</h4>
                                <p class="text-xs text-gray-600">Alumni 2019 - Graphic Designer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Kelas desain grafis membuka mata saya tentang dunia kreatif. Sekarang bekerja di agensi advertising ternama."
                        </p>
                    </div>

                    <!-- Testimonial 9 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">FH</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Fajar Hakim</h4>
                                <p class="text-xs text-gray-600">Alumni 2018 - Network Engineer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Lab jaringan komputer yang lengkap mempersiapkan saya menjadi Network Engineer yang handal di perusahaan telekomunikasi."
                        </p>
                    </div>

                    <!-- Testimonial 10 -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">NS</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Nita Sari</h4>
                                <p class="text-xs text-gray-600">Alumni 2021 - Content Creator</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Ekstrakurikuler broadcasting mengasah kemampuan komunikasi. Sekarang sukses sebagai content creator dengan jutaan followers."
                        </p>
                    </div>

                    <!-- Duplicate testimonials for seamless loop -->
                    <!-- Testimonial 1 (duplicate) -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">AS</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Ahmad Syahrul</h4>
                                <p class="text-xs text-gray-600">Alumni 2019 - Software Engineer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "SMKN 4 Bogor memberikan fondasi kuat dalam teknologi. Sekarang bekerja sebagai Software Engineer di perusahaan multinasional."
                        </p>
                    </div>

                    <!-- Testimonial 2 (duplicate) -->
                    <div class="testimonial-card bg-gray-50 rounded-xl p-6 min-w-[300px] flex-shrink-0">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">SP</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Sari Permata</h4>
                                <p class="text-xs text-gray-600">Alumni 2020 - UI/UX Designer</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "Pengalaman di SMKN 4 Bogor mengajarkan tidak hanya skill teknis, tapi juga soft skill yang berguna dalam dunia kerja."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-12">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
                    <h3 class="text-2xl font-bold mb-4">Bergabunglah dengan Keluarga Besar SMKN 4 Bogor</h3>
                    <p class="text-blue-100 mb-6 max-w-2xl mx-auto">
                        Jadilah bagian dari alumni sukses yang telah membuktikan kualitas pendidikan di SMKN 4 Bogor
                    </p>
                    <a href="#kontak" class="inline-flex items-center bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                        Daftar Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        
        .animate-scroll {
            animation: scroll 30s linear infinite;
        }
        
        .testimonials-track:hover {
            animation-play-state: paused;
        }
        
        .testimonial-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>

    <!-- Contact Section - Exact match to mockup -->
    <section id="kontak" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">CONTACT</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Left side - Contact Form -->
                <div>
                    <form class="space-y-6">
                        <div>
                            <input type="text" placeholder="Nama" class="w-full border-0 border-b-2 border-gray-300 focus:border-blue-600 focus:ring-0 bg-transparent py-3 text-gray-900 placeholder-gray-500">
                        </div>
                        <div>
                            <input type="email" placeholder="E-Mail" class="w-full border-0 border-b-2 border-gray-300 focus:border-blue-600 focus:ring-0 bg-transparent py-3 text-gray-900 placeholder-gray-500">
                        </div>
                        <div>
                            <textarea placeholder="Pesan" rows="4" class="w-full border-0 border-b-2 border-gray-300 focus:border-blue-600 focus:ring-0 bg-transparent py-3 text-gray-900 placeholder-gray-500 resize-none"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white px-8 py-3 rounded-lg font-medium transition-colors">
                                Kirim
                            </button>
                        </div>
            </form>
                </div>
                
                <!-- Right side - Contact Info -->
                <div class="space-y-8">
                    <!-- School Info -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">SMK NEGERI 4 BOGOR</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-6 h-6 text-blue-600 mt-1">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-700">Jl. Raya Tajur, Kp. Buntar RT.02/RW.08</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-6 h-6 text-blue-600 mt-1">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-700">928-9889-7646</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-6 h-6 text-blue-600 mt-1">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-700">smkn4bogor@sch.id</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Placeholder -->
                    <div class="bg-gray-200 rounded-2xl h-64 flex items-center justify-center">
                        <p class="text-gray-500">Map placeholder</p>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-pink-500 rounded-full flex items-center justify-center text-white hover:bg-pink-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-black rounded-full flex items-center justify-center text-white hover:bg-gray-800 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tab Navigation JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            function switchTab(targetTab) {
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => {
                    btn.classList.remove('text-blue-600', 'bg-blue-50', 'border-b-2', 'border-blue-600');
                    btn.classList.add('text-gray-600');
                });
                
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('active');
                });

                // Add active class to clicked button
                const activeButton = document.getElementById(`tab-${targetTab}`);
                activeButton.classList.remove('text-gray-600');
                activeButton.classList.add('text-blue-600', 'bg-blue-50', 'border-b-2', 'border-blue-600');

                // Show corresponding content
                const activeContent = document.getElementById(`content-${targetTab}`);
                activeContent.classList.remove('hidden');
                activeContent.classList.add('active');
            }

            // Add click event listeners to all tab buttons
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');
                    switchTab(targetTab);
                });
            });
        });
    </script>

    <!-- Carousel JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Simple carousel for Kejuaraan
            setupSimpleCarousel('carouselTrack', 'prevBtn', 'nextBtn');
            
            // Simple carousel for Ekstrakurikuler  
            setupSimpleCarousel('carouselTrackEkskul', 'prevBtnEkskul', 'nextBtnEkskul');
        });

        function setupSimpleCarousel(trackId, prevBtnId, nextBtnId) {
            const track = document.getElementById(trackId);
            const prevBtn = document.getElementById(prevBtnId);
            const nextBtn = document.getElementById(nextBtnId);
            
            if (!track || !prevBtn || !nextBtn) {
                console.log('Elements not found:', trackId, prevBtnId, nextBtnId);
                return;
            }
            
            let currentPosition = 0;
            const cardWidth = track.children[0] ? track.children[0].offsetWidth + 16 : 300; // card width + gap
            
            function updateButtons() {
                const maxScroll = track.scrollWidth - track.parentElement.offsetWidth;
                prevBtn.style.opacity = currentPosition <= 0 ? '0.5' : '1';
                nextBtn.style.opacity = currentPosition >= maxScroll ? '0.5' : '1';
                prevBtn.disabled = currentPosition <= 0;
                nextBtn.disabled = currentPosition >= maxScroll;
            }
            
            function moveCarousel() {
                track.style.transform = `translateX(-${currentPosition}px)`;
                updateButtons();
            }
            
            prevBtn.onclick = function() {
                currentPosition = Math.max(0, currentPosition - cardWidth);
                moveCarousel();
                console.log('Prev clicked, position:', currentPosition);
            };
            
            nextBtn.onclick = function() {
                const maxScroll = track.scrollWidth - track.parentElement.offsetWidth;
                currentPosition = Math.min(maxScroll, currentPosition + cardWidth);
                moveCarousel();
                console.log('Next clicked, position:', currentPosition);
            };
            
            // Initialize
            setTimeout(() => {
                updateButtons();
                console.log(`${trackId} setup complete. Cards:`, track.children.length);
            }, 100);
        }


        // Function to show kejuaraan tab
        function showKejuaraanTab() {
            // Switch to kejuaraan tab
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('text-blue-600', 'bg-blue-50', 'border-b-2', 'border-blue-600');
                btn.classList.add('text-gray-600');
            });
            
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('active');
            });
            
            const kejuaraanBtn = document.getElementById('tab-kejuaraan');
            const kejuaraanContent = document.getElementById('content-kejuaraan');
            
            if (kejuaraanBtn && kejuaraanContent) {
                kejuaraanBtn.classList.add('text-blue-600', 'bg-blue-50', 'border-b-2', 'border-blue-600');
                kejuaraanBtn.classList.remove('text-gray-600');
                
                kejuaraanContent.classList.remove('hidden');
                kejuaraanContent.classList.add('active');
            }
        }
    </script>
@endsection
