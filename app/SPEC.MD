Notesapp tech doc# 📝 NotesApp — Documento Técnico

> **Versión:** 1.0.0
> **Fecha:** Abril 2026
> **Autor:** Development Lead — AssureSoft
> **Stack:** Laravel · Tailwind CSS · MySQL · Docker (Laravel Sail)

---

## 1. Descripción General

**NotesApp** es una aplicación web de gestión de notas personales con capacidad de compartir contenido entre usuarios autenticados. El objetivo es ofrecer una interfaz limpia y fluida donde cada usuario pueda organizar sus notas privadas y opcionalmente compartirlas con otros.

---

## 2. Objetivos del Proyecto

- Proveer autenticación segura (registro, login, logout, recuperación de contraseña).
- Permitir a los usuarios autenticados gestionar sus notas (crear, leer, actualizar, eliminar).
- Implementar un sistema de compartición de notas entre usuarios registrados.
- Construir la UI con Tailwind CSS usando las tipografías **Roboto** (títulos/h1) y **Mulish** (párrafos/cuerpo).
- Facilitar el entorno de desarrollo con **Docker via Laravel Sail**.

---

## 3. Stack Tecnológico

| Capa                 | Tecnología                                       |
| -------------------- | ------------------------------------------------ |
| Backend              | Laravel 11.x (PHP 8.3)                           |
| Frontend             | Blade + Tailwind CSS v3 + Alpine.js              |
| Base de datos        | MySQL 8.0                                        |
| ORM                  | Eloquent                                         |
| Autenticación        | Laravel Breeze (Blade stack)                     |
| Containerización     | Docker — Laravel Sail                            |
| Control de versiones | Git                                              |
| Tipografías          | Google Fonts: Roboto (títulos) · Mulish (cuerpo) |

---

## 4. Arquitectura de la Aplicación

La aplicación sigue el patrón **MVC** (Model–View–Controller) nativo de Laravel.

```
notesapp/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/               # Controladores de autenticación (Breeze)
│   │   │   ├── NoteController.php  # CRUD de notas
│   │   │   └── NoteShareController.php  # Compartición de notas
│   │   ├── Middleware/
│   │   └── Requests/
│   │       ├── StoreNoteRequest.php
│   │       └── UpdateNoteRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Note.php
│   │   └── NoteShare.php
│   └── Policies/
│       └── NotePolicy.php
├── database/
│   ├── migrations/
│   │   ├── create_notes_table.php
│   │   └── create_note_shares_table.php
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php       # Layout principal con fuentes Google
│   │   ├── notes/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   └── shared/
│   │       └── index.blade.php     # Notas compartidas conmigo
│   └── css/
│       └── app.css                 # Tailwind + custom font classes
├── routes/
│   └── web.php
├── docker-compose.yml
└── .env
```

---

## 5. Modelo de Datos (ERD Simplificado)

### 5.1 Tabla `users`

Generada por Laravel Breeze/default migrations.

| Columna                 | Tipo         | Descripción           |
| ----------------------- | ------------ | --------------------- |
| id                      | bigint (PK)  | Identificador único   |
| name                    | varchar(255) | Nombre del usuario    |
| email                   | varchar(255) | Email único           |
| password                | varchar(255) | Hash de contraseña    |
| email_verified_at       | timestamp    | Verificación de email |
| created_at / updated_at | timestamps   | Auditoría             |

---

### 5.2 Tabla `notes`

| Columna                 | Tipo                | Descripción                      |
| ----------------------- | ------------------- | -------------------------------- |
| id                      | bigint (PK)         | Identificador único              |
| user_id                 | bigint (FK → users) | Propietario de la nota           |
| title                   | varchar(255)        | Título de la nota                |
| content                 | longText            | Contenido de la nota             |
| is_public               | boolean             | Si la nota es accesible con link |
| created_at / updated_at | timestamps          | Auditoría                        |

---

### 5.3 Tabla `note_shares`

| Columna                 | Tipo                 | Descripción                |
| ----------------------- | -------------------- | -------------------------- |
| id                      | bigint (PK)          | Identificador único        |
| note_id                 | bigint (FK → notes)  | Nota compartida            |
| shared_with_user_id     | bigint (FK → users)  | Usuario que recibe la nota |
| permission              | enum('read', 'edit') | Nivel de acceso            |
| created_at / updated_at | timestamps           | Auditoría                  |

