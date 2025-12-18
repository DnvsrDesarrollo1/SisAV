<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class UserInfo extends Component
{
    public function render()
    {
        $user = auth()->user();
        $roles = $user->roles;
        $permissions = $user->getAllPermissions();

        return view('livewire.dashboard.user-info', [
            'user' => $user,
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }
}
