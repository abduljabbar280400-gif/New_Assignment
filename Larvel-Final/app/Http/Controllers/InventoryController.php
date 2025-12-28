<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return InventoryItem::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'item' => 'required|string',
        ]);

        $item = InventoryItem::create([
            'item'  => $request->item,
            'stock' => 20,
        ]);

        return response()->json($item, 201);
    }

    public function update(Request $request, InventoryItem $item)
    {
        if ($request->has('stock')) {
            $item->stock = $request->stock;
        }

        $item->save();

        return $item;
    }
}
