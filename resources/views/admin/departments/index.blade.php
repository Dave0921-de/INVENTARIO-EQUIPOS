<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Departamentos') }}
            </h2>

            <a href="{{ route('admin.departments.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                + Nuevo departamento
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
                        <thead class="border-b text-xs uppercase text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="py-2">Nombre</th>
                                <th class="py-2">Clave</th>
                                <th class="py-2">Ubicación</th>
                                <th class="py-2 text-center">Activo</th>
                                <th class="py-2 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $department)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 pr-4">
                                        {{ $department->nombre }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ $department->clave ?: '-' }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ $department->ubicacion ?: '-' }}
                                    </td>
                                    <td class="py-2 text-center">
                                        @if ($department->activo)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2 text-right">
                                        <a href="{{ route('admin.departments.edit', $department) }}"
                                           class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.departments.destroy', $department) }}"
                                              method="POST" class="inline-block ml-2"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este departamento?');">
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
                                    <td colspan="5" class="py-4 text-center text-gray-500">
                                        No hay departamentos registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $departments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
