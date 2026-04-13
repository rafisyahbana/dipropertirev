<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(15);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => 'required|in:rumah,apartemen,tanah,ruko,villa,kost',
            'status'        => 'required|in:dijual,disewa',
            'price'         => 'required|numeric|min:0',
            'price_period'  => 'nullable|string',
            'address'       => 'required|string',
            'city'          => 'required|string',
            'province'      => 'required|string',
            'district'      => 'nullable|string',
            'description'   => 'required|string',
            'bedrooms'      => 'nullable|integer',
            'bathrooms'     => 'nullable|integer',
            'floors'        => 'nullable|integer',
            'building_area' => 'nullable|numeric',
            'land_area'     => 'nullable|numeric',
            'certificate'   => 'nullable|string',
            'facing'        => 'nullable|string',
            'condition'     => 'nullable|string',
            'whatsapp'      => 'nullable|string|max:20',
            'contact_name'  => 'nullable|string|max:100',
            'is_featured'   => 'nullable|boolean',
            'is_active'     => 'nullable|boolean',
            'is_furnished'  => 'nullable|boolean',
            'images.*'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $validated['slug']        = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']   = $request->boolean('is_active', true);
        $validated['is_furnished']= $request->boolean('is_furnished');

        $imageNames = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('properties', $name, 'public');
                $imageNames[] = $name;
            }
        }
        $validated['images']     = $imageNames;
        $validated['main_image'] = $imageNames[0] ?? null;

        Property::create($validated);
        return redirect()->route('admin.properties.index')->with('success', 'Properti berhasil ditambahkan!');
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => 'required',
            'status'        => 'required',
            'price'         => 'required|numeric',
            'address'       => 'required',
            'city'          => 'required',
            'province'      => 'required',
            'description'   => 'required',
            'whatsapp'      => 'nullable|string|max:20',
            'contact_name'  => 'nullable|string|max:100',
            'images.*'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']   = $request->boolean('is_active', true);
        $validated['is_furnished']= $request->boolean('is_furnished');

        if ($request->hasFile('images')) {
            $imageNames = $property->images ?? [];
            foreach ($request->file('images') as $image) {
                $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('properties', $name, 'public');
                $imageNames[] = $name;
            }
            $validated['images']     = $imageNames;
            $validated['main_image'] = $imageNames[0] ?? $property->main_image;
        }

        $property->update($validated);
        return redirect()->route('admin.properties.index')->with('success', 'Properti berhasil diperbarui!');
    }

    public function destroy(Property $property)
    {
        if ($property->images) {
            foreach ($property->images as $img) {
                Storage::disk('public')->delete('properties/' . $img);
            }
        }
        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Properti berhasil dihapus!');
    }

    public function toggleFeatured(Property $property)
    {
        $property->update(['is_featured' => !$property->is_featured]);
        return back()->with('success', 'Status unggulan diperbarui!');
    }
}
