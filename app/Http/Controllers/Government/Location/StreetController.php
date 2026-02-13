<?php

namespace App\Http\Controllers\Government\Location;

use App\Http\Controllers\Controller;
use App\Models\Street;
use App\Models\Ward;
use Illuminate\Http\Request;

class StreetController extends Controller
{
    public function index()
    {
        $streets = Street::with('ward')->withCount('households')->get();
        $wards = Ward::all();
        return view('government.location.streets.index', compact('streets', 'wards') + ['title' => 'Streets']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'ward_id' => 'required|exists:wards,id',
        ]);
        Street::create($request->all());
        return back()->with('flash_success', 'Street created successfully.');
    }

    public function update(Request $request, Street $street)
    {
        $request->validate([
            'name' => 'required',
            'ward_id' => 'required|exists:wards,id',
        ]);
        $street->update($request->all());
        return back()->with('flash_success', 'Street updated successfully.');
    }

    public function destroy(Street $street)
    {
        $street->delete();
        return back()->with('flash_success', 'Street deleted successfully.');
    }
}
