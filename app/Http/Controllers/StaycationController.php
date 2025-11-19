<?php

namespace App\Http\Controllers;

use App\Models\Staycation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaycationController extends Controller
{
    public function index()
    {
        $staycations = Staycation::latest()->get();
        return view('staycations.index', compact('staycations'));
    }

    public function create()
    {
        return view('staycations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('staycations', 'public');
        }

        if ($request->has('amenities')) {
            $validated['amenities'] = json_encode($request->amenities);
        }

        $validated['is_available'] = $request->has('is_available');

        Staycation::create($validated);

        return redirect()->route('staycations.index')
            ->with('success', 'Staycation berhasil dibuat!');
    }

    public function show(Staycation $staycation)
    {
        return view('staycations.show', compact('staycation'));
    }

    public function edit(Staycation $staycation)
    {
        return view('staycations.edit', compact('staycation'));
    }

    public function update(Request $request, Staycation $staycation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($staycation->image) {
                Storage::disk('public')->delete($staycation->image);
            }
            $validated['image'] = $request->file('image')->store('staycations', 'public');
        }

        if ($request->has('amenities')) {
            $validated['amenities'] = json_encode($request->amenities);
        }

        $validated['is_available'] = $request->has('is_available');

        $staycation->update($validated);

        return redirect()->route('staycations.index')
            ->with('success', 'Staycation berhasil diupdate!');
    }

    public function destroy(Staycation $staycation)
    {
        if ($staycation->image) {
            Storage::disk('public')->delete($staycation->image);
        }

        $staycation->delete();

        return redirect()->route('staycations.index')
            ->with('success', 'Staycation berhasil dihapus!');
    }
}