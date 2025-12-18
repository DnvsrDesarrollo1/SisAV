<div class="space-y-4">
    <!-- Barra de búsqueda -->
    <div class="mb-4">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out"
                placeholder="Buscar por título, CUD o descripción...">
        </div>
    </div>

    @forelse($documents as $document)
        <div x-data="{ open{{ $document->id }}: false }"
            class="group border-2 border-gray-200 rounded-lg bg-white transition ease-in-out relative hover:shadow-lg hover:border-gray-300 focus:border-gray-300">
            <div @click="open{{ $document->id }} = !open{{ $document->id }}"
                class="flex items-center justify-between px-4 py-3 cursor-pointer">
                <section class="relative group w-fit">
                    <div
                        class="file relative w-60 h-40 cursor-pointer origin-center [perspective:1500px] z-50 transform scale-75">
                        <div
                            class="work-5 bg-amber-600 w-full h-full origin-center rounded-2xl rounded-tl-none group-hover:shadow-[0_20px_40px_rgba(0,0,0,.2)] transition-all ease duration-300 relative after:absolute after:content-[''] after:bottom-[99%] after:left-0 after:w-20 after:h-4 after:bg-amber-600 after:rounded-t-2xl before:absolute before:content-[''] before:-top-[15px] before:left-[75.5px] before:w-4 before:h-4 before:bg-amber-600 before:[clip-path:polygon(0_35%,0%_100%,50%_100%);]">
                        </div>
                        <div
                            class="work-4 absolute inset-1 bg-zinc-400 rounded-2xl transition-all ease duration-300 origin-bottom select-none group-hover:[transform:rotateX(-20deg)]">
                        </div>
                        <div
                            class="work-3 absolute inset-1 bg-zinc-300 rounded-2xl transition-all ease duration-300 origin-bottom group-hover:[transform:rotateX(-30deg)]">
                        </div>
                        <div
                            class="work-2 absolute inset-1 bg-zinc-200 rounded-2xl transition-all ease duration-300 origin-bottom group-hover:[transform:rotateX(-38deg)]">
                        </div>
                        <div
                            class="work-1 absolute bottom-0 bg-gradient-to-t from-amber-500 to-amber-400 w-full h-[156px] rounded-2xl rounded-tr-none after:absolute after:content-[''] after:bottom-[99%] after:right-0 after:w-[146px] after:h-[16px] after:bg-amber-400 after:rounded-t-2xl before:absolute before:content-[''] before:-top-[10px] before:right-[142px] before:size-3 before:bg-amber-400 before:[clip-path:polygon(100%_14%,50%_100%,100%_100%);] transition-all ease duration-300 origin-bottom flex items-end group-hover:shadow-[inset_0_20px_40px_#fbbf24,_inset_0_-20px_40px_#d97706] group-hover:[transform:rotateX(-46deg)_translateY(1px)]">
                            <span
                                class="absolute bottom-1 right-1 text-sm text-gray-900 bg-gray-200 p-1 rounded-lg">{{ Str::limit($document->title, 25) }}</span>
                        </div>
                    </div>
                </section>
                <div class="flex flex-col gap-2 w-full">
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-gray-900">{{ $document->title }}</span>
                        <span class="text-xs bg-gray-200 text-gray-800 px-2 py-0.5 rounded">#{{ $document->cud }}</span>
                    </div>
                    @if ($document->description)
                        <p class="text-xs text-gray-500 leading-relaxed max-w-lg">{{ $document->description }}</p>
                    @endif
                    <div class="flex items-center gap-3 text-xs text-gray-400">
                        <span>Creacion: {{ $document->created_at->format('Y-m-d') }} por
                            {{ $document->user->name }}</span>
                        <span>Ultima actualizacion: {{ $document->updated_at->format('Y-m-d') }} por
                            {{ $document->user->name }}</span>
                    </div>
                </div>
            </div>

            <div x-show="open{{ $document->id }}" x-collapse x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95">
                <div class="p-2 m-2 border-2 border-gray-200 rounded-md bg-gray-200">
                    @can('documents.edit')
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('documents.edit', $document->id) }}" target="_blank"
                                class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                                Editar Documento
                            </a>
                            <form action="{{ route('documents.destroy', $document->id) }}" method="POST"
                                onsubmit="return confirm('¿Estás seguro de que deseas eliminar este documento? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    @endcan
                    @php
                        $files = $document->files->sortByDesc('id');
                    @endphp
                    @if ($files->count() > 0)
                        <div class="relative mt-4">
                            <!-- Línea de tiempo horizontal -->
                            <div class="absolute inset-y-0 left-0 right-0 flex items-center justify-center">
                                <div class="h-0.5 w-full bg-gray-300"></div>
                            </div>

                            <!-- Contenedor de versiones -->
                            <div class="relative z-10 flex justify-center items-start overflow-x-auto space-x-6 pb-4">
                                @foreach ($files as $index => $file)
                                    <div class="flex flex-col items-center flex-shrink-0">
                                        <!-- Tarjeta de versión -->
                                        <div
                                            class="version-card relative bg-white border-2 rounded-xl p-4 w-44 shadow-md mb-4
                                            transform transition-all duration-300 ease-in-out">
                                            <div class="flex justify-between items-start mb-2">
                                                <div>
                                                    <p class="text-xs text-gray-600">
                                                        {{ $file->created_at->format('H:i d M, Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="text-xs text-gray-600 mb-3 truncate"
                                                title="{{ $file->file_name }}">
                                                {{ $file->file_name }}</p>
                                            <div class="flex justify-between text-xs items-center">
                                                <span
                                                    class="bg-gray-100 text-gray-700 px-2 py-1 rounded">
                                                    {{ number_format(Storage::size($file->file_path ?? 0) / 1024 / (Storage::size($file->file_path ?? 0) > 1024 * 1024 ? 1024 : 1), 2) }}
                                                    {{ Storage::size($file->file_path ?? 0) > 1024 * 1024 ? 'MB' : 'KB' }}
                                                </span>
                                                <div class="flex items-center gap-1">
                                                    @php
                                                        $fileUrl = Storage::url($file->file_path);
                                                    @endphp
                                                    <a href="{{ $fileUrl }}" download
                                                        class="text-blue-600 hover:text-blue-800 transition-colors p-1 rounded hover:bg-blue-50"
                                                        title="Descargar">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <a href="{{ $fileUrl }}" target="_blank"
                                                        class="text-purple-600 hover:text-purple-800 transition-colors p-1 rounded hover:bg-purple-50"
                                                        title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Nodo de la línea de tiempo -->
                                        <div
                                            class="w-4 h-4 bg-gray-400 rounded-full border-2 border-white shadow">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div class="mt-2 text-center text-gray-600 text-xs">
                            <p class="italic">Se muestran {{ $files->count() }} versiones disponibles. La versión más
                                reciente está a la izquierda.</p>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">Este documento no tiene archivos adjuntos.</p>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-500 text-center py-6">Sin documentos disponibles</p>
    @endforelse
    <div>
        {{ $documents->links() }}
    </div>
</div>
