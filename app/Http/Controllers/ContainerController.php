<?php

namespace App\Http\Controllers;

use App\Models\Container;
use Illuminate\Http\Request;

class ContainerController extends Controller
{
    /**
     * Display a listing of containers.
     */
    public function index()
    {
        $this->authorize('containers.view');

        return view('containers.index');
    }

    /**
     * Show the form for creating a new container.
     */
    public function create()
    {
        $this->authorize('containers.create');

        return view('containers.create');
    }

    /**
     * Store a newly created container in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('containers.create');

        $validated = $request->validate([
            'area' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7', // Formato hex color
        ]);

        Container::create($validated);

        return redirect()->route('containers.index')
            ->with('success', 'Container creado exitosamente.');
    }

    /**
     * Display the specified container.
     */
    public function show(Container $container)
    {
        $this->authorize('containers.view');

        $container->load('documents.user');

        return view('containers.show', [
            'container' => $container,
        ]);
    }

    /**
     * Show the form for editing the specified container.
     */
    public function edit(Container $container)
    {
        $this->authorize('containers.edit');

        return view('containers.edit', compact('container'));
    }

    /**
     * Update the specified container in storage.
     */
    public function update(Request $request, Container $container)
    {
        $this->authorize('containers.edit');

        $validated = $request->validate([
            'area' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $container->update($validated);

        return redirect()->route('containers.index')
            ->with('success', 'Container actualizado exitosamente.');
    }

    /**
     * Remove the specified container from storage.
     */
    public function destroy(Container $container)
    {
        $this->authorize('containers.delete');

        // Verificar si tiene documentos asociados
        if ($container->documents()->count() > 0) {
            return redirect()->route('containers.index')
                ->with('error', 'No se puede eliminar un container con documentos asociados.');
        }

        $container->delete();

        return redirect()->route('containers.index')
            ->with('success', 'Container eliminado exitosamente.');
    }
}
