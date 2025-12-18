<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\Document;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function create()
    {
        $containers = Container::all();
        $types = Type::all();

        return view('documents.create', [
            'containers' => $containers,
            'types' => $types,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'cud' => 'required|string|max:255',
            'type_id' => 'required|exists:types,id',
            'file' => 'required|file|mimes:pdf,docx,doc,xlsx,xls,ppt,pptx,txt',
        ]);

        $document = Document::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'cud' => $request->input('cud'),
            'type_id' => $request->input('type_id'),
            'user_id' => Auth::user()->id,
            'container_id' => $request->input('area'),
        ]);

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $path = Storage::putFile('documents', $uploadedFile);
            $filename = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getMimeType();

            $document->files()->create([
                'file_name' => $filename,
                'file_path' => $path,
                'mime_type' => $mimeType,
            ]);
        }

        // Enviar notificación a todos los usuarios
        $users = \App\Models\User::all();
        \Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\DocumentNotification($document, 'created'));

        return redirect()->route('containers.index')
            ->with('success', 'Documento creado exitosamente.');
    }

    public function edit(Document $document)
    {
        $containers = Container::all();
        $types = Type::all();

        return view('documents.edit', [
            'document' => $document,
            'containers' => $containers,
            'types' => $types,
        ]);
    }

    public function update(Request $request, Document $document)
    {
        //return $request;

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'cud' => 'required|string|max:255',
            'container_id' => 'required',
        ]);

        $document->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'cud' => $request->input('cud'),
            'user_id' => Auth::user()->id,
            'container_id' => $request->input('container_id'),
        ]);

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $path = Storage::putFile('documents', $uploadedFile);
            $filename = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getMimeType();

            $document->files()->create([
                'file_name' => $filename,
                'file_path' => $path,
                'mime_type' => $mimeType,
            ]);
        }

        // Enviar notificación a todos los usuarios
        $users = \App\Models\User::all();
        \Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\DocumentNotification($document, 'updated'));

        return redirect()->route('containers.show', $document->container_id)
            ->with('success', 'Documento ' . $document->title . ' actualizado exitosamente.');
    }

    public function destroy(Document $document)
    {
        //return $document;

        $id = $document->container->id;

        foreach ($document->files as $file) {
            Storage::delete($file->file_path);
            $file->delete();
        }
        $document->delete();

        return redirect()->route('containers.show', $id)->with('success', 'Documento eliminado exitosamente.');
    }
}
