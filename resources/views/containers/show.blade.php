<x-app-layout>
    <div class="bg-white border-2 border-gray-400 dark:bg-gray-800 dark:border-gray-600 shadow overflow-hidden sm:rounded-lg max-w-7xl mx-auto">
        <div class="px-4 py-5 sm:px-6">
            <h2 class="text-lg leading-6 font-medium text-gray-900 text-center">
                Mostrando Archivo</h2>
        </div>

        <div class="px-4 py-3 sm:px-6 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-center text-sm">
                <div class="flex items-center space-x-2">
                    <span class="h-4 w-4 rounded-full" style="background-color: {{ $container->color }};"></span>
                    <span class="font-medium text-gray-900">{{ $container->area }}</span>
                </div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-500 text-green-800 px-4 py-3 rounded relative mx-4"
                role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="px-4 py-5 sm:px-6 bg-gray-50">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-semibold text-gray-800">Documentos ({{ $container->documents->count() }})</h4>
                <div class="flex gap-2">
                    @can('containers.edit')
                        <a href="{{ route('containers.edit', $container->id) }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            <i class="fa-solid fa-edit"></i> Editar Container
                        </a>
                    @endcan
                    @can('documents.create')
                        <a href="{{ route('documents.create', $container->id) }}"
                            class="bg-green-800 text-white px-4 py-2 rounded-md hover:bg-green-900 transition">
                            <i class="fa-solid fa-plus"></i> Agregar Documento
                        </a>
                    @endcan
                </div>
            </div>
            <div class="bg-white rounded-lg overflow-hidden">
                <livewire:containers.container-table :container="$container" />
            </div>
        </div>
    </div>
</x-app-layout>
