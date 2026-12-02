<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionLocation;
use App\Models\VirtualTour;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_virtual_tours'  => VirtualTour::count(),
            'active_virtual_tours' => VirtualTour::where('is_active', true)->count(),
            'total_locations'      => ProductionLocation::count(),
            'open_locations'       => ProductionLocation::where('is_open_visit', true)->count(),
        ];

        $recentTours = VirtualTour::orderBy('sort_order', 'asc')
            ->latest()
            ->take(5)
            ->get();

        $recentLocations = ProductionLocation::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTours', 'recentLocations'));
    }
}
