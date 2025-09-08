@extends('layouts.app')

@section('content')
    <!-- Hero / Banner sesuai mockup -->
    <section class="relative">
        <div class="h-[420px] w-full bg-center bg-cover" style="background-image:url('{{ asset('images/hero-campus.jpg') }}')"></div>
        <div class="absolute inset-0 flex items-start">
            <div class="max-w-7xl mx-auto w-full px-6">
                <div class="pt-20">
                    <p class="text-white text-base drop-shadow">Welcome KR4B4T at</p>
                    <h1 class="text-white text-5xl sm:text-6xl font-extrabold leading-tight drop-shadow">
                        Sekolah Pusat
                        <br />
                        Keunggulan
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi + icon row sesuai mockup -->
    <section id="visi" class="relative py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="grid grid-cols-2 gap-6">
                    <div class="aspect-square rounded-2xl bg-blue-100"></div>
                    <div class="aspect-square rounded-2xl bg-green-100"></div>
                    <div class="aspect-square rounded-2xl bg-indigo-100"></div>
                    <div class="aspect-square rounded-2xl bg-yellow-100"></div>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-wide mb-3">VISI MISI</h2>
                    <p class="text-gray-700">Dedikasi terhadap kualitas layanan pelanggan tertinggi yang disampaikan dengan kehangatan.</p>
                    <ul class="mt-4 space-y-2 text-gray-700 list-disc list-inside">
                        <li>usushshs</li>
                        <li>jshshshshs</li>
                        <li>jsjsjsjsjjs</li>
                        <li>shshhshs</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex justify-center gap-4">
                <button class="flex items-center gap-2 bg-white border rounded-xl px-5 py-3 shadow"><span>📰</span> Berita</button>
                <button class="flex items-center gap-2 bg-white border rounded-xl px-5 py-3 shadow"><span>🏆</span> Kejuaraan</button>
                <button class="flex items-center gap-2 bg-white border rounded-xl px-5 py-3 shadow"><span>🏫</span> Eskul</button>
                <button class="flex items-center gap-2 bg-white border rounded-xl px-5 py-3 shadow"><span>📅</span> Agenda</button>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="#berita" class="px-6 py-2 rounded-full bg-blue-800 text-white text-sm">Lihat Semua Berita →</a>
            </div>
        </div>
    </section>

    <!-- Berita highlight sesuai mockup -->
    <section id="berita" class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="aspect-[4/3] rounded-2xl bg-blue-100"></div>
                <div>
                    <h3 class="text-xl font-bold">Siswa dan Siswi SMKN 4 Bogor berhasil meraih juara 1 Volly tingkat Provinsi</h3>
                    <p class="mt-3 text-gray-700 text-sm leading-6">Bank Jatim masih di posisi kedua dengan 8 poin berkat tiga kemenangan dan sekali kalah. Tim asuhan Eko Waluyo ini masih menunggu hasil laga TNI AL melawan Kharisma Premium untuk kepastian lolos ke final four. Jika Kharisma yang menang.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- KEJUARAAN grid ringkas sesuai mockup -->
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-center text-2xl font-extrabold tracking-wide mb-6">KEJUARAAN</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="aspect-[4/3] rounded-2xl bg-blue-100 flex items-end justify-center p-3 text-xs">Tim Volly putra lolos ke Tingkat Provinsi</div>
                <div class="aspect-[4/3] rounded-2xl bg-green-100 flex items-end justify-center p-3 text-xs">Tim Volly putra lolos ke Tingkat Provinsi</div>
                <div class="aspect-[4/3] rounded-2xl bg-indigo-100 flex items-end justify-center p-3 text-xs">Tim Volly putra lolos ke Tingkat Provinsi</div>
            </div>
        </div>
    </section>

    <!-- Ekstrakurikuler -->
    <section id="ekskul" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center">EKSTRAKULIKULER</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4 border rounded shadow">Pramuka</div>
                <div class="p-4 border rounded shadow">Futsal</div>
                <div class="p-4 border rounded shadow">Paskibraka</div>
                <div class="p-4 border rounded shadow">PMR</div>
            </div>
            <div class="text-center mt-6">
                <a href="#" class="text-blue-600">Lihat Semua Ekstrakuler</a>
            </div>
        </div>
    </section>

    <!-- Agenda + kalender singkat -->
    <section id="agenda" class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center">AGENDA SEKOLAH</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 border rounded shadow">Rantang Berbagi</div>
                <div class="p-4 border rounded shadow">Rantang Berbagi</div>
                <div class="p-4 border rounded shadow">Rantang Berbagi</div>
            </div>
        </div>
    </section>

    <!-- Kontak + alamat kanan -->
    <section id="kontak" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">KONTAK</h2>
            <p class="mb-4">Jl. Raya Tajur, Kp. Buntar RT.02/RW.08</p>
            <p class="mb-4">Email: smkn4bogor@sch.id</p>
            <form class="max-w-xl mx-auto text-left">
                <input type="text" placeholder="Nama" class="border p-2 w-full mb-2 rounded">
                <input type="email" placeholder="E-Mail" class="border p-2 w-full mb-2 rounded">
                <textarea placeholder="Pesan" class="border p-2 w-full mb-2 rounded"></textarea>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
            </form>
            <p class="mt-2 text-sm text-gray-600">* Anda tidak perlu login untuk mengisi kritik dan saran</p>
        </div>
    </section>
@endsection
