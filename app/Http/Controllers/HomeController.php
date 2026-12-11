<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Item;
use App\Models\Post;

/** Landing page: a taste of each module. */
class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'items'  => Item::with('category')->latest()->take(6)->get(),
            'alerts' => Alert::withCount('confirmations')->where('status', 'active')->latest()->take(4)->get(),
            'posts'  => Post::with('author')->withCount('comments')->latest()->take(3)->get(),
        ]);
    }
}
