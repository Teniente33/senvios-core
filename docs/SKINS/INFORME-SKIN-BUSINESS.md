# Informe — Skin Senvios Business

- **Fecha:** 23 de diciembre de 2026
- **Rama de trabajo:** `feature/senvios-business-skin` (base `develop` / etiqueta `v0.5.0`)
- **Commit base:** `4b79f2b` (congelamiento v0.5.0)
- **Entorno de verificación:** local (Laravel 12.61.0, PHP 8.2.12, SQLite). Sin merge ni push a `main`; sin deploy.
- **Estado del Feature Flag:** `SENVIOS_BUSINESS_SKIN=false` por defecto (`.env.example` y `phpunit.xml`).

## Dictamen

**GO — SKIN IMPLEMENTADO Y VERIFICADO EN RAMA INDEPENDIENTE**

El skin "Senvios Business" se implementó como capa visual reutilizable, sin duplicar módulos ni lógica de negocio. Senvios Classic permanece como skin predeterminado. El Feature Flag está desactivado por defecto, por lo que la app se comporta exactamente como en v0.5.0 hasta que se active. Las pruebas pasan 77/77 (394 aserciones) y la caché de vistas se regeneró correctamente.

---

## 1. Alcance y restricciones respetadas

- Mismo backend, rutas (salvo las nuevas de apariencia), permisos y funcionalidades.
- No se duplicaron módulos ni lógica: el skin se aplica únicamente mediante una clase CSS (`skin-business`) en `<body>` y un partial que carga fuentes, CSS y JS adicionales.
- No se modificaron cotizaciones, tarifas, envíos, wallet ni integraciones.
- No se implementó logística.
- Reversibilidad inmediata: con el flag en `false` (o eligiendo "Senvios Classic") la app vuelve al diseño original.
- Sin merge ni push a `main`; trabajo exclusivo en `feature/senvios-business-skin`.

## 2. Paleta y lineamientos visuales (Business)

| Token | Valor | Uso |
|---|---|---|
| Blanco | `#ffffff` / `#f7f9fc` | 60% — fondos, hero, tarjetas |
| Azul marino | `#0f2742` / `#1b3a5c` | 30% — sidebar, topbar, encabezados |
| Turquesa | `#0ea5a4` / `#14b8a6` | 10% — acentos, botones primarios, enlaces |
| Tipografía | Inter (Google Fonts) | Todo el texto |
| Iconos | Lucide (unpkg) | Reemplazo de Font Awesome en elementos clave |
| Tablas | Compactas (padding reducido) | Listados de envíos, carriers, wallet |
| Animaciones | Discretas (transiciones 150–200 ms) | Hover, sidebar, modales |

## 3. Arquitectura de preferencia de skin

Resolución (de mayor a menor prioridad):

1. Preferencia explícita del usuario (`users.skin` no nulo).
2. Skin asignado a la organización del usuario (`organization_skins`).
3. `classic` (predeterminado).

Implementación:

- Migración `2026_12_26_000001_add_skins_tables.php`: columna nullable `users.skin` y tabla `organization_skins (organization, skin, timestamps)` con índice único por organización.
- Modelo `App\Models\OrganizationSkin`.
- Servicio `App\Services\Skins\SkinService`: `enabled()`, `resolve(?User)`, `userPreference()`, `setUserSkin()`, `setOrganizationSkin()`, `organizations()`.
- Constantes: `SkinService::CLASSIC = 'classic'`, `SkinService::BUSINESS = 'business'`.

## 4. Feature Flag

- Config: `config('senvios.features.business_skin')` ← `env('SENVIOS_BUSINESS_SKIN', false)`.
- Con el flag en `false`:
  - `SkinService::enabled()` devuelve `false`.
  - `resolve()` devuelve siempre `classic`.
  - Las rutas `account.appearance` y `admin.appearance.*` devuelven 404 (registradas pero protegidas por el servicio).
  - El sidebar no muestra los enlaces de apariencia ni la pestaña "Apariencia" en la cuenta.
  - No se carga el partial ni los assets Business.
- `.env.example` deja el flag en `false`; `phpunit.xml` lo fija en `false` para pruebas deterministas.
- Activación en desarrollo: poner `SENVIOS_BUSINESS_SKIN=true` en `.env` local y limpiar caché de vistas.

## 5. Archivos creados y modificados

### Nuevos (13 archivos de código + assets + vistas + docs)

| Archivo | Rol |
|---|---|
| `app/Services/Skins/SkinService.php` | Resolución y gestión de preferencias |
| `app/Models/OrganizationSkin.php` | Modelo de skin por organización |
| `app/Http/Controllers/AppearanceController.php` | Selector de skin del usuario |
| `app/Http/Controllers/Admin/AdminAppearanceController.php` | Skin por organización (Superadmin) |
| `database/migrations/2026_12_26_000001_add_skins_tables.php` | Columna `users.skin` y tabla `organization_skins` |
| `resources/views/account/appearance.blade.php` | Selector Classic/Business/Heredar |
| `resources/views/admin/appearance.blade.php` | Asignación por organización |
| `resources/views/partials/skin-business.blade.php` | Fuentes, CSS y JS Business |
| `public/css/senvios-business.css` | Capa visual Business (≈650 líneas) |
| `public/js/senvios-business.js` | Reemplazo de iconos Font Awesome → Lucide |
| `tests/Feature/BusinessSkinTest.php` | 7 pruebas del flag, preferencias y herencia |
| `docs/SKINS/INFORME-SKIN-BUSINESS.md` | Este informe |
| `config/senvios.php` | Feature Flag y lista de skins |

