<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::active();

        if ($request->filled('status'))  { $query->where('status', $request->status); }
        if ($request->filled('type'))    { $query->where('type', $request->type); }
        if ($request->filled('city'))    { $query->where('city', 'like', '%' . $request->city . '%'); }
        if ($request->filled('search'))  {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }
        if ($request->filled('min_price')) { $query->where('price', '>=', $request->min_price); }
        if ($request->filled('max_price')) { $query->where('price', '<=', $request->max_price); }
        if ($request->filled('bedrooms'))  { $query->where('bedrooms', '>=', $request->bedrooms); }

        $sort = $request->get('sort', 'latest');
        match($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default      => $query->latest(),
        };

        $properties = $query->paginate(12)->withQueryString();
        $cities     = Property::active()->distinct('city')->pluck('city');

        return view('properties.index', compact('properties', 'cities'));
    }

    public function show($slug)
    {
        $property = Property::active()->where('slug', $slug)->firstOrFail();
        $property->increment('views');

        $related = Property::active()
            ->where('id', '!=', $property->id)
            ->where(function($q) use ($property) {
                $q->where('city', $property->city)
                  ->orWhere('type', $property->type);
            })
            ->take(4)->get();

        return view('properties.show', compact('property', 'related'));
    }
}
