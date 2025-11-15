<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'clave',
        'ubicacion',
        'extension',
        'activo',
    ];

    // Un departamento tiene muchos equipos (actualmente asignados)
    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    // Un departamento aparece en muchas asignaciones (historial)
    public function assetAssignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }
}
