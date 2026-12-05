<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'products' => Product::count(),
            'categories' => Category::count(),
            'counts' => Item::selectRaw('type, count(*) c')->groupBy('type')->pluck('c', 'type'),
            'latest' => Product::with('category')->latest()->take(5)->get(),
        ]);
    }
}
