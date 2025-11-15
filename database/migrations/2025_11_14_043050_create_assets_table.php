<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            // Datos de inventario
            $table->string('codigo_inventario')->unique(); // Etiqueta física
            $table->string('tipo');                        // PC, Laptop, Impresora, etc.
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('numero_serie')->nullable();
            $table->string('hostname')->nullable();

            // Características técnicas
            $table->string('procesador')->nullable();
            $table->unsignedSmallInteger('ram_gb')->nullable();
            $table->string('almacenamiento')->nullable();   // Ej: 512 GB SSD
            $table->string('sistema_operativo')->nullable();
            $table->string('licencia_so')->nullable();
            $table->string('office_version')->nullable();

            $table->string('ip')->nullable();
            $table->string('mac_address')->nullable();

            // Datos administrativos
            $table->date('fecha_compra')->nullable();
            $table->string('proveedor')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->date('garantia_fin')->nullable();

            // Estado y ubicación actual
            $table->enum('estado', ['EN_USO', 'ALMACEN', 'REPARACION', 'BAJA'])
                  ->default('ALMACEN');

            // Departamento actual (denormalizado para consultas rápidas)
            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->text('notas')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
