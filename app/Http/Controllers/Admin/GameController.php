<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::with('category')
            ->when($request->q, fn ($q, $s) => $q->where('nama_game', 'like', "%{$s}%"))
            ->latest('id_game')
            ->paginate(10)
            ->withQueryString();

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::orderBy('id_category')->get();

        return view('admin.games.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['id_user'] = Auth::id();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $game = Game::create($data);
        $this->saveScreenshots($request, $game);

        return redirect()->route('admin.games.index')->with('success', 'Gim berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('id_category')->get();

        return view('admin.games.form', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            if ($game->cover) {
                Storage::disk('public')->delete($game->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $game->update($data);
        $this->saveScreenshots($request, $game);

        return redirect()->route('admin.games.index')->with('success', 'Gim berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->cover) {
            Storage::disk('public')->delete($game->cover);
        }

        foreach ($game->screenshots as $shot) {
            Storage::disk('public')->delete($shot->path);
            $shot->delete();
        }

        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Gim berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_game'     => 'required|string|max:150',
            'id_category'   => 'required|exists:categories,id_category',
            'harga'         => 'required|integer|min:0',
            'pengembang'    => 'required|string|max:150',
            'tanggal_rilis' => 'required|date',
            'link_itch_io'  => 'nullable|url|max:255',
            'deskripsi'     => 'nullable|string',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'screenshots'   => 'nullable|array|max:10',
            'screenshots.*' => 'image|mimes:jpg,jpeg,png|max:4096',
        ], [
            'nama_game.required'     => 'Nama gim wajib diisi.',
            'id_category.required'   => 'Pilih kategori.',
            'id_category.exists'     => 'Kategori tidak valid.',
            'harga.required'         => 'Harga wajib diisi.',
            'harga.min'              => 'Harga tidak boleh negatif.',
            'pengembang.required'    => 'Pengembang wajib diisi.',
            'tanggal_rilis.required' => 'Tanggal rilis wajib diisi.',
            'link_itch_io.url'       => 'Link itch.io harus diawali https://',
            'cover.image'            => 'Cover harus berupa gambar.',
            'cover.max'              => 'Ukuran cover maksimal 4 MB.',
            'screenshots.*.image'    => 'Screenshot harus berupa gambar.',
            'screenshots.*.max'      => 'Ukuran tiap screenshot maksimal 4 MB.',
        ]);
    }

    private function saveScreenshots(Request $request, Game $game): void
    {
        if (! $request->hasFile('screenshots')) {
            return;
        }

        foreach ($request->file('screenshots') as $file) {
            $game->screenshots()->create([
                'path' => $file->store('screenshots', 'public'),
            ]);
        }
    }
}