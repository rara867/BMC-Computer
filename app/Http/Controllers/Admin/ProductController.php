<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const RULES = [
        'name' => 'required|max:150',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|max:5000',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ];

    public static function dropImage(Product $p): void
    {
        if ($p->image) @unlink(public_path('uploads/'.$p->image));
    }

    private function save(Request $r, Product $p)
    {
        $d = $r->validate(self::RULES);
        if ($f = $r->file('image')) {
            self::dropImage($p);
            $d['image'] = bin2hex(random_bytes(8)).'.'.$f->extension();
            $f->move(public_path('uploads'), $d['image']);
        } else {
            unset($d['image']);
        }
        $p->fill($d)->save();
    }

    public function index() { return view('admin.products.index', ['products' => Product::with('category')->latest()->paginate(15)]); }

    public function create() { return view('admin.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]); }

    public function store(Request $r)
    {
        $this->save($r, new Product);

        return redirect()->route('admin.products.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Product $product) { return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]); }

    public function update(Request $r, Product $product)
    {
        $this->save($r, $product);

        return redirect()->route('admin.products.index')->with('ok', 'Produk diubah.');
    }

    public function destroy(Product $product)
    {
        self::dropImage($product);
        $product->delete();

        return back()->with('ok', 'Produk dihapus.');
    }
}
