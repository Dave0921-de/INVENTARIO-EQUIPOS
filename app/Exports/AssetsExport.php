<?php

namespace App\Exports;

use App\Models\Models\Asset;
use App\Models\Models\Department;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AssetsExport implements FromView
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = Asset::with('department')->orderBy('codigo_inventario');

        if (!empty($this->filters['q'])) {
            $search = $this->filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('codigo_inventario', 'like', "%{$search}%")
                  ->orWhere('marca', 'like', "%{$search}%")
                  ->orWhere('modelo', 'like', "%{$search}%")
                  ->orWhere('hostname', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['estado'])) {
            $query->where('estado', $this->filters['estado']);
        }

        if (!empty($this->filters['department_id'])) {
            $query->where('department_id', $this->filters['department_id']);
        }

        $assets = $query->get();
        $departments = Department::orderBy('nombre')->get();

        return view('admin.assets.export_excel', compact('assets', 'departments'));
    }
}
