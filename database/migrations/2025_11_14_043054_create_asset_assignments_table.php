<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();

            // Equipo asignado
            $table->foreignId('asset_id')
                  ->constrained('assets')
                  ->cascadeOnDelete();

            // Departamento al que se asigna
            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->cascadeOnDelete();

            // Responsable del equipo (persona)
            $table->string('responsable_nombre');
            $table->string('responsable_puesto')->nullable();

            // Fechas de asignación
            $table->date('fecha_asignacion');
            $table->date('fecha_fin')->nullable();  // Cuando deja de estar asignado ahí

            // Quién registró la asignación (usuario del sistema)
            $table->foreignId('registrado_por_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('comentarios')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