> **Relaciones:**
>
> - `User` hasMany `Notes`
> - `Note` belongsTo `User`
> - `Note` belongsToMany `Users` through `NoteShares` (sharedWith)
> - `User` belongsToMany `Notes` through `NoteShares` (sharedNotes)

---

## 6. Funcionalidades y Requerimientos

### 6.1 Autenticación

| ID      | Requerimiento                                                        |
| ------- | -------------------------------------------------------------------- |
| AUTH-01 | El usuario puede registrarse con nombre, email y contraseña          |
| AUTH-02 | El usuario puede iniciar sesión con email y contraseña               |
| AUTH-03 | El usuario puede cerrar sesión                                       |
| AUTH-04 | El sistema redirige rutas protegidas al login si no está autenticado |
| AUTH-05 | El usuario puede solicitar recuperación de contraseña via email      |

---

### 6.2 Gestión de Notas (CRUD)

| ID      | Requerimiento                                                                                |
| ------- | -------------------------------------------------------------------------------------------- |
| NOTE-01 | El usuario autenticado puede crear una nota con título y contenido                           |
| NOTE-02 | El usuario puede ver el listado de sus propias notas                                         |
| NOTE-03 | El usuario puede ver el detalle de una nota propia                                           |
| NOTE-04 | El usuario puede editar el título y contenido de una nota propia                             |
| NOTE-05 | El usuario puede eliminar una nota propia                                                    |
| NOTE-06 | Un usuario NO puede acceder, editar ni eliminar notas de otro usuario (protegido por Policy) |

---

### 6.3 Compartición de Notas

| ID       | Requerimiento                                                                                      |
| -------- | -------------------------------------------------------------------------------------------------- |
| SHARE-01 | El propietario puede compartir una nota con otro usuario registrado (por email)                    |
| SHARE-02 | Al compartir, se puede definir el permiso: `read` (solo lectura) o `edit` (edición)                |
| SHARE-03 | El propietario puede revocar el acceso de un usuario a su nota en cualquier momento                |
| SHARE-04 | El usuario receptor puede ver las notas que le han compartido en una sección "Compartidas conmigo" |
| SHARE-05 | El usuario con permiso `edit` puede modificar el contenido de la nota compartida                   |
| SHARE-06 | El usuario con permiso `read` NO puede editar la nota compartida                                   |
| SHARE-07 | El usuario receptor NO puede volver a compartir una nota que le fue compartida                     |

---

## 7. Rutas de la Aplicación

```php
// Rutas públicas
Route::get('/', fn() => redirect()->route('login'));

// Auth (generadas por Breeze)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create']);
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
});

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // CRUD Notas
    Route::resource('notes', NoteController::class);

    // Notas compartidas conmigo
    Route::get('/shared-with-me', [NoteShareController::class, 'index'])->name('shared.index');

    // Compartir / revocar una nota
    Route::post('/notes/{note}/share', [NoteShareController::class, 'store'])->name('notes.share');
    Route::delete('/notes/{note}/share/{user}', [NoteShareController::class, 'destroy'])->name('notes.unshare');
});
```

---

## 8. Seguridad y Autorización

Se utilizará **Laravel Policies** para controlar el acceso a nivel de modelo.

### `NotePolicy`

| Método   | Descripción                                          |
| -------- | ---------------------------------------------------- |
| `view`   | Solo el propietario o usuarios con acceso compartido |
| `update` | Solo el propietario o usuarios con permiso `edit`    |
| `delete` | Solo el propietario                                  |
| `share`  | Solo el propietario                                  |

---

## 9. Diseño y UI

### 9.1 Tipografías

Las fuentes se cargan via Google Fonts en el layout principal (`layouts/app.blade.php`):

```html
<style>
  @import url("https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap");
</style>
```

Y se aplican mediante clases CSS personalizadas en `app.css`:

```css
/* Títulos / Headings */
h1,
h2,
h3,
.font-heading {
  font-family: "Roboto", sans-serif;
  font-optical-sizing: auto;
  font-style: normal;
  font-variation-settings: "wdth" 100;
}

/* Párrafos / Cuerpo */
body,
p,
.font-body {
  font-family: "Mulish", sans-serif;
  font-optical-sizing: auto;
  font-style: normal;
}
```

