<?php

namespace App\Http\Controllers;

use App\Models\BillingRecord;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        return BillingRecord::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
        ]);

        $record = BillingRecord::create([
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        return response()->json($record, 201);
    }

    public function update(Request $request, BillingRecord $record)
    {
        if ($request->has('status')) {
            $record->status = $request->status;
        }

        $record->save();

        return $record;
    }
}
