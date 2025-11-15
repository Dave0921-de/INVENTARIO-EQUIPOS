<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Asset;
use App\Models\Models\AssetAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetAssignmentController extends Controller
{
    public function store(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'department_id'      => ['required', 'exists:departments,id'],
            'responsable_nombre' => ['required', 'string', 'max:255'],
            'responsable_puesto' => ['nullable', 'string', 'max:255'],
            'fecha_asignacion'   => ['required', 'date'],
            'comentarios'        => ['nullable', 'string'],
        ]);

        // Cerrar asignación activa, si existe
        $activa = AssetAssignment::where('asset_id', $asset->id)
            ->whereNull('fecha_fin')
            ->first();

        if ($activa) {
            $activa->fecha_fin = $validated['fecha_asignacion'];
            $activa->save();
        }

        // Crear nueva asignación
        AssetAssignment::create([
            'asset_id'              => $asset->id,
            'department_id'         => $validated['department_id'],
            'responsable_nombre'    => $validated['responsable_nombre'],
            'responsable_puesto'    => $validated['responsable_puesto'] ?? null,
            'fecha_asignacion'      => $validated['fecha_asignacion'],
            'fecha_fin'             => null,
            'registrado_por_user_id'=> Auth::id(),
            'comentarios'           => $validated['comentarios'] ?? null,
        ]);

        // Actualizar departamento y estado del equipo
        $asset->department_id = $validated['department_id'];
        if ($asset->estado === 'ALMACEN') {
            $asset->estado = 'EN_USO';
        }
        $asset->save();

        return redirect()
            ->route('admin.assets.edit', $asset)
            ->with('status', 'Asignación registrada correctamente.');
    }

    public function update(Request $request, AssetAssignment $assetAssignment)
    {
        $validated = $request->validate([
            'fecha_fin'   => ['nullable', 'date'],
            'comentarios' => ['nullable', 'string'],
        ]);

        $assetAssignment->update($validated);

        return redirect()
            ->route('admin.assets.edit', $assetAssignment->asset)
            ->with('status', 'Asignación actualizada correctamente.');
    }

    public function destroy(AssetAssignment $assetAssignment)
    {
        $asset = $assetAssignment->asset;
        $assetAssignment->delete();

        return redirect()
            ->route('admin.assets.edit', $asset)
            ->with('status', 'Asignación eliminada correctamente.');
    }
}
