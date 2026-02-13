<?php

namespace App\Http\Controllers\Government\Household;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Street;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HouseholdController extends Controller
{
    public function index()
    {
        $households = Household::with(['street', 'company', 'payments'])->get();
        $streets = Street::all();
        $companies = Company::all();
        return view('government.households.index', compact('households', 'streets', 'companies') + ['title' => 'Households']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'street_id' => 'required|exists:streets,id',
            'company_id' => 'required|exists:companies,id',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

        Household::create($data);
        return back()->with('flash_success', 'Household created successfully.');
    }

    public function update(Request $request, Household $household)
    {
        $request->validate([
            'address' => 'required',
            'street_id' => 'required|exists:streets,id',
            'company_id' => 'required|exists:companies,id',
        ]);
        $household->update($request->all());
        return back()->with('flash_success', 'Household updated successfully.');
    }

    public function destroy(Household $household)
    {
        $household->delete();
        return back()->with('flash_success', 'Household deleted successfully.');
    }
}
