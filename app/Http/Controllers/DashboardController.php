<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalAssets = Asset::count();
        $availableAssets = Asset::where('status', 'available')->count();
        $inUseAssets = Asset::where('status', 'in_use')->count();
        $maintenanceAssets = Asset::where('status', 'maintenance')->count();
        
        // Data untuk BAR CHART
        $categories = Category::withCount('assets')->get();
        
        if ($categories->count() > 0) {
            $chartLabels = $categories->pluck('name')->toArray();
            $chartData = $categories->pluck('assets_count')->toArray();
        } else {
            $chartLabels = ['Sample Category'];
            $chartData = [5];
        }
        
        // WARNA UNGU KEREN - satu warna untuk semua
        $chartColors = [];
        $baseColor = '#8B5FBF'; // Ungu utama yang keren
        
        // Generate warna yang sama untuk semua bar
        foreach ($chartLabels as $index) {
            $chartColors[] = $baseColor;
        }
        
        // Recent Activities
        $recentActivities = Asset::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalAssets',
            'availableAssets', 
            'inUseAssets',
            'maintenanceAssets',
            'chartLabels',
            'chartData', 
            'chartColors',
            'recentActivities'
        ));
    }
}