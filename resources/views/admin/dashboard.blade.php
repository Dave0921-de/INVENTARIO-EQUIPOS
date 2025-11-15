<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Panel de inventario') }}
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('admin.assets.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Ver equipos
                </a>

                <a href="{{ route('admin.departments.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600">
                    Ver departamentos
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

            {{-- Tarjetas principales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total de equipos</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $totalAssets }}
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Departamentos registrados</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $totalDepartments }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Equipos por estado + Top departamentos --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Equipos por estado --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            Equipos por estado
                        </h3>

                        @php
                            $labels = [
                                'EN_USO'     => 'En uso',
                                'ALMACEN'    => 'Almacén',
                                'REPARACION' => 'En reparación',
                                'BAJA'       => 'Baja',
                            ];
                        @endphp

                        <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
                            <thead class="border-b text-xs uppercase text-gray-500 dark:text-gray-400">
                                <tr>
                                    <th class="py-2">Estado</th>
                                    <th class="py-2 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($labels as $estado => $texto)
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <td class="py-2">
                                            {{ $texto }}
                                        </td>
                                        <td class="py-2 text-right">
                                            {{ $assetsByEstado[$estado] ?? 0 }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="py-4 text-center text-gray-500">
                                            No hay datos de equipos aún.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Top departamentos --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            Departamentos con más equipos
                        </h3>

                        @if ($topDepartments->count())
                            <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
                                <thead class="border-b text-xs uppercase text-gray-500 dark:text-gray-400">
                                    <tr>
                                        <th class="py-2">Departamento</th>
                                        <th class="py-2 text-right">Equipos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topDepartments as $dept)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="py-2">
                                                {{ $dept->nombre }}
                                            </td>
                                            <td class="py-2 text-right">
                                                {{ $dept->assets_count }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-sm text-gray-500">
                                Aún no hay equipos registrados en departamentos.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
