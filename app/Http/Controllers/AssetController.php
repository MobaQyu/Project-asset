<?php
// app/Http/Controllers/AssetController.php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with('category')->latest();
        
        // Search filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $assets = $query->paginate(10);
        $categories = Category::all();
        
        return view('assets.index', compact('assets', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('assets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'required|string|unique:assets',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'status' => 'required|in:available,in_use,maintenance,broken',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
        ]);

        Asset::create($request->all());

        return redirect()->route('assets.index')
            ->with('success', 'Asset berhasil ditambahkan!');
    }

    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = Category::all();
        return view('assets.edit', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'required|string|unique:assets,serial_number,' . $asset->id,
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'status' => 'required|in:available,in_use,maintenance,broken',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
        ]);

        $asset->update($request->all());

        return redirect()->route('assets.index')
            ->with('success', 'Asset berhasil diupdate!');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')
            ->with('success', 'Asset berhasil dihapus!');
    }
}