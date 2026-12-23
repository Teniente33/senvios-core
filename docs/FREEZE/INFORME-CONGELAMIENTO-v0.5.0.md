# Informe de congelamiento — Senvios v0.5.0

- **Fecha:** 23 de diciembre de 2026
- **Repositorio:** Teniente33/senvios-core
- **Commit base auditado:** `b38517e7d80a8925be0b929c232ebc404a1dfbc3`
- **Etiqueta estable creada:** `v0.5.0` (anotada, en el commit de congelamiento)
- **Rama de futuros desarrollos:** `develop` (creada desde `v0.5.0`)
- **Entorno de verificación:** local (Laravel 12.61.0, PHP 8.2.12, SQLite). No se tocó producción ni se hizo deploy.

## Dictamen

**GO — APTO PARA CONGELAR**

Las pruebas de regresión críticas pasan (70 pruebas, 351 aserciones). El respaldo se restauró y ejecutó en un entorno aislado. Los errores encontrados son de entorno local o técnicos menores y no bloquean el congelamiento ni el uso de la versión como punto de partida. Hay una condición de entorno local que debe atenderse antes de dar por buena una demo local (ver E-01).

---

## 1. Auditoría del estado del proyecto

| Punto | Resultado |
|---|---|
| Rama local | `freebuff/avanzar-proyecto-saas-para-vender` |
| `HEAD` local | `b38517e` (igual a `origin/main`) |
| Cambios sin seguimiento | `backups/` (respaldo), `docs/` (documentación y este informe), `scripts/generate_documentacion.py`, `preview-addresses-mobile.png` |
| Cambios rastreados sin commit | Ninguno (`git diff` vacío) |
| Etiquetas previas | `v0.1-stable`, `v0.1.0`, `v0.3.0-banxico-fx`, `v0.3.0-zr-quotes`, `v0.4.0-zr`, `stable-*`, `wallet-*`, `finance-foundation-v1`, etc. |
| Versión siguiente | `v0.5.0` (continúa la secuencia `v0.4.0-zr` → `v0.5.0`) |
| Migraciones | 32 aplicadas; 5 pendientes en la BD local (ver E-01) |
| Rutas registradas | 124 |
| Modelos | 18 |
| Pruebas | 70 en 11 archivos de prueba |

Decisiones tomadas para no romper cambios pendientes:
- `preview-addresses-mobile.png` se dejó intacto y **fuera** del commit.
- El respaldo se guardó en `backups/`, que se añadió a `.gitignore`; **ningún respaldo ni credencial entra en Git**.
- No se ejecutaron migraciones, no se cambió código de aplicación ni reglas de negocio.

## 2. Respaldo generado

Ubicación: `backups/freeze-v0.5.0-20261223/` (ignorada por Git).

| Archivo | Contenido |
|---|---|
| `codigo/senvios-core-v0.5.0.bundle` | Historial Git completo (`git bundle --all`), con todas las ramas y etiquetas. |
| `codigo/working-tree-v0.5.0.zip` | Árbol de trabajo del commit congelado (438 archivos). |
| `base-datos/database.sqlite` | Copia de la base local (284 KB). |
| `archivos/storage-app.tar.gz` | Archivos de `storage/app`. |
| `configuracion/env.local.backup` | Copia de `.env` local. **Contiene credenciales locales/sandbox: no se versiona.** |
| `configuracion/.env.example` | Plantilla de configuración sin secretos. |
| `configuracion/env.keys.txt` | Solo nombres de variables (sin valores). |
| `SHA256SUMS.txt` | Huellas SHA-256 de todos los archivos anteriores. |

Protección de credenciales:
- `.env` está en `.gitignore`; su copia vive solo en `backups/` (también ignorada).
- `env.keys.txt` permite reconstruir la configuración sin exponer valores.
- Las llaves de pasarela del `.env` local están en modo sandbox; en producción deben usarse valores reales y `APP_DEBUG=false`.

## 3. Verificación de restauración en entorno aislado

Entorno temporal: `%TEMP%/senvios-restore-verify/app` (fuera del proyecto).

| Comprobación | Resultado |
|---|---|
| `sha256sum -c SHA256SUMS.txt` | 6/6 archivos OK |
| `git bundle verify` | “The bundle records a complete history.” |
| `git clone` desde el bundle + `git fsck --full` | Clon correcto en `b38517e`; sin errores (2 commits sueltos normales del historial) |
| `unzip -l working-tree.zip` | 438 archivos |
| Restaurar BD + `storage/app` + `.env` (con ruta a la BD restaurada) | Correcto |
| `php artisan about` | Laravel 12.61.0 / PHP 8.2.12 opera |
| `php artisan migrate:status` | 32 aplicadas, 5 pendientes (igual que la BD origen) |
| Datos restaurados (`tinker`) | 5 usuarios, 5 envíos, 1 wallet, 2 anuncios, 8 roles |
| `php artisan route:list` | 124 rutas |
| Pruebas en copia restaurada (`CoreFlowTest` + `CarrierAccountTest`) | 12 passed (97 aserciones) |
| Servidor restaurado (`php artisan serve` en 127.0.0.1:8124) | `/`, `/login`, `/manifest.webmanifest`, `/sw.js`, `/offline.html`, `/icons/icon-192.png`, `/build/manifest.json` → HTTP 200 |
| Login y `/dashboard` con usuario demo | Login 302 → `/admin`; `/dashboard` 200 |

