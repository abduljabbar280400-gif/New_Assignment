<?php

namespace App\Http\Controllers;

use App\Models\PackagingItem;
use Illuminate\Http\Request;

class PackagingController extends Controller
{
    public function index()
    {
        return PackagingItem::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
        ]);

        $item = PackagingItem::create([
            'type' => $request->type,
        ]);

        return response()->json($item, 201);
    }
}
