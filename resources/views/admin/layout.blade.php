<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="font-sans antialiased text-black">
    <header class="w-full bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="font-bold">Admin Panel</div>
            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700">Beranda</a>
                <a href="{{ route('admin.statistics') }}" class="hover:text-blue-700">Statistik Postingan</a>
                <a href="{{ route('admin.posts.index') }}" class="hover:text-blue-700">Pengelolaan</a>
            </nav>
        </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>


