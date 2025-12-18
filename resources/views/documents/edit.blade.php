<x-app-layout>
    <div class="max-w-2xl mx-auto mb-6">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Editar Documento
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            Modifica los campos a continuación para actualizar el documento.
        </p>
    </div>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">
        <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Título</label>
                <input type="text" name="title" id="title"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('title') border-red-500 @enderror"
                    value="{{ old('title', $document->title) }}" required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Descripción</label>
                <input type="text" name="description" id="description"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('description') border-red-500 @enderror"
                    value="{{ old('description', $document->description) }}" required>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- CUD -->
            <div>
                <label for="cud" class="block text-sm font-semibold text-gray-700 mb-1">CUD</label>
                <input type="text" name="cud" id="cud" readonly
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('cud') border-red-500 @enderror"
                    value="{{ old('cud', $document->cud) }}" required>
                @error('cud')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Area -->
            <div>
                <label for="container_id" class="block text-sm font-semibold text-gray-700 mb-1">Área</label>
                <select name="container_id" id="container_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('container_id') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona un área</option>
                    @foreach ($containers as $container)
                        <option value="{{ $container->id }}"
                            {{ old('container_id', $document->container_id) == $container->id ? 'selected' : '' }}>
                            {{ $container->area }}
                        </option>
                    @endforeach
                </select>
                @error('container_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tipo -->
            <div>
                <label for="type" class="block text-sm font-semibold text-gray-700 mb-1">Tipo</label>
                <select name="type" id="type"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('type') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona un tipo</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}"
                            {{ old('type', $document->type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- File -->
            <div>
                <label for="file" class="block text-sm font-semibold text-gray-700 mb-1">Archivo (dejar en blanco
                    para mantener el actual)</label>
                <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition @error('file') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">
                    Formatos permitidos: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT.
                </p>
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @if ($document->files->isNotEmpty())
                    @php
                        $latestFile = $document->files->sortByDesc('created_at')->first();
                    @endphp
                    <p class="mt-2 text-sm text-gray-600">Archivo actual: <a
                            href="{{ Storage::url($latestFile->file_path) }}" target="_blank"
                            class="text-blue-600 hover:underline">{{ $latestFile->file_name }}</a></p>
                @endif
            </div>

            <!-- Submit -->
            <div class="pt-2 space-y-3">
                <div class="flex space-x-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        Actualizar Documento
                    </button>
                    <a href="{{ route('containers.show', $document->container_id) }}"
                        class="flex-1 bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 transition text-center flex items-center justify-center">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
