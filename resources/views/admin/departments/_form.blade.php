@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="nombre" value="Nombre del departamento" />
        <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full"
                      :value="old('nombre', $department->nombre)" required autofocus />
        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="clave" value="Clave / código" />
        <x-text-input id="clave" name="clave" type="text" class="mt-1 block w-full"
                      :value="old('clave', $department->clave)" />
        <x-input-error :messages="$errors->get('clave')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="ubicacion" value="Ubicación" />
        <x-text-input id="ubicacion" name="ubicacion" type="text" class="mt-1 block w-full"
                      :value="old('ubicacion', $department->ubicacion)" />
        <x-input-error :messages="$errors->get('ubicacion')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="extension" value="Extensión telefónica" />
        <x-text-input id="extension" name="extension" type="text" class="mt-1 block w-full"
                      :value="old('extension', $department->extension)" />
        <x-input-error :messages="$errors->get('extension')" class="mt-2" />
    </div>

    <div class="flex items-center mt-4">
        <input id="activo" name="activo" type="checkbox" value="1"
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
               {{ old('activo', $department->activo) ? 'checked' : '' }}>
        <label for="activo" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
            Departamento activo
        </label>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('admin.departments.index') }}"
       class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600">
        Cancelar
    </a>

    <x-primary-button>
        Guardar
    </x-primary-button>
</div>
