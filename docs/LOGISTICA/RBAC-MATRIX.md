# Senvios Logística — Matriz RBAC (preparación)

Feature Flag: `SENVIOS_LOGISTICS` (default `false`). Módulo desactivado por defecto.

## Roles logísticos

- super_admin (existente, reutilizado)
- administrador_logistico
- supervisor_terminal
- agente_punto_venta
- operador_despacho
- almacenista
- repartidor (existente, reutilizado)
- auditor_logistico

## Permisos

`logistics.access`, `logistics.reception.view/create`, `logistics.guides.view/create/print`, `logistics.scan`, `logistics.manifests.view/create/receive`, `logistics.consolidation.view/manage`, `logistics.dispatch.view/manage`, `logistics.custody.view/transfer`, `logistics.warehouses.view/manage`, `logistics.terminals.view/manage`, `logistics.routes.view/manage`, `logistics.fleet.view/manage`, `logistics.lastmile.view/manage`, `logistics.incidents.view/manage`, `logistics.returns.view/manage`, `logistics.evidence.view/upload`, `logistics.reports.view/export`.

## Matriz resumida

- super_admin / administrador_logistico: todos los permisos.
- supervisor_terminal: operación de terminal, manifiestos, despacho, incidencias, reportes.
- agente_punto_venta: recepción, guías, escaneo, devoluciones, evidencias.
- operador_despacho: manifiestos, consolidación, despacho, custodia, rutas/flotilla, incidencias.
- almacenista: recepción, escaneo, almacenes, custodia, evidencias.
- repartidor: última milla, evidencias, incidencias, guías/manifiestos (vista).
- auditor_logistico: solo vistas y reportes (incluye export).

## Habilitación por organización

Tabla `organization_modules (organization, module, enabled)`. Superadmin gestiona en `/admin/logistica` (solo si flag activo).

## Aislamiento multi-tenant

Acceso requiere flag global + módulo habilitado para la organización del usuario (company) + permiso `logistics.access`. Superadmin omite habilitación por organización.

## Cambios realizados

- Config: `config/senvios.php` agrega `features.logistics`.
- Migración: `2026_12_27_000001_create_organization_modules_table.php`.
- Modelos/servicios: `OrganizationModule`, `LogisticsAccess`, `LogisticsPermissions`.
- Seeder: `LogisticsRolesAndPermissionsSeeder`.
- Middleware: `EnsureLogisticsEnabled` (alias `logistics`).
- Controladores/vistas: `LogisticsController`, `AdminLogisticsController`, vistas placeholder y admin.
- Rutas: `/logistica`, `/admin/logistica`.
- Sidebar y dashboard dinámicos según permisos y flag.
- Pruebas: `tests/Feature/LogisticsRbacTest.php`.

## Pruebas

`php artisan test`: 87 passed, 422 assertions. Incluye 10 pruebas de RBAC logístico.

## Rollback

1. Desactivar flag: `SENVIOS_LOGISTICS=false` en `.env`.
2. Revertir migración: `php artisan migrate:rollback --step=1` (elimina `organization_modules`).
3. Eliminar roles/permisos logísticos (opcional): borrar registros en `roles`, `permissions`, `role_has_permissions` con nombres `logistics.*` y roles nuevos.
4. Revertir código: `git revert` del commit en la rama `feature/logistica-rbac` o eliminar la rama.

No se modificaron funcionalidades comerciales ni financieras. No se fusionó ni desplegó a producción.