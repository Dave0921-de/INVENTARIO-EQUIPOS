<div class="mt-2">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
        Historial de asignaciones
    </h3>

    {{-- Tabla de historial --}}
    <div class="mb-6 overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
            <thead class="border-b text-xs uppercase text-gray-500 dark:text-gray-400">
                <tr>
                    <th class="py-2 pr-4">Fecha asignación</th>
                    <th class="py-2 pr-4">Fecha fin</th>
                    <th class="py-2 pr-4">Departamento</th>
                    <th class="py-2 pr-4">Responsable</th>
                    <th class="py-2 pr-4">Registrado por</th>
                    <th class="py-2 pr-4">Comentarios</th>
                    <th class="py-2 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assignments as $assignment)
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 pr-4">
                            {{ \Illuminate\Support\Carbon::parse($assignment->fecha_asignacion)->format('d/m/Y') }}
                        </td>
                        <td class="py-2 pr-4">
                            @if ($assignment->fecha_fin)
                                {{ \Illuminate\Support\Carbon::parse($assignment->fecha_fin)->format('d/m/Y') }}
                            @else
                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">
                                    Activa
                                </span>
                            @endif
                        </td>
                        <td class="py-2 pr-4">
                            {{ $assignment->department?->nombre }}
                        </td>
                        <td class="py-2 pr-4">
                            {{ $assignment->responsable_nombre }}
                            @if($assignment->responsable_puesto)
                                <span class="block text-xs text-gray-500">
                                    {{ $assignment->responsable_puesto }}
                                </span>
                            @endif
                        </td>
                        <td class="py-2 pr-4">
                            {{ $assignment->registradoPor?->name ?? '-' }}
                        </td>
                        <td class="py-2 pr-4">
                            {{ $assignment->comentarios ?: '-' }}
                        </td>
                        <td class="py-2 text-right">
                            <form action="{{ route('admin.asset-assignments.destroy', $assignment) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta asignación?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">
                            Aún no hay asignaciones registradas para este equipo.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Formulario para nueva asignación --}}
    <div class="bg-gray-50 dark:bg-gray-900/40 p-4 rounded-md border border-gray-200 dark:border-gray-700">
        <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3">
            Registrar nueva asignación
        </h4>

        <form method="POST" action="{{ route('admin.assets.assignments.store', $asset) }}"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div>
                <x-input-label for="department_id" value="Departamento" />
                <select id="department_id" name="department_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Seleccione...</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}" {{ (string) old('department_id') === (string) $dept->id ? 'selected' : '' }}>
                            {{ $dept->nombre }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="responsable_nombre" value="Responsable" />
                <x-text-input id="responsable_nombre" name="responsable_nombre" type="text"
                              class="mt-1 block w-full"
                              :value="old('responsable_nombre')" />
                <x-input-error :messages="$errors->get('responsable_nombre')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="responsable_puesto" value="Puesto" />
                <x-text-input id="responsable_puesto" name="responsable_puesto" type="text"
                              class="mt-1 block w-full"
                              :value="old('responsable_puesto')" />
                <x-input-error :messages="$errors->get('responsable_puesto')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="fecha_asignacion" value="Fecha de asignación" />
                <x-text-input id="fecha_asignacion" name="fecha_asignacion" type="date"
                              class="mt-1 block w-full"
                              :value="old('fecha_asignacion', now()->toDateString())" />
                <x-input-error :messages="$errors->get('fecha_asignacion')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="comentarios" value="Comentarios" />
                <textarea id="comentarios" name="comentarios" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('comentarios') }}</textarea>
                <x-input-error :messages="$errors->get('comentarios')" class="mt-2" />
            </div>

            <div class="md:col-span-2 flex justify-end">
                <x-primary-button>
                    Guardar asignación
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
