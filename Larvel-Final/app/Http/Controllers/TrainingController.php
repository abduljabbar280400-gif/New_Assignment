<?php

namespace App\Http\Controllers;

use App\Models\TrainingItem;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        return TrainingItem::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
        ]);

        $item = TrainingItem::create([
            'title'     => $request->title,
            'completed' => false,
        ]);

        return response()->json($item, 201);
    }

    public function update(Request $request, TrainingItem $item)
    {
        if ($request->has('completed')) {
            $item->completed = $request->boolean('completed');
        }

        $item->save();

        return $item;
    }
}
