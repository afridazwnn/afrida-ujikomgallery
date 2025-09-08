<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Bogor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-black">

    <!-- Header / Navbar sesuai desain -->
    <header class="w-full bg-white/90 backdrop-blur border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-9 object-contain">
                    <a href="{{ route('home') }}" class="text-lg sm:text-xl font-semibold tracking-wide">SMKN 4 BOGOR</a>
                </div>

                <nav class="hidden md:flex items-center gap-6 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">🏠</span> Beranda</a>
                    <a href="#visi" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">⭐</span> Visi Misi</a>
                    <a href="#berita" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">📰</span> Berita</a>
                    <a href="#ekskul" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">🏫</span> Ekstrakurikuler</a>
                    <a href="#agenda" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">📅</span> Agenda</a>
                    <a href="#kontak" class="hover:text-blue-700 flex items-center gap-2"><span class="inline-block">✉️</span> Kontak</a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 rounded-full border px-3 py-1 text-sm">
                        <span>🔍</span>
                        <input type="text" placeholder="Search" class="outline-none border-0 focus:ring-0 p-0 text-sm placeholder-gray-400">
                    </div>

                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-full">
                            <span>Login</span>
                        </a>
                    @endguest

                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 border hover:border-blue-700 hover:text-blue-700 text-sm font-medium px-4 py-2 rounded-full">
                            <span>Dashboard</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-full">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer warna krem -->
    <footer class="bg-[#f5deb3] text-black text-center py-6">
        <p>2025 - 2030 SMK Negeri 4 Bogor . All Right Reserved • Privacy • Cookie Policy • Terms of Service</p>
    </footer>

</body>
</html>