Evidencia completa en `docs/FREEZE/evidencias/verificacion-restauracion.txt`.

## 4. Documentación de módulos, rutas, permisos, integraciones y funcionalidades

- Documento funcional/técnico completo: `docs/Senvios-Documentacion.docx`.
- Inventario técnico detallado: `docs/FREEZE/INVENTARIO-MODULOS-RUTAS-PERMISOS-INTEGRACIONES.md`.
- Listado completo de rutas: `docs/FREEZE/evidencias/rutas.txt` (124 rutas).

Resumen:

| Área | Módulos |
|---|---|
| Operación | Inicio, Cotizar, Envíos, Crear envío, Rastreo, Recolecciones, Incidencias |
| Finanzas | Wallet, Cargos extras, Facturación, Recargas (SPEI, CoDi, OXXO, PayPal, Mercado Pago, tarjeta) |
| Gestión | Reportes, Estadísticas, Cotizaciones, Integraciones, Avisos |
| Administrador (`super_admin`) | Panel admin, Paqueterías y APIs, Anuncios de Inicio, Recargas y saldos |
| Configuración | Perfil, Seguridad, Mis direcciones, Notificaciones, Impresión, Equipo, Marca, Carriers |
| PWA | Manifest, Service Worker, página offline, iconos, banner de instalación |

Permisos: roles `super_admin`, `admin_empresa`, `sucursal_admin`, `operador`, `cajero`, `cliente`, `repartidor`, `partner`. Solo `super_admin` accede a `/admin*` y al módulo Carriers.

Integraciones: STP (SPEI/CoDi), PayPal, Mercado Pago (OXXO/tarjeta) con webhooks `/webhooks/stp`, `/webhooks/paypal`, `/webhooks/mercadopago`; APIs internas de código postal, códigos HS y claves SAT; catálogo de 21 paqueterías; LogmothTracer (observabilidad).

## 5. Pruebas de regresión

Comando: `php artisan test` (SQLite en memoria con migraciones limpias). Resultado: **70 passed, 351 assertions, 9.71 s**.

| Área | Archivo(s) | Pruebas | Resultado |
|---|---|---|---|
| Autenticación (login, registro, verificación, recuperación, confirmación, cambio de contraseña) | `tests/Feature/Auth/*` | 18 | PASS |
| Cotizaciones y motor de tarifas | `CoreFlowTest` (cotizar), `CarrierAccountTest` (cotiza con cuentas activas y ordena por mejor precio) | 7 | PASS |
| Envíos (crear, validar cotización propia, propiedad, debitar wallet, carta porte/datos aduanales) | `CoreFlowTest`, `PostalAndCustomsApiTest`, `WalletTest` | 9 | PASS |
| Rastreo (crear evento, consultar guía, 404 desconocida) | `CoreFlowTest` | 2 | PASS |
| Monedero (recargas, pasarelas, webhooks, simulación, admin, débito) | `WalletTest` | 24 | PASS |
| Carriers / admin | `CarrierAccountTest` | 5 | PASS |
| APIs internas (CP, HS, SAT) | `PostalAndCustomsApiTest` | 7 | PASS |
| Perfil y cuenta | `ProfileTest` | 5 | PASS |
| Base de ejemplo | `ExampleTest`, `Unit/ExampleTest` | 2 | PASS |
| PWA | Verificación HTTP y estática (no hay pruebas automatizadas de PWA) | — | PASS manual |

Nota PWA: `manifest.webmanifest` es JSON válido (3 iconos, 3 atajos), `/sw.js` y `/offline.html` existen y responden 200, los iconos 192/512 y `apple-touch-icon` existen, el layout registra el service worker y muestra el banner de instalación. El service worker no cachea navegación (siempre red) y cae a `/offline.html` sin conexión.

Evidencia: `docs/FREEZE/evidencias/regresion-tests.txt`.

Utilidad adicional: `php tests/logmoth_agent_traces_check.php` → “Offline Logmoth trace check passed (87 assertions…)”. `composer validate` → válido.

## 6. Registro de errores y clasificación

