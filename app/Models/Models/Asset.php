<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_inventario',
        'tipo',
        'marca',
        'modelo',
        'numero_serie',
        'hostname',
        'procesador',
        'ram_gb',
        'almacenamiento',
        'sistema_operativo',
        'licencia_so',
        'office_version',
        'ip',
        'mac_address',
        'fecha_compra',
        'proveedor',
        'costo',
        'garantia_fin',
        'estado',
        'department_id',
        'notas',
    ];

    // Departamento actual del equipo
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Historial de asignaciones
    public function assignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }
}
