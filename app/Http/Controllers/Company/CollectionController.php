<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Collection\CollectionService;
use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    protected $collectionService;

    public function __construct(CollectionService $collectionService)
    {
        $this->collectionService = $collectionService;
    }

    public function index()
    {
        $collections = $this->collectionService->getPendingCollectionsForCompany(Auth::user()->company_id);
        $households = Household::where('company_id', Auth::user()->company_id)->get();
        return view('company.collections.index', compact('collections', 'households') + ['title' => 'Collections']);
    }

    public function create()
    {
        $households = Household::where('company_id', Auth::user()->company_id)->get();
        return view('company.collections.create', compact('households') + ['title' => 'Create Collection']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'household_id' => 'required|exists:households,id',
        ]);

        try {
            $household = Household::findOrFail($request->household_id);
            
            // Ensure household belongs to company
            if ($household->company_id !== Auth::user()->company_id) {
                return back()->with('flash_danger', 'Unauthorized action.');
            }

            $this->collectionService->createCollectionTask($household, Auth::user());

            return redirect()->route('company.collections.index')
                ->with('flash_success', 'Collection task created successfully.');
        } catch (\Exception $e) {
            // Log the error for internal auditing (optional, but good practice)
            // \Log::error('Collection Task Creation Failed: ' . $e->getMessage());

            return back()->with('flash_danger', 'Error: ' . $e->getMessage());
        }
    }
}