### Modificados (6 archivos)

| Archivo | Cambio |
|---|---|
| `resources/views/layouts/app.blade.php` | Clase `skin-business` en `<body>`, `data-skin`, tema PWA dinámico, partial condicional |
| `resources/views/components/sidebar.blade.php` | Enlaces de apariencia condicionales (usuario y Superadmin) |
| `resources/views/account/_tabs.blade.php` | Pestaña "Apariencia" condicional |
| `routes/web.php` | Rutas `account.appearance*` y `admin.appearance*` |
| `.env.example` | `SENVIOS_BUSINESS_SKIN=false` |
| `phpunit.xml` | `SENVIOS_BUSINESS_SKIN=false` |

### Capturas comparativas (`docs/SKINS/capturas/`)

| Archivo | Vista |
|---|---|
| `classic-dashboard-desktop.png` / `business-dashboard-desktop.png` | Dashboard desktop |
| `classic-dashboard-mobile.png` / `business-dashboard-mobile.png` | Dashboard móvil |
| `classic-carriers-desktop.png` / `business-carriers-desktop.png` | Carriers desktop |
| `business-sidebar-mobile.png` | Sidebar móvil Business |
| `business-apariencia-desktop.png` | Selector de skin del usuario |
| `business-admin-apariencia-desktop.png` | Asignación por organización (Superadmin) |

## 6. Resultados de pruebas

- Comando: `php artisan test` (SQLite en memoria, migraciones limpias).
- Resultado: **77 passed, 394 assertions, 19.16 s**.
- Pruebas nuevas (`BusinessSkinTest`): 7 pruebas que cubren flag desactivado, default Classic, selección Business/Classic, herencia por organización, sobrescritura y permisos de Superadmin.
- `php artisan view:cache`: plantillas Blade cacheadas sin errores.
- `php artisan migrate:status`: 0 migraciones pendientes (BD local actualizada en el freeze previo).
- Verificación visual: el preview mostró Business con sidebar navy, hero blanco, tarjetas compactas, 61 iconos Lucide en desktop, tipografía Inter y PWA disponible (manifest/sw/offline responden 200). El ajuste CSS final aplica la paleta Business al botón "Nuevo envío" y al icono de "Envíos recientes".

## 7. Procedimiento de rollback del skin

### 7.1 Desactivación inmediata (sin tocar código)

1. Poner `SENVIOS_BUSINESS_SKIN=false` en `.env` (o dejar el default).
2. `php artisan config:clear && php artisan view:clear && php artisan view:cache`.
3. Resultado: todas las pantallas vuelven a Senvios Classic; las rutas de apariencia responden 404; no se cargan estilos ni scripts Business.

### 7.2 Reversión por preferencia de usuario

- Un usuario con skin `business` puede volver a `classic` desde `/cuenta/apariencia`, o poner `inherit` para heredar de su organización.
- Un Superadmin puede quitar el skin de una organización desde `/admin/apariencia` (o dejarlo en `classic`).

### 7.3 Rollback de código (rama)

1. `git checkout develop` (o `main`).
2. `git branch -D feature/senvios-business-skin` (solo si se descarta definitivamente).
3. Las migraciones son aditivas y reversibles: `php artisan migrate:rollback --step=1` elimina `organization_skins` y la columna `users.skin` (la migración incluye `down()`).
4. Recomendado conservar la rama y el tag `v0.5.0` como punto de retorno.

### 7.4 Reversión de base de datos (si se aplicó la migración)

1. `php artisan down`.
2. Restaurar `database/database.sqlite.antes-de-restaurar` (o la copia de Hostinger).
3. `php artisan up`.

### 7.5 Rollback en Hostinger (sin SSH interactivo)

```bash
cd /home/u614241854/senvios
git fetch --all --tags
git checkout develop          # o la etiqueta v0.5.0
php artisan view:clear && php artisan view:cache && php artisan optimize:clear
```

Asegurarse de que `SENVIOS_BUSINESS_SKIN=false` en el `.env` de producción.

## 8. Notas y limitaciones

- El `.env` local quedó con `SENVIOS_BUSINESS_SKIN=true` para pruebas visuales y el usuario demo `admin@senvios.com` quedó con skin `business`. Ambos son estado local, fuera de Git; si se desea un entorno limpio, poner el flag en `false` y el usuario en `classic`/`null`.
- La tabla `carrier_accounts` sigue en 0 (observación del freeze E-01): las migraciones de carriers se aplican solo si la tabla está vacía; no afecta al skin.
- Dependencia de CDNs externos (Google Fonts, Lucide unpkg) heredada de v0.5.0 (E-05); en una iteración futura conviene autohospedarlos.
- No se tomaron capturas adicionales del skin en cada módulo; las comparativas cubren dashboard, carriers, sidebar móvil y pantallas de apariencia.

## 9. Conclusión

El skin Senvios Business queda implementado, probado y documentado en la rama `feature/senvios-business-skin`, sin impacto en producción ni en el diseño original. La activación es opt-in mediante Feature Flag y reversible de forma inmediata. Listo para revisión y, si se aprueba, merge a `develop` en una iteración posterior (fuera del alcance de esta tarea).
