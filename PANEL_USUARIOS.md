# Panel de Administración de Usuarios - SisAV

## 📋 Descripción

Sistema completo de gestión de usuarios con roles y permisos utilizando **Spatie Laravel Permission**. Permite administrar usuarios, asignar roles y permisos específicos de manera granular.

## 🚀 Características

### ✨ Gestión de Usuarios
- **CRUD Completo**: Crear, leer, actualizar y eliminar usuarios
- **Búsqueda en Tiempo Real**: Filtrado instantáneo por nombre o correo
- **Filtros Avanzados**: Filtrar por roles
- **Ordenamiento Dinámico**: Ordenar por nombre, correo o fecha de creación
- **Paginación**: Control de elementos por página (5, 10, 25, 50)

### 🔐 Sistema de Roles y Permisos

#### Roles Predefinidos

1. **Administrador**
   - Acceso total al sistema
   - Gestión completa de usuarios, roles y permisos
   - Todos los permisos disponibles

2. **Editor**
   - Crear y editar contenedores, documentos y archivos
   - Ver todos los recursos
   - Sin acceso a gestión de usuarios

3. **Visualizador**
   - Solo lectura de contenedores, documentos y archivos
   - Sin permisos de creación o edición

#### Permisos Disponibles

**Usuarios:**
- `users.view` - Ver lista de usuarios
- `users.create` - Crear nuevos usuarios
- `users.edit` - Editar usuarios existentes
- `users.delete` - Eliminar usuarios
- `users.manage-roles` - Asignar/remover roles
- `users.manage-permissions` - Asignar/remover permisos específicos

**Contenedores:**
- `containers.view` - Ver contenedores
- `containers.create` - Crear contenedores
- `containers.edit` - Editar contenedores
- `containers.delete` - Eliminar contenedores

**Documentos:**
- `documents.view` - Ver documentos
- `documents.create` - Crear documentos
- `documents.edit` - Editar documentos
- `documents.delete` - Eliminar documentos

**Archivos:**
- `files.view` - Ver archivos
- `files.create` - Subir archivos
- `files.edit` - Editar archivos
- `files.delete` - Eliminar archivos

**Sistema:**
- `system.settings` - Acceder a configuración del sistema
- `system.logs` - Ver logs del sistema

## 🎨 Interfaz de Usuario

### Diseño Moderno y Profesional
- **Gradientes Vibrantes**: Secciones con gradientes de colores para mejor organización visual
- **Iconografía Intuitiva**: SVG icons para cada sección y acción
- **Modo Oscuro**: Soporte completo para tema oscuro
- **Animaciones Suaves**: Transiciones y efectos hover para mejor UX
- **Responsive**: Totalmente adaptable a dispositivos móviles

### Componentes Interactivos
- **Búsqueda en Vivo**: Resultados instantáneos con debounce
- **Validación en Tiempo Real**: Feedback inmediato en formularios
- **Confirmaciones**: Diálogos de confirmación para acciones destructivas
- **Estados de Carga**: Indicadores visuales durante operaciones

## 📦 Instalación y Configuración

### 1. Ejecutar Migraciones

```bash
php artisan migrate
```

### 2. Ejecutar Seeder de Roles y Permisos

```bash
php artisan db:seed --class=RolePermissionSeeder
```

Este comando creará:
- 3 roles predefinidos (Administrador, Editor, Visualizador)
- Todos los permisos del sistema
- 3 usuarios de ejemplo:
  - **admin@sisav.com** (Administrador) - password: `password`
  - **editor@sisav.com** (Editor) - password: `password`
  - **viewer@sisav.com** (Visualizador) - password: `password`

### 3. Acceder al Panel

1. Inicia sesión con cualquiera de las cuentas de ejemplo
2. Navega a **Usuarios** en el menú principal
3. Solo usuarios con permiso `users.view` verán esta opción

## 🔧 Uso del Sistema

### Crear un Nuevo Usuario

1. Click en **"Nuevo Usuario"** en la página de usuarios
2. Completa el formulario:
   - **Información Personal**: Nombre y correo
   - **Seguridad**: Contraseña (mínimo 8 caracteres)
   - **Roles**: Selecciona uno o más roles
   - **Permisos**: Asigna permisos específicos adicionales
