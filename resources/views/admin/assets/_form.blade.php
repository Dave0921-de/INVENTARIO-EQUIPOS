@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="codigo_inventario" value="Código de inventario" />
        <x-text-input id="codigo_inventario" name="codigo_inventario" type="text" class="mt-1 block w-full"
                      :value="old('codigo_inventario', $asset->codigo_inventario)" required />
        <x-input-error :messages="$errors->get('codigo_inventario')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tipo" value="Tipo de equipo" />
        <x-text-input id="tipo" name="tipo" type="text" class="mt-1 block w-full"
                      :value="old('tipo', $asset->tipo)" required />
        <x-input-error :messages="$errors->get('tipo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="marca" value="Marca" />
        <x-text-input id="marca" name="marca" type="text" class="mt-1 block w-full"
                      :value="old('marca', $asset->marca)" />
        <x-input-error :messages="$errors->get('marca')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="modelo" value="Modelo" />
        <x-text-input id="modelo" name="modelo" type="text" class="mt-1 block w-full"
                      :value="old('modelo', $asset->modelo)" />
        <x-input-error :messages="$errors->get('modelo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="numero_serie" value="Número de serie" />
        <x-text-input id="numero_serie" name="numero_serie" type="text" class="mt-1 block w-full"
                      :value="old('numero_serie', $asset->numero_serie)" />
        <x-input-error :messages="$errors->get('numero_serie')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="hostname" value="Hostname / Nombre de equipo" />
        <x-text-input id="hostname" name="hostname" type="text" class="mt-1 block w-full"
                      :value="old('hostname', $asset->hostname)" />
        <x-input-error :messages="$errors->get('hostname')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="procesador" value="Procesador" />
        <x-text-input id="procesador" name="procesador" type="text" class="mt-1 block w-full"
                      :value="old('procesador', $asset->procesador)" />
        <x-input-error :messages="$errors->get('procesador')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="ram_gb" value="RAM (GB)" />
        <x-text-input id="ram_gb" name="ram_gb" type="number" min="0" class="mt-1 block w-full"
                      :value="old('ram_gb', $asset->ram_gb)" />
        <x-input-error :messages="$errors->get('ram_gb')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="almacenamiento" value="Almacenamiento" />
        <x-text-input id="almacenamiento" name="almacenamiento" type="text" class="mt-1 block w-full"
                      :value="old('almacenamiento', $asset->almacenamiento)" />
        <x-input-error :messages="$errors->get('almacenamiento')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="sistema_operativo" value="Sistema operativo" />
        <x-text-input id="sistema_operativo" name="sistema_operativo" type="text" class="mt-1 block w-full"
                      :value="old('sistema_operativo', $asset->sistema_operativo)" />
        <x-input-error :messages="$errors->get('sistema_operativo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="licencia_so" value="Licencia SO" />
        <x-text-input id="licencia_so" name="licencia_so" type="text" class="mt-1 block w-full"
                      :value="old('licencia_so', $asset->licencia_so)" />
        <x-input-error :messages="$errors->get('licencia_so')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="office_version" value="Versión de Office" />
        <x-text-input id="office_version" name="office_version" type="text" class="mt-1 block w-full"
                      :value="old('office_version', $asset->office_version)" />
        <x-input-error :messages="$errors->get('office_version')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="ip" value="IP" />
        <x-text-input id="ip" name="ip" type="text" class="mt-1 block w-full"
                      :value="old('ip', $asset->ip)" />
        <x-input-error :messages="$errors->get('ip')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="mac_address" value="MAC Address" />
        <x-text-input id="mac_address" name="mac_address" type="text" class="mt-1 block w-full"
                      :value="old('mac_address', $asset->mac_address)" />
        <x-input-error :messages="$errors->get('mac_address')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="fecha_compra" value="Fecha de compra" />
        <x-text-input id="fecha_compra" name="fecha_compra" type="date" class="mt-1 block w-full"
                      :value="old('fecha_compra', $asset->fecha_compra)" />
        <x-input-error :messages="$errors->get('fecha_compra')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="proveedor" value="Proveedor" />
        <x-text-input id="proveedor" name="proveedor" type="text" class="mt-1 block w-full"
                      :value="old('proveedor', $asset->proveedor)" />
        <x-input-error :messages="$errors->get('proveedor')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="costo" value="Costo" />
        <x-text-input id="costo" name="costo" type="number" step="0.01" min="0" class="mt-1 block w-full"
                      :value="old('costo', $asset->costo)" />
        <x-input-error :messages="$errors->get('costo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="garantia_fin" value="Fin de garantía" />
        <x-text-input id="garantia_fin" name="garantia_fin" type="date" class="mt-1 block w-full"
                      :value="old('garantia_fin', $asset->garantia_fin)" />
        <x-input-error :messages="$errors->get('garantia_fin')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="estado" value="Estado" />
        <select id="estado" name="estado"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @php
                $estadoActual = old('estado', $asset->estado ?? 'ALMACEN');
            @endphp
            <option value="EN_USO" {{ $estadoActual === 'EN_USO' ? 'selected' : '' }}>En uso</option>
            <option value="ALMACEN" {{ $estadoActual === 'ALMACEN' ? 'selected' : '' }}>Almacén</option>
            <option value="REPARACION" {{ $estadoActual === 'REPARACION' ? 'selected' : '' }}>En reparación</option>
            <option value="BAJA" {{ $estadoActual === 'BAJA' ? 'selected' : '' }}>Baja</option>
        </select>
        <x-input-error :messages="$errors->get('estado')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="department_id" value="Departamento actual" />
        <select id="department_id" name="department_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Sin asignar</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}"
                    {{ (string) old('department_id', $asset->department_id) === (string) $dept->id ? 'selected' : '' }}>
                    {{ $dept->nombre }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="notas" value="Notas" />
        <textarea id="notas" name="notas" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notas', $asset->notas) }}</textarea>
        <x-input-error :messages="$errors->get('notas')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('admin.assets.index') }}"
       class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600">
        Cancelar
    </a>

    <x-primary-button>
        Guardar
    </x-primary-button>
</div>
