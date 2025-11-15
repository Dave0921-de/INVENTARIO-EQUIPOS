<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Equipos') }}
            </h2>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.assets.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    + Nuevo equipo
                </a>

                {{-- Exportar Excel con los filtros actuales --}}
                <a href="{{ route('admin.assets.export.excel', request()->query()) }}"
                   class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                    Exportar Excel
                </a>

                {{-- Exportar PDF con los filtros actuales --}}
                <a href="{{ route('admin.assets.export.pdf', request()->query()) }}"
                   class="inline-flex items-center px-4 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700">
                    Exportar PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filtros --}}
            <div class="mb-4 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">
                <form method="GET" action="{{ route('admin.assets.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="q" value="Buscar" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block w-full"
                                      :value="request('q')" placeholder="Código, marca, modelo, hostname..." />
                    </div>

                    <div>
                        <x-input-label for="estado" value="Estado" />
                        <select id="estado" name="estado"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Todos</option>
                            @foreach (['EN_USO' => 'En uso', 'ALMACEN' => 'Almacén', 'REPARACION' => 'En reparación', 'BAJA' => 'Baja'] as $value => $label)
                                <option value="{{ $value }}" {{ request('estado') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="department_id" value="Departamento" />
                        <select id="department_id" name="department_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Todos</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end">
                        <x-primary-button>
                            Filtrar
                        </x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Tabla --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
                        <thead class="border-b text-xs uppercase text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="py-2 pr-4">Código</th>
                                <th class="py-2 pr-4">Tipo</th>
                                <th class="py-2 pr-4">Marca / Modelo</th>
                                <th class="py-2 pr-4">Departamento</th>
                                <th class="py-2 pr-4">Estado</th>
                                <th class="py-2 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($assets as $asset)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 pr-4">
                                        {{ $asset->codigo_inventario }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ $asset->tipo }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ trim($asset->marca . ' ' . $asset->modelo) ?: '-' }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ $asset->department?->nombre ?? 'Sin asignar' }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        @php
                                            $labels = [
                                                'EN_USO'     => 'En uso',
                                                'ALMACEN'    => 'Almacén',
                                                'REPARACION' => 'En reparación',
                                                'BAJA'       => 'Baja',
                                            ];
                                            $colors = [
                                                'EN_USO'     => 'bg-green-100 text-green-800',
                                                'ALMACEN'    => 'bg-blue-100 text-blue-800',
                                                'REPARACION' => 'bg-yellow-100 text-yellow-800',
                                                'BAJA'       => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $colors[$asset->estado] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $labels[$asset->estado] ?? $asset->estado }}
                                        </span>
                                    </td>
                                    <td class="py-2 text-right">
                                        <a href="{{ route('admin.assets.show', $asset) }}"
                                           class="text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white text-xs font-semibold mr-2">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.assets.edit', $asset) }}"
                                           class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold mr-2">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.assets.destroy', $asset) }}"
                                              method="POST" class="inline-block"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este equipo?');">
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
                                    <td colspan="6" class="py-4 text-center text-gray-500">
                                        No hay equipos registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $assets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
