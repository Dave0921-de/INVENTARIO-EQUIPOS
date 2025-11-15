<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalle de equipo') }}: {{ $asset->codigo_inventario }}
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('admin.assets.edit', $asset) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Editar equipo
                </a>

                <a href="{{ route('admin.assets.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600">
                    Volver a la lista
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Datos generales del equipo --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">
                            Identificación
                        </h3>
                        <p><span class="font-semibold">Código:</span> {{ $asset->codigo_inventario }}</p>
                        <p><span class="font-semibold">Tipo:</span> {{ $asset->tipo }}</p>
                        <p><span class="font-semibold">Marca / Modelo:</span> {{ trim($asset->marca.' '.$asset->modelo) ?: '-' }}</p>
                        <p><span class="font-semibold">Número de serie:</span> {{ $asset->numero_serie ?: '-' }}</p>
                        <p><span class="font-semibold">Hostname:</span> {{ $asset->hostname ?: '-' }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">
                            Estado y ubicación
                        </h3>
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
                        <p class="mb-2">
                            <span class="font-semibold">Estado:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $colors[$asset->estado] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $labels[$asset->estado] ?? $asset->estado }}
                            </span>
                        </p>
                        <p><span class="font-semibold">Departamento actual:</span> {{ $asset->department?->nombre ?? 'Sin asignar' }}</p>
                        <p><span class="font-semibold">IP:</span> {{ $asset->ip ?: '-' }}</p>
                        <p><span class="font-semibold">MAC:</span> {{ $asset->mac_address ?: '-' }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2 mt-4 md:mt-0">
                            Características técnicas
                        </h3>
                        <p><span class="font-semibold">Procesador:</span> {{ $asset->procesador ?: '-' }}</p>
                        <p><span class="font-semibold">RAM:</span> {{ $asset->ram_gb ? $asset->ram_gb.' GB' : '-' }}</p>
                        <p><span class="font-semibold">Almacenamiento:</span> {{ $asset->almacenamiento ?: '-' }}</p>
                        <p><span class="font-semibold">Sistema operativo:</span> {{ $asset->sistema_operativo ?: '-' }}</p>
                        <p><span class="font-semibold">Licencia SO:</span> {{ $asset->licencia_so ?: '-' }}</p>
                        <p><span class="font-semibold">Office:</span> {{ $asset->office_version ?: '-' }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2 mt-4 md:mt-0">
                            Datos administrativos
                        </h3>
                        <p><span class="font-semibold">Fecha de compra:</span> {{ $asset->fecha_compra ?: '-' }}</p>
                        <p><span class="font-semibold">Proveedor:</span> {{ $asset->proveedor ?: '-' }}</p>
                        <p><span class="font-semibold">Costo:</span> {{ $asset->costo ? '$'.number_format($asset->costo, 2) : '-' }}</p>
                        <p><span class="font-semibold">Fin de garantía:</span> {{ $asset->garantia_fin ?: '-' }}</p>
                    </div>

                    @if($asset->notas)
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">
                                Notas
                            </h3>
                            <p class="text-gray-800 dark:text-gray-200 whitespace-pre-line">
                                {{ $asset->notas }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Historial de asignaciones (misma parcial) --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @include('admin.assets._assignments')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
