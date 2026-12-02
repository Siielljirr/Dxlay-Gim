<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id_category')->get();

        $games = Game::with('category')
            // Search: nama gim ATAU nama kategori
            ->when($request->q, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_game', 'like', "%{$search}%")
                      ->orWhereHas('category', function ($cat) use ($search) {
                          $cat->where('nama_category', 'like', "%{$search}%");
                      });
                });
            })
            // Filter berdasarkan sidebar kategori
            ->when($request->kategori, fn ($q, $id) => $q->where('id_category', $id))
            ->latest('id_game')
            ->paginate(9)
            ->withQueryString();

        return view('catalog', compact('games', 'categories'));
    }

    public function show(Game $game)
    {
        $game->load(['category', 'screenshots']);

        return view('games.show', compact('game'));
    }

    // Langsung teruskan ke itch.io (tanpa halaman perantara)
    public function play(Game $game)
    {
        abort_unless($game->link_itch_io, 404);

        return redirect()->away($game->link_itch_io);
    }
}