<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;

class OrganizationController extends Controller
{
    public function index()
    {
        return response()->json(Organization::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city'    => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
        ]);

        $organization = Organization::create($validated);
        return response()->json($organization, 201);
    }

    public function show($id)
    {
        return response()->json(Organization::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'sometimes|string|max:255',
            'country' => 'sometimes|string|max:255',
            'city'    => 'sometimes|string|max:255',
            'contact' => 'nullable|string|max:255',
        ]);

        $organization->update($validated);
        return response()->json($organization);
    }

    public function destroy($id)
    {
        Organization::findOrFail($id)->delete();
        return response()->json(['message' => 'Organization deleted successfully']);
    }
}
