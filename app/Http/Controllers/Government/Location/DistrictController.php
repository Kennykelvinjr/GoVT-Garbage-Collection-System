<?php

namespace App\Http\Controllers\Government\Location;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Region;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::with('region')->withCount('wards')->get();
        $regions = Region::all();
        return view('government.location.districts.index', compact('districts', 'regions') + ['title' => 'Districts']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'region_id' => 'required|exists:regions,id',
        ]);
        District::create($request->all());
        return back()->with('flash_success', 'District created successfully.');
    }

    public function update(Request $request, District $district)
    {
        $request->validate([
            'name' => 'required',
            'region_id' => 'required|exists:regions,id',
        ]);
        $district->update($request->all());
        return back()->with('flash_success', 'District updated successfully.');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return back()->with('flash_success', 'District deleted successfully.');
    }
}
