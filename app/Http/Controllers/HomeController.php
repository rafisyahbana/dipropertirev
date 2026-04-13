<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::active()->featured()->latest()->take(6)->get();
        $latestProperties   = Property::active()->latest()->take(8)->get();
        $forSale            = Property::active()->where('status', 'dijual')->count();
        $forRent            = Property::active()->where('status', 'disewa')->count();
        $totalProperties    = Property::active()->count();
        $cities             = Property::active()->distinct('city')->pluck('city');

        return view('beranda', compact(
            'featuredProperties', 'latestProperties',
            'forSale', 'forRent', 'totalProperties', 'cities'
        ));
    }
}
