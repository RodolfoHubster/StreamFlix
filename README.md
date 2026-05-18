# 🎬 StreamFlix Lite

Catálogo de series tipo Netflix construido con **Laravel 12 + Bootstrap 5** y la
**API pública de TVMaze**. Proyecto final de la Unidad 5 — integra IDE, generador
de interfaz (Blade + Bootstrap), framework (Laravel), API externa (TVMaze),
pruebas unitarias (PHPUnit) y perfilado de rendimiento (Laravel Debugbar + caché).

> **Equipo:** Andrey Sandoval
> **Repositorio:** <https://github.com/RodolfoHubster/StreamFlix>
> **API:** <https://www.tvmaze.com/api>

---

## ✨ Funcionalidades

| Módulo                 | Descripción                                                                   |
| ---------------------- | ----------------------------------------------------------------------------- |
| 🔐 **Autenticación**   | Registro, login y logout con sesión en BD                                     |
| 📺 **Catálogo**        | Series populares paginadas, ordenadas por rating, datos en vivo desde TVMaze  |
| 🔍 **Búsqueda**        | Buscador integrado al navbar con resultados paginados                         |
| 🎞️ **Detalle de serie**| Sinopsis, reparto, lista de episodios, géneros, network, rating              |
| ⭐ **Favoritos**       | Módulo propio con BD. Cada usuario logueado guarda y borra sus series         |
| ⚡ **Caché**            | `Cache::remember()` sobre las llamadas a TVMaze (TTL: 1 hora)                 |
| 🛠️ **Debugbar**        | Panel inferior con SQL, tiempos, vistas y peticiones HTTP                     |
| ⏱️ **Benchmark**       | Comando Artisan que mide rendimiento con/sin caché                           |

---

## 🚀 Instalación

```bash
# 1. Clonar
git clone https://github.com/RodolfoHubster/StreamFlix.git
cd StreamFlix

# 2. Dependencias
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Base de datos (SQLite por defecto)
type nul > database\database.sqlite     # PowerShell: New-Item database/database.sqlite
php artisan migrate

# 5. Levantar servidor
php artisan serve
```

Abrir <http://127.0.0.1:8000>

---

## 🧪 Pruebas (PHPUnit)

**34 pruebas, 78 assertions** — supera el mínimo de 18 exigido.

```bash
php artisan test
```

| Suite                                  | Pruebas | Http::fake() |
| -------------------------------------- | :-----: | :----------: |
| `Tests\Unit\TVMazeServiceTest`         |   9     |     ✅ 9     |
| `Tests\Unit\FavoriteModelTest`         |   4     |              |
| `Tests\Feature\AuthTest`               |   7     |              |
| `Tests\Feature\FavoriteTest`           |   7     |     ✅ 2     |
| `Tests\Feature\ShowControllerTest`     |   5     |     ✅ 4     |
| `Tests\Unit\ExampleTest`               |   1     |              |
| `Tests\Feature\ExampleTest`            |   1     |              |
| **TOTAL**                              | **34**  |   **15**     |

Se cumple ampliamente el requisito de **mínimo 2 pruebas con `Http::fake()`**.

---

## ⚡ Análisis de rendimiento

Comando incluido:

```bash
php artisan tvmaze:benchmark --iterations=5
```

Resultado registrado durante el desarrollo:

| Métrica       | Sin caché   | Con caché | Mejora                  |
| ------------- | ----------- | --------- | ----------------------- |
| Promedio (ms) | 1 843.45    | 5.39      | **99.7 % (×342)**       |
| Mínimo (ms)   | 1 423.52    | 2.24      | —                       |
| Máximo (ms)   | 2 531.41    | 9.54      | —                       |

> **Optimización aplicada:** `Cache::remember()` en `App\Services\TVMazeService`
> para `search`, `getShow` y `getPopular` con TTL de 3600 s.

**Laravel Debugbar** está activo cuando `APP_DEBUG=true`. Muestra:
SQL ejecutado, vistas renderizadas, tiempos por sección y peticiones HTTP a TVMaze.

---

## 📁 Estructura

```
app/
├── Console/Commands/
│   └── BenchmarkTVMaze.php          ← Comando de medición
├── Http/Controllers/
│   ├── Auth/
│   │   ├── LoginController.php
│   │   └── RegisterController.php
│   ├── ShowController.php           ← Catálogo / búsqueda / detalle
│   └── FavoriteController.php       ← CRUD de favoritos
├── Models/
│   ├── User.php                     ← Relación hasMany favorites
│   └── Favorite.php
└── Services/
    └── TVMazeService.php            ← Cliente HTTP con caché

resources/views/
├── auth/{login,register}.blade.php
├── shows/{index,search,show,_card}.blade.php
├── favorites/index.blade.php
└── layouts/app.blade.php            ← Navbar + flash + footer

routes/web.php                       ← Rutas públicas + auth + favoritos
database/migrations/                 ← users + favorites
tests/{Unit,Feature}/                ← 34 pruebas
```

---

## 🧱 Stack

- **PHP** 8.2 · **Laravel** 12 · **PHPUnit** 11
- **Bootstrap** 5.3.3 + **Bootstrap Icons** 1.11.3
- **SQLite** (driver por defecto)
- **Composer:** `guzzlehttp/guzzle`, `barryvdh/laravel-debugbar`, `laravel/pint`
- **API:** TVMaze (sin autenticación, REST puro)
