<?php

namespace App\Http\Controllers\Government\Location;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::withCount('districts')->get();
        return view('government.location.regions.index', compact('regions') + ['title' => 'Regions']);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:regions,name']);
        Region::create($request->all());
        return back()->with('flash_success', 'Region created successfully.');
    }

    public function update(Request $request, Region $region)
    {
        $request->validate(['name' => 'required|unique:regions,name,' . $region->id]);
        $region->update($request->all());
        return back()->with('flash_success', 'Region updated successfully.');
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return back()->with('flash_success', 'Region deleted successfully.');
    }
}