| ID | Severidad | Descripción | Evidencia | Impacto | Acción recomendada |
|---|---|---|---|---|---|
| E-01 | **Alta (entorno local)** | La BD local tiene 5 migraciones pendientes (`add_pickup_detail_fields_to_pickups_table`, `add_all_carrier_accounts`, `add_printing_and_billing`, `add_zr_skydropx_carriers`, `add_validity_to_announcements_table`). Faltan `announcements.starts_at/ends_at`, `users.print_format/print_order_detail` y la tabla `billing_profiles`. | `php artisan migrate:status`; `PRAGMA table_info` | En local los anuncios vigentes no se muestran (el filtro sobre columna inexistente devuelve 0 filas), y crear anuncios con vigencia, impresión, facturación y recolección detallada fallaría contra esa BD. Las pruebas no lo detectan porque usan BD en memoria con todas las migraciones. No se pudo verificar el estado de la BD de producción. | Aplicar `php artisan migrate --force` (solo migraciones aditivas, ya revisadas) en local y confirmar en Hostinger con `php artisan migrate:status`. No se ejecutó durante el congelamiento por la restricción de no migrar. |
| E-02 | Media (operación) | El estado de migraciones de producción no es verificable desde este entorno. | Sin acceso a Hostinger. | Riesgo de deriva código/BD en producción. | Revisar `php artisan migrate:status` en Hostinger tras el siguiente deploy. |
| E-03 | Media (documentación) | `README.md` es el texto genérico de Laravel. | Lectura del archivo | Falta guía rápida en la raíz del repo. | Sustituir por README del proyecto usando `docs/Senvios-Documentacion.docx` como base (fuera del congelamiento). |
| E-04 | Baja | Controladores duplicados/legados: `QuoteController` vs `Quotes/QuoteController`; `ShipmentController` vs `Shipments/ShipmentController`. | Listado de `app/Http/Controllers` | Mantenimiento confuso; ambos cargan rutas o quedan sin uso. | Limpiar en `develop` con pruebas de regresión. |
| E-05 | Baja | Dependencia de CDNs externos para fuentes (Google Fonts), Font Awesome (cdnjs) y Lucide (unpkg). | `layouts/app.blade.php` | Sin internet o con CDN bloqueado se pierden iconos/tipografías; el PWA no cachea esos recursos. | Autohospedar recursos en una iteración futura. |
| E-06 | Baja | `public/build` está versionado en Git aunque `.gitignore` lo excluye para cambios nuevos. | `git ls-files public/build` | Los assets compilados pueden quedar desincronizados con el código fuente si no se recompila. | Mantener `npm run build` en cada cambio de estilos/JS y decidir política en `develop`. |
| E-07 | Baja | `storage/logs/laravel.log` tiene 34 errores históricos de diciembre 21 (login nulo, `Pickup` no encontrado, `$errors` indefinido), ya resueltos en el código actual. | `grep ERROR storage/logs/laravel.log` | Ruido en diagnóstico. | Rotar/limpiar logs locales; no afecta al congelamiento. |
| E-08 | Baja | `.env` local con `APP_DEBUG=true` y llaves de pasarela vacías en modo sandbox. | Variables del `.env` (sin valores) | Esperado en local; peligroso si se copia a producción. | En producción: `APP_DEBUG=false` y credenciales reales. |
| E-09 | Informativo | `preview-addresses-mobile.png` sin seguimiento en la raíz. | `git status` | Ninguno; se preservó sin incluir en Git. | Mantener fuera de Git o borrar cuando ya no se use. |
| E-10 | Informativo | `tests/logmoth_agent_traces_check.php` es un script manual, no una prueba PHPUnit. | Archivo en `tests/` | Se ejecuta aparte; pasa 87 aserciones. | Sin acción. |

Clasificación global: 0 errores **críticos/bloqueantes**; 1 **alto** limitado a la BD local (E-01); 2 **medios**; 6 **bajos/informativos**.

## 7. Commit, etiqueta y rama

- Commit de congelamiento: documentación (`docs/`), script de documentación, `.gitignore` con `/backups/` y este informe.
- Etiqueta anotada: `v0.5.0` sobre ese commit.
- Rama: `develop` creada desde `v0.5.0` para futuros desarrollos.
- `main` conserva la historia lineal y recibe el commit de congelamiento. El respaldo en `backups/` no se versiona.

## 8. Procedimiento de restauración y rollback

Documento: `docs/FREEZE/PROCEDIMIENTO-RESTAURACION-Y-ROLLBACK.md`.

## 9. Evidencias adjuntas

- `docs/FREEZE/evidencias/regresion-tests.txt` — salida de la suite completa.
- `docs/FREEZE/evidencias/rutas.txt` — `php artisan route:list --except-vendor`.
- `docs/FREEZE/evidencias/verificacion-restauracion.txt` — comprobaciones del entorno restaurado.
- `backups/freeze-v0.5.0-20261223/SHA256SUMS.txt` — huellas SHA-256 del respaldo (fuera de Git).
- `backups/freeze-v0.5.0-20261223/` — respaldo completo (fuera de Git).

## 10. Límites del congelamiento

- No se incorporaron funcionalidades ni se refactorizó código de aplicación.
- No se modificaron reglas de negocio ni se ejecutaron migraciones.
- No se tocó producción ni se desplegó.
- El estado de la BD de producción y las credenciales reales no se auditaron desde este equipo.
