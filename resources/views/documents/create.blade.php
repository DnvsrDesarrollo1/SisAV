<x-app-layout>
    <div class="max-w-2xl mx-auto mb-6">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Crear Documento
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            Completa los campos a continuación para subir un nuevo documento al sistema.
        </p>
    </div>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">
        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Título</label>
                <input type="text" name="title" id="title"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('title') border-red-500 @enderror"
                    value="{{ old('title') }}" required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Descripción</label>
                <input type="text" name="description" id="description"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('description') border-red-500 @enderror"
                    value="{{ old('description') }}" required>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- CUD -->
            <div>
                <label for="cud" class="block text-sm font-semibold text-gray-700 mb-1">CUD</label>
                <div class="flex space-x-2">
                    <input type="text" name="cud" id="cud"
                        class="flex-grow px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('cud') border-red-500 @enderror"
                        value="{{ old('cud') }}" required>
                </div>
                @error('cud')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type -->
            <div>
                <label for="type_id" class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Documento</label>
                <select name="type_id" id="type_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('type_id') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona un tipo</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('type_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Area -->
            <div>
                <label for="area" class="block text-sm font-semibold text-gray-700 mb-1">Área</label>
                <select name="area" id="area"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('area') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona un área</option>
                    @foreach ($containers as $container)
                        <option value="{{ $container->id }}" {{ old('area') == $container->id ? 'selected' : '' }}>
                            {{ $container->area }}
                        </option>
                    @endforeach
                </select>
                @error('area')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- File -->
            <div>
                <label for="file" class="block text-sm font-semibold text-gray-700 mb-1">Archivo</label>
                <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition @error('file') border-red-500 @enderror"
                    required>
                <p class="mt-1 text-xs text-gray-500">
                    Formatos permitidos: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT (máx. 10MB)
                </p>
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>

    </div>
</x-app-layout>
