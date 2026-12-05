<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function items(string $type) { return Item::where('type', $type)->orderBy('id')->get(); }

    public function home()
    {
        return view('pages.home', [
            'advantages' => $this->items('advantage'),
            'services' => $this->items('service'),
            'latest' => Product::with('category')->latest()->take(6)->get(),
            's' => \App\Models\Setting::all_(),
        ]);
    }

    public function profile()
    {
        return view('pages.profile', [
            'missions' => $this->items('mission'),
            'services' => $this->items('service'),
            'values' => $this->items('value'),
        ]);
    }

    public function products(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $products = Product::with('category')
            ->when($q, fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('description', 'like', "%$q%")))
            ->when($r->query('kategori'), fn ($x, $c) => $x->where('category_id', $c))
            ->latest()->paginate(12)->withQueryString();

        return view('pages.products', ['products' => $products, 'categories' => Category::orderBy('name')->get(), 'q' => $q]);
    }

    public function product(Product $product)
    {
        return view('pages.product', ['product' => $product->load('category')]);
    }

    public function howToBuy() { return view('pages.how', ['s' => \App\Models\Setting::all_()]); }
}
