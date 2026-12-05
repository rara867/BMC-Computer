<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private function data(Request $r) { return $r->validate(['title' => 'required|max:150', 'body' => 'nullable|max:2000']); }

    public function index(string $type)
    {
        return view('admin.items.index', ['type' => $type, 'label' => Item::TYPES[$type], 'items' => Item::where('type', $type)->orderBy('id')->get()]);
    }

    public function store(Request $r, string $type)
    {
        Item::create($this->data($r) + ['type' => $type]);

        return back()->with('ok', 'Ditambahkan.');
    }

    public function update(Request $r, string $type, Item $item)
    {
        abort_unless($item->type === $type, 404);
        $item->update($this->data($r));

        return back()->with('ok', 'Diubah.');
    }

    public function destroy(string $type, Item $item)
    {
        abort_unless($item->type === $type, 404);
        $item->delete();

        return back()->with('ok', 'Dihapus.');
    }
}
