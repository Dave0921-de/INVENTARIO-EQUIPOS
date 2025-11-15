<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Asset;
use App\Models\Models\Department;
use Illuminate\Http\Request;
use App\Exports\AssetsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with('department')->orderBy('codigo_inventario');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('codigo_inventario', 'like', "%{$search}%")
                  ->orWhere('marca', 'like', "%{$search}%")
                  ->orWhere('modelo', 'like', "%{$search}%")
                  ->orWhere('hostname', 'like', "%{$search}%");
            });
        }

        if ($estado = $request->get('estado')) {
            $query->where('estado', $estado);
        }

        if ($departmentId = $request->get('department_id')) {
            $query->where('department_id', $departmentId);
        }

        $assets = $query->paginate(10)->withQueryString();
        $departments = Department::orderBy('nombre')->get();

        return view('admin.assets.index', compact('assets', 'departments'));
    }

    public function create()
    {
        $asset = new Asset();
        $departments = Department::orderBy('nombre')->get();

        return view('admin.assets.create', compact('asset', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo_inventario' => ['required', 'string', 'max:100', 'unique:assets,codigo_inventario'],
            'tipo'              => ['required', 'string', 'max:100'],
            'marca'             => ['nullable', 'string', 'max:100'],
            'modelo'            => ['nullable', 'string', 'max:100'],
            'numero_serie'      => ['nullable', 'string', 'max:150'],
            'hostname'          => ['nullable', 'string', 'max:150'],
            'procesador'        => ['nullable', 'string', 'max:150'],
            'ram_gb'            => ['nullable', 'integer', 'min:0', 'max:1024'],
            'almacenamiento'    => ['nullable', 'string', 'max:150'],
            'sistema_operativo' => ['nullable', 'string', 'max:150'],
            'licencia_so'       => ['nullable', 'string', 'max:150'],
            'office_version'    => ['nullable', 'string', 'max:150'],
            'ip'                => ['nullable', 'string', 'max:50'],
            'mac_address'       => ['nullable', 'string', 'max:50'],
            'fecha_compra'      => ['nullable', 'date'],
            'proveedor'         => ['nullable', 'string', 'max:150'],
            'costo'             => ['nullable', 'numeric', 'min:0'],
            'garantia_fin'      => ['nullable', 'date'],
            'estado'            => ['required', 'in:EN_USO,ALMACEN,REPARACION,BAJA'],
            'department_id'     => ['nullable', 'exists:departments,id'],
            'notas'             => ['nullable', 'string'],
        ]);

        Asset::create($validated);

        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Equipo registrado correctamente.');
    }

    public function show(Asset $asset)
    {
        $departments = Department::orderBy('nombre')->get();

        // Cargar relaciones para el historial
        $asset->load(['department', 'assignments.department', 'assignments.registradoPor']);

        $assignments = $asset->assignments()
            ->orderByDesc('fecha_asignacion')
            ->get();

        return view('admin.assets.show', compact('asset', 'departments', 'assignments'));
    }

    public function edit(Asset $asset)
    {
        $departments = Department::orderBy('nombre')->get();

        // Solo datos del equipo, ya no historial
        return view('admin.assets.edit', compact('asset', 'departments'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'codigo_inventario' => ['required', 'string', 'max:100', 'unique:assets,codigo_inventario,' . $asset->id],
            'tipo'              => ['required', 'string', 'max:100'],
            'marca'             => ['nullable', 'string', 'max:100'],
            'modelo'            => ['nullable', 'string', 'max:100'],
            'numero_serie'      => ['nullable', 'string', 'max:150'],
            'hostname'          => ['nullable', 'string', 'max:150'],
            'procesador'        => ['nullable', 'string', 'max:150'],
            'ram_gb'            => ['nullable', 'integer', 'min:0', 'max:1024'],
            'almacenamiento'    => ['nullable', 'string', 'max:150'],
            'sistema_operativo' => ['nullable', 'string', 'max:150'],
            'licencia_so'       => ['nullable', 'string', 'max:150'],
            'office_version'    => ['nullable', 'string', 'max:150'],
            'ip'                => ['nullable', 'string', 'max:50'],
            'mac_address'       => ['nullable', 'string', 'max:50'],
            'fecha_compra'      => ['nullable', 'date'],
            'proveedor'         => ['nullable', 'string', 'max:150'],
            'costo'             => ['nullable', 'numeric', 'min:0'],
            'garantia_fin'      => ['nullable', 'date'],
            'estado'            => ['required', 'in:EN_USO,ALMACEN,REPARACION,BAJA'],
            'department_id'     => ['nullable', 'exists:departments,id'],
            'notas'             => ['nullable', 'string'],
        ]);

        $asset->update($validated);

        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Equipo actualizado correctamente.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Equipo eliminado correctamente.');
    }
        // ...

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['q', 'estado', 'department_id']);

        $fileName = 'inventario_equipos_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new AssetsExport($filters), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['q', 'estado', 'department_id']);

        $query = Asset::with('department')->orderBy('codigo_inventario');

        if (!empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('codigo_inventario', 'like', "%{$search}%")
                  ->orWhere('marca', 'like', "%{$search}%")
                  ->orWhere('modelo', 'like', "%{$search}%")
                  ->orWhere('hostname', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        $assets = $query->get();
        $departments = Department::orderBy('nombre')->get();

        $pdf = Pdf::loadView('admin.assets.export_pdf', [
            'assets'     => $assets,
            'departments'=> $departments,
            'filters'    => $filters,
        ])->setPaper('a4', 'landscape');

        $fileName = 'inventario_equipos_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

}