### 9.2 Framework CSS

- **Tailwind CSS v3** para todos los estilos de layout, componentes y utilidades.
- **Alpine.js** para interacciones pequeñas del lado del cliente (dropdowns, modales de confirmación).

### 9.3 Vistas Principales

| Vista          | Ruta               | Descripción              |
| -------------- | ------------------ | ------------------------ |
| Login          | `/login`           | Formulario de acceso     |
| Register       | `/register`        | Formulario de registro   |
| Notes Index    | `/notes`           | Listado de notas propias |
| Note Create    | `/notes/create`    | Formulario de nueva nota |
| Note Edit      | `/notes/{id}/edit` | Editar nota              |
| Note Show      | `/notes/{id}`      | Ver detalle de nota      |
| Shared With Me | `/shared-with-me`  | Notas compartidas        |

---

## 10. Entorno de Desarrollo con Docker (Laravel Sail)

### 10.1 Servicios en `docker-compose.yml` (Sail)

| Servicio                  | Imagen                  | Puerto |
| ------------------------- | ----------------------- | ------ |
| `laravel.test`            | php 8.3 / sail          | 80     |
| `mysql`                   | mysql:8.0               | 3306   |
| `mailpit`                 | mailpit (email testing) | 8025   |
| `phpmyadmin` _(opcional)_ | phpmyadmin              | 8080   |

### 10.2 Comandos de Inicio

```bash
# 1. Crear el proyecto Laravel con Sail
curl -s "https://laravel.build/notesapp?with=mysql,mailpit" | bash

cd notesapp

# 2. Instalar dependencias y levantar contenedores
./vendor/bin/sail up -d

# 3. Instalar Laravel Breeze (auth scaffolding con Blade)
./vendor/bin/sail composer require laravel/breeze --dev
./vendor/bin/sail artisan breeze:install blade

# 4. Instalar dependencias de Node y compilar assets
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev

# 5. Ejecutar migraciones
./vendor/bin/sail artisan migrate

# 6. (Opcional) Seed de datos de prueba
./vendor/bin/sail artisan db:seed
```

### 10.3 Variables de Entorno (`.env` relevante)

```env
APP_NAME=NotesApp
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=notesapp
DB_USERNAME=sail
DB_PASSWORD=password

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@notesapp.test"
```

---

## 11. Migraciones (Esquema SQL Simplificado)

### `create_notes_table.php`

```php
Schema::create('notes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->longText('content');
    $table->boolean('is_public')->default(false);
    $table->timestamps();
});
```

### `create_note_shares_table.php`

```php
Schema::create('note_shares', function (Blueprint $table) {
    $table->id();
    $table->foreignId('note_id')->constrained()->cascadeOnDelete();
    $table->foreignId('shared_with_user_id')->constrained('users')->cascadeOnDelete();
    $table->enum('permission', ['read', 'edit'])->default('read');
    $table->timestamps();

    $table->unique(['note_id', 'shared_with_user_id']); // evitar duplicados
});
```

---

## 12. Roadmap de Desarrollo

| Fase                      | Tareas                                               | Estado       |
| ------------------------- | ---------------------------------------------------- | ------------ |
| **Fase 1 — Setup**        | Configurar proyecto, Sail, Breeze, Tailwind, fuentes | ⬜ Pendiente |
| **Fase 2 — CRUD Notas**   | Migraciones, Model, Controller, Vistas, Policy       | ⬜ Pendiente |
| **Fase 3 — Compartición** | NoteShare model, controller, vistas, revocación      | ⬜ Pendiente |
| **Fase 4 — UI Polish**    | Refinamiento Tailwind, responsive, Roboto/Mulish     | ⬜ Pendiente |
| **Fase 5 — Testing**      | Feature tests con Pest, validaciones, políticas      | ⬜ Pendiente |

---

## 13. Consideraciones Futuras (Out of Scope v1.0)

- Editor de texto enriquecido (TipTap / Quill).
- Etiquetas/tags para categorizar notas.
- Búsqueda full-text de notas.
- API REST para consumo desde móvil.
- Notificaciones en tiempo real (Laravel Echo + Pusher).
- Soft deletes (papelera de reciclaje).

---

_Documento generado como base técnica para el desarrollo de NotesApp v1.0_
