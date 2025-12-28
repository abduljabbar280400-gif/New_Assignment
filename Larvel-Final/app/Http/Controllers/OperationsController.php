<?php

namespace App\Http\Controllers;

use App\Models\OperationTask;
use Illuminate\Http\Request;

class OperationsController extends Controller
{
    public function index()
    {
        return OperationTask::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|string',
        ]);

        $item = OperationTask::create([
            'task' => $request->task,
        ]);

        return response()->json($item, 201);
    }
}
