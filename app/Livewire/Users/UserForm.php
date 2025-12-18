<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserForm extends Component
{
    public $userId;
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $selectedRoles = [];
    public $selectedPermissions = [];
    public $isEditing = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->userId),
            ],
            'password' => $this->isEditing ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed',
            'selectedRoles' => 'array',
            'selectedPermissions' => 'array',
        ];
    }

    protected $messages = [
        'name.required' => 'El nombre es obligatorio.',
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'El correo electrónico debe ser válido.',
        'email.unique' => 'Este correo electrónico ya está registrado.',
        'password.required' => 'La contraseña es obligatoria.',
        'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        'password.confirmed' => 'Las contraseñas no coinciden.',
    ];

    public function mount($userId = null)
    {
        if ($userId) {
            $this->isEditing = true;
            $this->userId = $userId;
            $user = User::findOrFail($userId);

            $this->name = $user->name;
            $this->email = $user->email;
            $this->selectedRoles = $user->roles->pluck('name')->toArray();
            $this->selectedPermissions = $user->permissions->pluck('name')->toArray();
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditing) {
            $user = User::findOrFail($this->userId);

            $user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            if (!empty($this->password)) {
                $user->update(['password' => Hash::make($this->password)]);
            }
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);
        }

        // Sincronizar roles
        if (auth()->user()->can('users.manage-roles')) {
            $user->syncRoles($this->selectedRoles);
        }

        // Sincronizar permisos
        if (auth()->user()->can('users.manage-permissions')) {
            $user->syncPermissions($this->selectedPermissions);
        }

        session()->flash('success', $this->isEditing ? 'Usuario actualizado exitosamente.' : 'Usuario creado exitosamente.');

        return redirect()->route('users.index');
    }

    public function render()
    {
        $roles = Role::all();
        $permissions = Permission::all()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });

        return view('livewire.users.user-form', [
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }
}
