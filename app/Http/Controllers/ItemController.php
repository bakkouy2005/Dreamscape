<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Item::query();
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('rarity')) {
            $query->where('rarity', $request->rarity);
        }
        if ($request->filled('required_level')) {
            $query->where('required_level', $request->required_level);
        }
        $items = $query->get();

        return view('items.index', ['items' => $items]);
    }
}
