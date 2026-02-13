<?php

namespace App\Http\Controllers\Collector;

use App\Http\Controllers\Controller;
use App\Services\Collection\CollectionService;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected $collectionService;

    public function __construct(CollectionService $collectionService)
    {
        $this->collectionService = $collectionService;
    }

    public function index()
    {
        // Collectors see tasks for their company (or specific ward assignments if implemented)
        // For now assuming collector sees all pending tasks for their company
        $tasks = $this->collectionService->getPendingCollectionsForCompany(Auth::user()->company_id);
        return view('collector.tasks.index', compact('tasks') + ['title' => 'My Tasks']);
    }

    public function complete($id)
    {
        try {
            $collection = Collection::findOrFail($id);

            if ($collection->company_id !== Auth::user()->company_id) {
                return back()->with('flash_danger', 'Unauthorized action.');
            }

            $this->collectionService->markAsCollected($collection);

            return redirect()->route('collector.tasks.index')
                ->with('flash_success', 'Task marked as collected.');
        } catch (\Exception $e) {
            return back()->with('flash_danger', 'Error: ' . $e->getMessage());
        }
    }
}
