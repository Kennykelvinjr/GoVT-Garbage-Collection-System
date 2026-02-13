<?php

namespace App\Http\Controllers\Government\Location;

use App\Http\Controllers\Controller;
use App\Models\Ward;
use App\Models\District;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::with('district')->withCount('streets')->get();
        $districts = District::all();
        return view('government.location.wards.index', compact('wards', 'districts') + ['title' => 'Wards']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'district_id' => 'required|exists:districts,id',
        ]);
        Ward::create($request->all());
        return back()->with('flash_success', 'Ward created successfully.');
    }

    public function update(Request $request, Ward $ward)
    {
        $request->validate([
            'name' => 'required',
            'district_id' => 'required|exists:districts,id',
        ]);
        $ward->update($request->all());
        return back()->with('flash_success', 'Ward updated successfully.');
    }

    public function destroy(Ward $ward)
    {
        $ward->delete();
        return back()->with('flash_success', 'Ward deleted successfully.');
    }
}
