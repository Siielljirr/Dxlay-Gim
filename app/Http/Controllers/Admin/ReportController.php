<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;

class ReportController extends Controller
{
    public function __invoke()
    {
        return view('admin.report', [
            'totalGames' => Game::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
            'recap' => Category::withCount('games')->orderBy('id_category')->get(),
        ]);
    }
}