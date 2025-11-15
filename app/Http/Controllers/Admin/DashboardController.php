<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Asset;
use App\Models\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $totalDepartments = Department::count();

        // Conteo por estado
        $assetsByEstado = Asset::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        // Top 5 departamentos con más equipos
        $topDepartments = Department::withCount('assets')
            ->orderByDesc('assets_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAssets',
            'totalDepartments',
            'assetsByEstado',
            'topDepartments'
        ));
    }
}
