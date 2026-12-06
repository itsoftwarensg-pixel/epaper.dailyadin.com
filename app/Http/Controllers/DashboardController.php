<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Edition;
use App\Models\Paper;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'categories' => Category::where('status', 1)->count(),
            'editions' => Edition::count(),
            'papers' => Paper::count(),
            'users' => User::count()
        ]);
    }
}
