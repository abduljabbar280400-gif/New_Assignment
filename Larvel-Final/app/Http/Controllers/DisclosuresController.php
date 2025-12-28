<?php

namespace App\Http\Controllers;

use App\Models\Disclosure;
use Illuminate\Http\Request;

class DisclosuresController extends Controller
{
    public function index()
    {
        return Disclosure::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
        ]);

        $item = Disclosure::create([
            'text' => $request->text,
        ]);

        return response()->json($item, 201);
    }
}