3. Click en **"Crear Usuario"**

### Editar un Usuario

1. Click en el ícono de editar (lápiz) en la tabla
2. Modifica los campos necesarios:
   - Deja la contraseña vacía si no deseas cambiarla
   - Los roles y permisos se pueden modificar si tienes los permisos correspondientes
3. Click en **"Actualizar Usuario"**

### Eliminar un Usuario

1. Click en el ícono de eliminar (papelera) en la tabla
2. Confirma la acción en el diálogo
3. **Nota**: No puedes eliminar tu propia cuenta

### Buscar y Filtrar

- **Búsqueda**: Escribe en el campo de búsqueda para filtrar por nombre o correo
- **Filtro de Rol**: Selecciona un rol del dropdown para ver solo usuarios con ese rol
- **Ordenamiento**: Click en los encabezados de columna para ordenar
- **Paginación**: Ajusta el número de elementos por página según necesites

## 🛡️ Seguridad

### Protección de Rutas
Todas las rutas de gestión de usuarios están protegidas con middleware de autenticación y verificación de permisos.

### Validaciones
- **Email único**: No se permiten correos duplicados
- **Contraseñas seguras**: Mínimo 8 caracteres con confirmación
- **Autorización granular**: Cada acción verifica permisos específicos

### Prevención de Errores
- No puedes eliminar tu propia cuenta
- Los permisos se verifican en el backend y frontend
- Validación en tiempo real para mejor experiencia

## 📱 Características Técnicas

### Stack Tecnológico
- **Laravel 12**: Framework PHP
- **Livewire 3**: Componentes reactivos
- **Spatie Laravel Permission 6**: Sistema de roles y permisos
- **Tailwind CSS**: Framework de estilos
- **Alpine.js**: Interactividad ligera

### Componentes Livewire

1. **UserTable** (`app/Livewire/Users/UserTable.php`)
   - Tabla interactiva con búsqueda y filtros
   - Paginación dinámica
   - Ordenamiento por columnas
   - Eliminación con confirmación

2. **UserForm** (`app/Livewire/Users/UserForm.php`)
   - Formulario de creación/edición
   - Validación en tiempo real
   - Gestión de roles y permisos
   - Modo edición con carga de datos

### Controlador Principal

**UserManagementController** (`app/Http/Controllers/UserManagementController.php`)
- CRUD completo de usuarios
- Verificación de permisos en cada método
- Sincronización de roles y permisos
- Validaciones robustas

## 🎯 Mejores Prácticas

### Asignación de Roles
- Usa **roles** para conjuntos de permisos comunes
- Usa **permisos específicos** solo cuando necesites excepciones
- Los permisos específicos se suman a los del rol

### Gestión de Permisos
- Revisa regularmente los permisos de cada usuario
- Aplica el principio de mínimo privilegio
- Documenta cambios importantes en permisos

### Mantenimiento
- Limpia usuarios inactivos regularmente
- Audita cambios en roles y permisos
- Mantén actualizados los roles según las necesidades del negocio

## 🔄 Personalización

### Agregar Nuevos Permisos

1. Edita `database/seeders/RolePermissionSeeder.php`
2. Agrega el nuevo permiso al array `$permissions`
3. Ejecuta: `php artisan db:seed --class=RolePermissionSeeder`

### Crear Nuevos Roles

```php
$role = Role::create(['name' => 'Nombre del Rol']);
$role->givePermissionTo(['permiso1', 'permiso2']);
```

### Verificar Permisos en Código

```php
// En controladores
$this->authorize('permiso.nombre');

// En vistas Blade
@can('permiso.nombre')
    <!-- Contenido -->
@endcan

// En código PHP
if (auth()->user()->can('permiso.nombre')) {
    // Acción
}
```

## 📞 Soporte

Para problemas o preguntas sobre el panel de administración:
1. Revisa esta documentación
2. Verifica los logs de Laravel: `storage/logs/laravel.log`
3. Consulta la documentación de Spatie Permission: https://spatie.be/docs/laravel-permission

---

**Desarrollado con ❤️ para SisAV**
