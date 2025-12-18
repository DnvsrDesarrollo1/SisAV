{{-- Polling inteligente: actualiza cada 30s cuando está visible, se pausa cuando el dropdown está abierto --}}
<div x-data="{
    open: false,
    previousCount: @entangle('unreadCount'),
    hasNewNotifications: false,
    init() {
        // Detectar cuando hay nuevas notificaciones
        this.$watch('previousCount', (newCount, oldCount) => {
            if (newCount > oldCount && oldCount !== undefined) {
                this.hasNewNotifications = true;
                // Resetear animación después de 3 segundos
                setTimeout(() => { this.hasNewNotifications = false; }, 3000);
            }
        });
    }
}" class="relative" wire:poll.5s="refreshNotifications">

    <!-- Botón de campana con badge de contador -->
    <button @click="open = !open" :class="{ 'animate-bounce': hasNewNotifications }"
        class="relative p-[3px] text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <!-- Icono de campana -->
        <svg class="w-6 h-6" :class="{ 'text-blue-600': hasNewNotifications }" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        <!-- Badge de contador con animación de pulso -->
        @if ($unreadCount > 0)
            <span
                class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full animate-pulse">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown de notificaciones -->
    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-xl border border-gray-200 z-50"
        style="display: none;">

        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <h3 class="text-sm font-semibold text-gray-900">
                Notificaciones
                <span class="ml-2 text-xs text-gray-500 font-normal">
                    (actualización automática)
                </span>
            </h3>
            @if ($unreadCount > 0)
                <button wire:click="markAllAsRead"
                    class="text-xs text-blue-600 hover:text-blue-800 font-medium transition">
                    Marcar todas como leídas
                </button>
            @endif
        </div>

        <!-- Lista de notificaciones -->
        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notification)
                <div wire:key="notification-{{ $notification->id }}" x-data="{ isNew: false }" x-init="// Marcar como nueva si tiene menos de 1 minuto
                isNew = {{ $notification->created_at->diffInSeconds(now()) < 60 ? 'true' : 'false' }};
                if (isNew) {
                    setTimeout(() => { isNew = false; }, 5000);
                }"
                    :class="{ 'ring-2 ring-blue-400 ring-inset': isNew }"
                    class="px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100 {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}">

                    <div class="flex items-start space-x-3">
                        <!-- Icono -->
                        <div class="flex-shrink-0">
                            @if ($notification->data['action'] === 'created')
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center"
                                    :class="{ 'animate-pulse': isNew }">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                            @else
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center"
                                    :class="{ 'animate-pulse': isNew }">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Contenido -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900 font-medium">
                                {{ $notification->data['message'] }}
                                @if ($notification->created_at->diffInSeconds(now()) < 60)
                                    <span
                                        class="ml-1 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        ¡Nuevo!
                                    </span>
                                @endif
                            </p>
                            <div class="mt-1 flex items-center space-x-2 text-xs text-gray-500">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-gray-100 text-gray-700">
                                    {{ $notification->data['container'] }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-gray-100 text-gray-700">
                                    {{ $notification->data['type'] }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Indicador de no leído -->
                        @if (!$notification->read_at)
                            <div class="flex-shrink-0">
                                <span class="inline-block w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                            </div>
                        @endif
                    </div>

                    <!-- Acciones -->
                    <div class="mt-2 flex items-center space-x-2">
                        <a href="{{ $notification->data['url'] }}" wire:click="markAsRead('{{ $notification->id }}')"
                            class="text-xs text-blue-600 hover:text-blue-800 font-medium transition">
                            Ver documento
                        </a>
                        @if (!$notification->read_at)
                            <button wire:click="markAsRead('{{ $notification->id }}')"
                                class="text-xs text-gray-600 hover:text-gray-800 transition">
                                Marcar como leída
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">No tienes notificaciones</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if ($notifications->count() > 0)
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 rounded-b-lg text-center">
                <a href="{{ route('notifications.index') }}"
                    class="text-sm text-blue-600 hover:text-blue-800 font-medium transition">
                    Ver todas las notificaciones
                </a>
            </div>
        @endif
    </div>
</div>
