<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\Post;
use App\Models\User;

/** Admin dashboard: statistics + latest signups. */
class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'users'       => User::count(),
            'items'       => Item::count(),
            'alerts'      => Alert::where('status', 'active')->count(),
            'posts'       => Post::count(),
            'requests'    => BorrowRequest::where('status', 'pending')->count(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestItems' => Item::with('owner')->latest()->take(5)->get(),
        ]);
    }
}
