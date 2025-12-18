<div
    class="bg-white border-2 border-gray-400 dark:bg-gray-800 dark:border-gray-600 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <!-- Encabezado con avatar -->
        <div class="flex items-center mb-6">
            <div class="flex-shrink-0 h-16 w-16">
                <div
                    class="h-16 w-16 rounded-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    {{ $user->name }}
                </h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $user->email }}
                </p>
            </div>
        </div>

        <!-- Roles -->
        <div class="mb-6">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                Tus Roles
            </h4>
            <div class="flex flex-wrap gap-2">
                @forelse($roles as $role)
                    <span
                        class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-gradient-to-r from-indigo-100 to-purple-100 dark:from-indigo-900 dark:to-purple-900 text-indigo-800 dark:text-indigo-200 border border-indigo-200 dark:border-indigo-700">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        {{ $role->name }}
                    </span>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 italic">No tienes roles asignados</p>
                @endforelse
            </div>
        </div>

        <!-- Permisos -->
        <div>
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                    Tus Permisos
                </h4>
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                    {{ $permissions->count() }} total
                </span>
            </div>

            <div
                class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 max-h-64 overflow-y-auto">
                @if ($permissions->count() > 0)
                    @php
                        $groupedPermissions = $permissions->groupBy(function ($permission) {
                            return explode('.', $permission->name)[0];
                        });
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($groupedPermissions as $group => $groupPerms)
                            <div
                                class="bg-white dark:bg-gray-700 rounded-lg p-3 border border-gray-200 dark:border-gray-600">
                                <h5
                                    class="text-xs font-bold text-gray-900 dark:text-gray-100 uppercase tracking-wide mb-2 flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    {{ ucfirst($group) }}
                                </h5>
                                <ul class="space-y-1">
                                    @foreach ($groupPerms as $permission)
                                        <li class="text-xs text-gray-600 dark:text-gray-400 flex items-center">
                                            <svg class="w-3 h-3 mr-1.5 text-green-500" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ str_replace($group . '.', '', $permission->name) }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-600 mb-3" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400">No tienes permisos asignados</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Información adicional -->
        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Miembro desde</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">
                        {{ $user->created_at->format('d/m/Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Última actualización</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">
                        {{ $user->updated_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
