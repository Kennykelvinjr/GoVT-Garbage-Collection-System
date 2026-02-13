<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\Payment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Real-world validation: Scoping to government admin role
        // In a real scenario, we might also filter by region/ward if this admin is regional.
        // Assuming global government admin for now.

        $totalCollections = Collection::where('status', 'collected')->count();
        $totalRevenue = Payment::sum('amount');
        $pendingIssues = Collection::where('status', 'pending')->whereDate('created_at', '<', now()->subDays(3))->count(); // Pending > 3 days

        return view('government.dashboard.index', [
            'title' => 'Government Dashboard',
            'totalCollections' => $totalCollections,
            'totalRevenue' => $totalRevenue,
            'pendingIssues' => $pendingIssues,
        ]);
    }

    public function reports()
    {
        return view('government.reports.index', ['title' => 'Reports']);
    }
}
