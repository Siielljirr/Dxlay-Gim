<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil semua data gim dari database
        $games = Game::with('category')
            ->latest('id_game')
            ->get();

        // Mengambil gim terbaru sebagai gim unggulan
        $featured = $games->first();

        // Mengambil semua kategori
        $categories = Category::orderBy('id_category')->get();

        return view('home', compact(
            'games',
            'featured',
            'categories'
        ));
    }
}
