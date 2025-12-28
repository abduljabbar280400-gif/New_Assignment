<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    public function index()
    {
        return Patient::orderBy('id', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $patient = Patient::create([
            'name' => $request->name,
            'status' => 'pending',
        ]);

        return response()->json($patient, 201);
    }

    public function update(Request $request, Patient $patient)
    {
        if ($request->has('status')) {
            $patient->status = $request->status;
        }

        $patient->save();

        return $patient;
    }
}
