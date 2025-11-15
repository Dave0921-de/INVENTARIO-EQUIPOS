<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('nombre')->paginate(10);

        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        $department = new Department();

        return view('admin.departments.create', compact('department'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'    => ['required', 'string', 'max:255'],
            'clave'     => ['nullable', 'string', 'max:50'],
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'extension' => ['nullable', 'string', 'max:50'],
            'activo'    => ['nullable', 'boolean'],
        ]);

        // Si no viene, lo marcamos como activo
        $validated['activo'] = $request->has('activo');

        Department::create($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('status', 'Departamento creado correctamente.');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'nombre'    => ['required', 'string', 'max:255'],
            'clave'     => ['nullable', 'string', 'max:50'],
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'extension' => ['nullable', 'string', 'max:50'],
            'activo'    => ['nullable', 'boolean'],
        ]);

        $validated['activo'] = $request->has('activo');

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('status', 'Departamento actualizado correctamente.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('status', 'Departamento eliminado correctamente.');
    }
}
