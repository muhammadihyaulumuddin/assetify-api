<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Asset::with(['category', 'location'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:assets,code',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'assigned_to' => 'nullable|integer',
            'status' => 'required|string',
            'condition' => 'required|string',
            'purchase_date' => 'nullable|date',
            'value' => 'nullable|numeric',
            'image' => 'nullable|string',
        ]);
        $asset = Asset::create($data);
        return response()->json($asset, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Asset::with(['category', 'location'])->findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $asset = Asset::findOrFail($id);
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:assets,code',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'assigned_to' => 'nullable|integer',
            'status' => 'required|string',
            'condition' => 'required|string',
            'purchase_date' => 'nullable|date',
            'value' => 'nullable|numeric',
            'image' => 'nullable|string',
        ]);
        $asset->update($data);
        return response()->json($asset);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Asset::destroy($id);
        return response()->json(['message' => 'Dihapus']);
    }
}
