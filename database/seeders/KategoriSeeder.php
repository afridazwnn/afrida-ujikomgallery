<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['judul' => 'Berita'],
            ['judul' => 'Kejuaraan'],
            ['judul' => 'Ekstrakurikuler'],
            ['judul' => 'Agenda'],
            ['judul' => 'Prestasi'],
            ['judul' => 'Kegiatan'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}