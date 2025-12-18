# Sistema de Notificaciones de Documentos

## Descripción General

Este sistema permite notificar a todos los usuarios cuando se crea o actualiza un documento en el sistema. Las notificaciones se muestran en tiempo real en la barra de navegación mediante un componente Livewire con AlpineJS.

## Componentes Implementados

### 1. Notificación de Documentos
**Archivo:** `app/Notifications/DocumentNotification.php`

Esta clase maneja las notificaciones cuando se crea o actualiza un documento. Incluye:
- Información del documento (título, CUD, área, tipo)
- Acción realizada (creado/actualizado)
- Usuario que realizó la acción
- URL para ver el documento

### 2. Componente Livewire NotificationBell
**Archivos:**
- `app/Livewire/NotificationBell.php`
- `resources/views/livewire/notification-bell.blade.php`

Componente interactivo que muestra:
- Icono de campana con badge de contador de notificaciones no leídas
- Dropdown con las últimas 10 notificaciones
- Opciones para marcar como leída individual o todas
- Enlace a la página completa de notificaciones

### 3. Controlador de Notificaciones
**Archivo:** `app/Http/Controllers/NotificationController.php`

Métodos disponibles:
- `index()`: Muestra todas las notificaciones con paginación
- `markAsRead($id)`: Marca una notificación específica como leída
- `markAllAsRead()`: Marca todas las notificaciones como leídas

### 4. Vistas

#### Vista del Componente Livewire
**Archivo:** `resources/views/livewire/notification-bell.blade.php`

Características:
- Diseño moderno con AlpineJS para interactividad
- Badge de contador animado
- Dropdown con transiciones suaves
- Iconos diferenciados para creación y actualización
- Indicadores visuales para notificaciones no leídas

#### Vista de Todas las Notificaciones
**Archivo:** `resources/views/notifications/index.blade.php`

Características:
- Lista completa de notificaciones con paginación
- Filtros visuales para notificaciones leídas/no leídas
- Acciones para ver documento y marcar como leída
- Botón para marcar todas como leídas

## Rutas Disponibles

```php
GET  /notifications              - Ver todas las notificaciones
POST /notifications/{id}/read    - Marcar una notificación como leída
POST /notifications/read-all     - Marcar todas como leídas
```

## Integración en DocumentController

El `DocumentController` ha sido modificado para enviar notificaciones automáticamente:

### En el método `store()`:
```php
// Enviar notificación a todos los usuarios
$users = \App\Models\User::all();
\Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\DocumentNotification($document, 'created'));
```

### En el método `update()`:
```php
// Enviar notificación a todos los usuarios
$users = \App\Models\User::all();
\Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\DocumentNotification($document, 'updated'));
```

## Uso del Sistema

### Para los Usuarios

1. **Ver notificaciones:**
   - Haz clic en el icono de campana en la barra de navegación
   - El badge muestra el número de notificaciones no leídas

2. **Marcar como leída:**
   - Haz clic en "Marcar como leída" en una notificación específica
   - O haz clic en "Marcar todas como leídas" para marcar todas

3. **Ver documento:**
   - Haz clic en "Ver documento" para ir directamente al contenedor del documento

4. **Ver todas las notificaciones:**
   - Haz clic en "Ver todas las notificaciones" en el footer del dropdown
   - O accede directamente a `/notifications`

### Para los Desarrolladores

#### Enviar una notificación personalizada:
```php
use App\Notifications\DocumentNotification;
use Illuminate\Support\Facades\Notification;

// A un usuario específico
$user->notify(new DocumentNotification($document, 'created'));

// A múltiples usuarios
$users = User::all();
Notification::send($users, new DocumentNotification($document, 'updated'));
```

#### Personalizar el componente Livewire:
El componente se puede personalizar modificando:
- `app/Livewire/NotificationBell.php` - Lógica del componente
- `resources/views/livewire/notification-bell.blade.php` - Diseño visual

#### Agregar más tipos de notificaciones:
1. Crear una nueva clase de notificación en `app/Notifications/`
2. Implementar los métodos `via()` y `toArray()`
3. Enviar la notificación donde sea necesario

## Características Técnicas

### Base de Datos
La tabla `notifications` utiliza la estructura estándar de Laravel:
- `id` (UUID)
- `type` (clase de la notificación)
- `notifiable_type` y `notifiable_id` (polimórfico)
- `data` (JSON con información de la notificación)
- `read_at` (timestamp nullable)
- `created_at` y `updated_at`

### Livewire + AlpineJS
- **Livewire:** Maneja la lógica del servidor y actualización de datos
- **AlpineJS:** Maneja la interactividad del cliente (abrir/cerrar dropdown, transiciones)

### Diseño Responsivo
El componente está optimizado para:
- Desktop: Dropdown completo con todas las características
- Mobile: Adaptado para pantallas pequeñas

## Mejoras Futuras Sugeridas

1. **Notificaciones en tiempo real con WebSockets:**
   - Implementar Laravel Echo + Pusher/Socket.io
   - Actualizar el contador sin recargar la página

2. **Filtros y búsqueda:**
   - Filtrar por tipo de acción (creado/actualizado)
   - Buscar por título de documento o usuario

3. **Preferencias de notificación:**
   - Permitir a los usuarios elegir qué notificaciones recibir
   - Configurar notificaciones por email

4. **Notificaciones por email:**
   - Implementar el método `toMail()` en la clase de notificación
   - Enviar resúmenes diarios/semanales

5. **Agrupación de notificaciones:**
   - Agrupar notificaciones similares
   - "Juan y 5 personas más crearon documentos"

## Solución de Problemas

### Las notificaciones no aparecen:
1. Verificar que la migración se ejecutó: `php artisan migrate:status`
2. Limpiar caché: `php artisan cache:clear`
3. Verificar que el componente Livewire está registrado

### El contador no se actualiza:
1. Verificar que el método `refreshNotifications()` se está llamando
2. Revisar la consola del navegador por errores de JavaScript

### Errores al marcar como leída:
1. Verificar que las rutas están registradas: `php artisan route:list`
2. Verificar que el usuario está autenticado
3. Revisar los logs de Laravel: `storage/logs/laravel.log`

## Créditos

Sistema implementado para SisAV - Sistema de Archivo Virtual
Fecha: Diciembre 2025
