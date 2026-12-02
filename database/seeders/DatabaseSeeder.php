<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@pusatrilis.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $cats = [];
        foreach ([
            ['Adventure', 'Gim petualangan'],
            ['Horror', 'Gim bertema horor'],
            ['Action', 'Gim aksi'],
            ['Puzzle', 'Gim teka-teki'],
        ] as [$nama, $deskripsi]) {
            $cats[$nama] = Category::create([
                'nama_category' => $nama,
                'deskripsi' => $deskripsi,
            ]);
        }

        $games = [
            ['Judul Gim 1', 'Adventure', 0],
            ['Judul Gim 2', 'Horror', 0],
            ['Judul Gim 3', 'Action', 10000],
            ['Judul Gim 4', 'Puzzle', 0],
            ['Judul Gim 5', 'Adventure', 0],
            ['Judul Gim 6', 'Action', 0],
        ];

        foreach ($games as [$nama, $kategori, $harga]) {
            Game::create([
                'id_category' => $cats[$kategori]->id_category,
                'id_user' => $admin->id_user,
                'nama_game' => $nama,
                'deskripsi' => 'Deskripsi lengkap gim, cerita, dan cara bermain.',
                'link_itch_io' => 'https://itch.io',
                'link_github' => 'https://github.com',
                'harga' => $harga,
                'pengembang' => 'Nama Studio',
                'tanggal_rilis' => '2026-11-26',
            ]);
        }
    }
}