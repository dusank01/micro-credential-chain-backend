<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        return response()->json(Certificate::with('organization')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'organization_id'  => 'required|exists:organizations,id',
            'issued_at'        => 'nullable|date',
            'learning_outcomes'=> 'nullable|string',
            'prerequisites'    => 'nullable|string',
            'duration'         => 'nullable|string|max:255',
        ]);

        $certificate = Certificate::create($validated);
        return response()->json($certificate, 201);
    }

    public function show($id)
    {
        return response()->json(Certificate::with('organization')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $certificate = Certificate::findOrFail($id);

        $validated = $request->validate([
            'name'             => 'sometimes|string|max:255',
            'organization_id'  => 'sometimes|exists:organizations,id',
            'issued_at'        => 'nullable|date',
            'learning_outcomes'=> 'nullable|string',
            'prerequisites'    => 'nullable|string',
            'duration'         => 'nullable|string|max:255',
        ]);

        $certificate->update($validated);
        return response()->json($certificate);
    }

    public function destroy($id)
    {
        Certificate::findOrFail($id)->delete();
        return response()->json(['message' => 'Certificate deleted successfully']);
    }
}
