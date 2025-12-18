# 💡 Ejemplos de Código - Sistema de Permisos

## 📚 Índice
1. [Verificar Permisos en Controladores](#verificar-permisos-en-controladores)
2. [Verificar Permisos en Vistas Blade](#verificar-permisos-en-vistas-blade)
3. [Verificar Permisos en Código PHP](#verificar-permisos-en-código-php)
4. [Asignar Roles y Permisos](#asignar-roles-y-permisos)
5. [Crear Nuevos Roles](#crear-nuevos-roles)
6. [Middleware de Permisos](#middleware-de-permisos)
7. [Verificaciones Avanzadas](#verificaciones-avanzadas)

---

## Verificar Permisos en Controladores

### Usando authorize()
```php
<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        // Lanza una excepción 403 si no tiene permiso
        $this->authorize('documents.view');
        
        $documents = Document::all();
        return view('documents.index', compact('documents'));
    }
    
    public function create()
    {
        $this->authorize('documents.create');
        
        return view('documents.create');
    }
    
    public function edit(Document $document)
    {
        $this->authorize('documents.edit');
        
        return view('documents.edit', compact('document'));
    }
    
    public function destroy(Document $document)
    {
        $this->authorize('documents.delete');
        
        $document->delete();
        return redirect()->route('documents.index');
    }
}
```

### Usando Gate::allows()
```php
use Illuminate\Support\Facades\Gate;

public function update(Request $request, Document $document)
{
    if (Gate::allows('documents.edit')) {
        // El usuario tiene permiso
        $document->update($request->validated());
        return redirect()->back()->with('success', 'Documento actualizado');
    }
    
    return redirect()->back()->with('error', 'No tienes permiso');
}
```

### Usando can() en el usuario
```php
public function someMethod()
{
    if (auth()->user()->can('documents.create')) {
        // El usuario puede crear documentos
    }
    
    // O con el helper
    if (auth()->check() && auth()->user()->can('documents.edit')) {
        // Verificar si está autenticado Y tiene permiso
    }
}
```

---

## Verificar Permisos en Vistas Blade

### Directiva @can
```blade
{{-- Mostrar solo si tiene permiso --}}
@can('users.create')
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        Crear Usuario
    </a>
@endcan

{{-- Con else --}}
@can('users.edit')
    <button>Editar</button>
@else
    <span class="text-gray-500">No tienes permiso para editar</span>
@endcan

{{-- Verificar múltiples permisos (OR) --}}
@canany(['users.edit', 'users.delete'])
    <div class="admin-actions">
        @can('users.edit')
            <button>Editar</button>
        @endcan
        
        @can('users.delete')
            <button>Eliminar</button>
        @endcan
    </div>
@endcanany
```

### Verificar Roles
```blade
{{-- Verificar si tiene un rol específico --}}
@role('Administrador')
    <div class="admin-panel">
        Panel de Administrador
    </div>
@endrole

{{-- Verificar múltiples roles (OR) --}}
@hasanyrole('Administrador|Editor')
    <div>Contenido para admins o editores</div>
@endhasanyrole

{{-- Verificar todos los roles (AND) --}}
@hasallroles('Administrador|Moderador')
    <div>Solo si tiene ambos roles</div>
@endhasallroles
```

### En componentes Livewire
```blade
<div>
    @can('users.view')
        <livewire:users.user-table />
    @else
        <div class="alert alert-warning">
            No tienes permiso para ver usuarios
        </div>
    @endcan
</div>
```

---

## Verificar Permisos en Código PHP

### En cualquier parte del código
```php
use Illuminate\Support\Facades\Auth;

// Verificar permiso
if (Auth::user()->can('documents.create')) {
    // Tiene permiso
}

// Verificar múltiples permisos (OR)
if (Auth::user()->hasAnyPermission(['documents.edit', 'documents.delete'])) {
    // Tiene al menos uno de los permisos
}

// Verificar múltiples permisos (AND)
if (Auth::user()->hasAllPermissions(['documents.view', 'documents.edit'])) {
    // Tiene todos los permisos
}

// Verificar rol
if (Auth::user()->hasRole('Administrador')) {
    // Es administrador
}

// Verificar múltiples roles
if (Auth::user()->hasAnyRole(['Administrador', 'Editor'])) {
    // Tiene al menos uno de los roles
}
```

### En Livewire Components
```php
<?php

namespace App\Livewire\Documents;

use Livewire\Component;

class DocumentList extends Component
{
    public function deleteDocument($documentId)
    {
        // Verificar permiso antes de ejecutar
        if (!auth()->user()->can('documents.delete')) {
            session()->flash('error', 'No tienes permiso para eliminar documentos');
            return;
        }
        
        Document::find($documentId)->delete();
        session()->flash('success', 'Documento eliminado');
    }
    
    public function render()
    {
        // Solo mostrar documentos si tiene permiso
        $documents = auth()->user()->can('documents.view') 
            ? Document::all() 
            : collect();
            
        return view('livewire.documents.document-list', [
            'documents' => $documents
        ]);
    }
}
```

---

## Asignar Roles y Permisos

### Asignar roles a un usuario
```php
use App\Models\User;

$user = User::find(1);

// Asignar un rol
$user->assignRole('Editor');

// Asignar múltiples roles
$user->assignRole(['Editor', 'Moderador']);

// Sincronizar roles (elimina los anteriores)
$user->syncRoles(['Administrador']);

// Remover rol
$user->removeRole('Editor');

// Remover todos los roles
$user->syncRoles([]);
```

### Asignar permisos directamente a un usuario
```php
$user = User::find(1);

// Asignar un permiso
$user->givePermissionTo('documents.edit');

// Asignar múltiples permisos
$user->givePermissionTo(['documents.edit', 'documents.delete']);

// Sincronizar permisos
$user->syncPermissions(['documents.view', 'documents.edit']);

// Revocar permiso
$user->revokePermissionTo('documents.delete');

// Revocar todos los permisos
$user->syncPermissions([]);
```

### Asignar permisos a un rol
```php
use Spatie\Permission\Models\Role;

$role = Role::findByName('Editor');

// Asignar permiso al rol
$role->givePermissionTo('documents.create');

// Asignar múltiples permisos
$role->givePermissionTo([
    'documents.view',
    'documents.create',
    'documents.edit'
]);

// Sincronizar permisos del rol
$role->syncPermissions([
    'documents.view',
    'documents.create'
]);
```

---

## Crear Nuevos Roles

### Crear rol programáticamente
```php
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// Crear el rol
$role = Role::create(['name' => 'Supervisor']);

// Crear permisos si no existen
Permission::create(['name' => 'reports.view']);
Permission::create(['name' => 'reports.export']);

// Asignar permisos al rol
$role->givePermissionTo([
    'reports.view',
    'reports.export',
    'documents.view'
]);

// Asignar el rol a usuarios
$users = User::where('department', 'supervisores')->get();
foreach ($users as $user) {
    $user->assignRole('Supervisor');
}
```

### Crear rol en un seeder
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CustomRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos personalizados
        $permissions = [
            'analytics.view',
            'analytics.export',
            'reports.generate',
            'reports.schedule',
        ];
        
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
        
        // Crear rol de Analista
        $analyst = Role::create(['name' => 'Analista']);
        $analyst->givePermissionTo([
            'analytics.view',
            'analytics.export',
            'reports.generate',
            'documents.view'
        ]);
        
        // Crear rol de Gerente
        $manager = Role::create(['name' => 'Gerente']);
        $manager->givePermissionTo([
            'analytics.view',
            'analytics.export',
            'reports.generate',
            'reports.schedule',
            'documents.view',
            'documents.edit',
            'users.view'
        ]);
    }
}
```

---

## Middleware de Permisos

### Proteger rutas con middleware
```php
use App\Http\Controllers\DocumentController;

// Proteger una ruta específica
Route::get('/documents', [DocumentController::class, 'index'])
    ->middleware('permission:documents.view');

// Proteger con múltiples permisos (OR)
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('permission:users.view|system.settings');

// Proteger con rol
Route::get('/admin/users', [UserController::class, 'index'])
    ->middleware('role:Administrador');

// Proteger grupo de rutas
Route::middleware(['permission:documents.view'])->group(function () {
    Route::get('/documents', [DocumentController::class, 'index']);
    Route::get('/documents/{document}', [DocumentController::class, 'show']);
});

// Combinar autenticación y permisos
Route::middleware(['auth', 'permission:users.manage'])->group(function () {
    Route::resource('users', UserController::class);
});
```

### Middleware personalizado
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckDocumentOwnership
{
    public function handle(Request $request, Closure $next)
    {
        $document = $request->route('document');
        
        // Admins pueden ver todo
        if (auth()->user()->hasRole('Administrador')) {
            return $next($request);
        }
        
        // Verificar si es el propietario o tiene permiso especial
        if ($document->user_id === auth()->id() || 
            auth()->user()->can('documents.view-all')) {
            return $next($request);
        }
        
        abort(403, 'No tienes permiso para ver este documento');
    }
}
```

---

## Verificaciones Avanzadas

### Verificar permisos con lógica compleja
```php
public function canEditDocument(Document $document)
{
    $user = auth()->user();
    
    // Admin puede editar todo
    if ($user->hasRole('Administrador')) {
        return true;
    }
    
    // Editor puede editar sus propios documentos
    if ($user->hasRole('Editor') && $document->user_id === $user->id) {
        return true;
    }
    
    // Permiso especial para editar documentos de otros
    if ($user->can('documents.edit-all')) {
        return true;
    }
    
    return false;
}
```

### Verificar permisos en consultas
```php
use App\Models\Document;

// Filtrar documentos según permisos
public function getAccessibleDocuments()
{
    $user = auth()->user();
    
    if ($user->can('documents.view-all')) {
        // Ver todos los documentos
        return Document::all();
    }
    
    if ($user->can('documents.view-department')) {
        // Ver documentos de su departamento
        return Document::where('department_id', $user->department_id)->get();
    }
    
    // Ver solo sus propios documentos
    return Document::where('user_id', $user->id)->get();
}
```

### Permisos dinámicos basados en contexto
```php
use Illuminate\Support\Facades\Gate;

// Definir un Gate personalizado
Gate::define('edit-document', function ($user, $document) {
    // Admin puede editar todo
    if ($user->hasRole('Administrador')) {
        return true;
    }
    
    // Solo puede editar si es el autor y el documento no está publicado
    return $user->id === $document->user_id && !$document->is_published;
});

// Usar en controlador
public function edit(Document $document)
{
    $this->authorize('edit-document', $document);
    
    return view('documents.edit', compact('document'));
}

// Usar en vista
@can('edit-document', $document)
    <button>Editar</button>
@endcan
```

### Verificar permisos con Super Admin
```php
use Illuminate\Support\Facades\Gate;

// En AppServiceProvider::boot()
Gate::before(function ($user, $ability) {
    // Super Admin tiene todos los permisos
    if ($user->hasRole('Super Admin')) {
        return true;
    }
    
    // Verificar permisos normalmente
    return $user->hasPermissionTo($ability) ? true : null;
});
```

---

## 🎯 Mejores Prácticas

1. **Nombrar permisos consistentemente:**
   ```
   recurso.accion
   Ejemplo: documents.view, users.create, reports.export
   ```

2. **Usar roles para grupos de permisos:**
   - No asignes 50 permisos individuales a cada usuario
   - Crea roles que agrupen permisos relacionados

3. **Permisos específicos solo cuando sea necesario:**
   - Usa permisos directos solo para excepciones
   - La mayoría de usuarios deberían tener solo roles

4. **Cachear verificaciones de permisos:**
   - Spatie Permission cachea automáticamente
   - Limpia caché después de cambios: `php artisan permission:cache-reset`

5. **Documentar permisos:**
   - Mantén una lista actualizada de todos los permisos
   - Documenta qué hace cada permiso

---

## 📞 Recursos Adicionales

- [Documentación Oficial de Spatie Permission](https://spatie.be/docs/laravel-permission)
- [Laravel Authorization](https://laravel.com/docs/authorization)
- [Laravel Gates y Policies](https://laravel.com/docs/authorization#gates)

---

**¡Usa estos ejemplos como referencia para extender tu sistema de permisos!** 🚀
