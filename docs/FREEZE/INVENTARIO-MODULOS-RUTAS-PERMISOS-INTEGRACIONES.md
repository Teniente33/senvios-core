# Inventario técnico congelado — Senvios v0.5.0

Base: commit `b38517e` + commit de congelamiento. Listado completo de rutas en `evidencias/rutas.txt` (124 rutas).

## Módulos y rutas

| Módulo | Rutas principales | Controlador / vista |
|---|---|---|
| Bienvenida | `GET /` | `welcome.blade.php` |
| Autenticación | `/login`, `/register`, `/forgot-password`, `/reset-password/{token}`, `/verify-email*`, `/confirm-password`, `/password`, `/logout` | `Auth/*` (Breeze) |
| Inicio | `GET /dashboard` | Closure en `routes/web.php`, `dashboard.blade.php` |
| Estadísticas | `GET /estadisticas` | `StatsController@index` |
| Cotizar | `GET /quotes/create`, `POST /quotes/calculate` | `QuoteController@create`, `ShipmentQuoteController@calculate` |
| APIs internas | `GET /api/postal-code`, `/api/hs-codes`, `/api/sat-clave-prodserv` | `PostalCodeController`, `HsCodeController`, `SatClaveProdServController` |
| Envíos | `GET/POST /shipments`, `/shipments/create`, `/shipments/{shipment}`, `/shipments/export`, `/shipments/{id}/commercial-invoice`, `/shipments/{id}/carta-porte` | `ShipmentController`, `ShipmentDocumentController` |
| Rastreo | `GET /tracking`, `POST /tracking/search` | `ShipmentTrackingController` |
| Recolecciones | `GET /wallet/recolecciones`, `/wallet/recolecciones/export`, `POST /wallet/pickups`, `DELETE /wallet/pickups/{pickup}`, `GET /recoleccion` | `WalletController@pickups`, `PickupController` |
| Incidencias | `GET /incidencias`, `POST /incidencias` | `IncidentController` |
| Wallet | `GET /wallet`, `POST /wallet/recharges`, `GET /wallet/recharges/{recharge}`, `GET .../status`, `POST .../simulate` | `WalletController`, `WalletRechargeController` |
| Cargos extras | `GET /wallet/cargos-extras`, `POST /wallet/extra-charges`, `DELETE /wallet/extra-charges/{charge}` | `WalletController@extraCharges`, `ExtraChargeController` |
| Facturación | `GET/POST /wallet/facturacion` | `BillingController` |
| Integraciones | `GET /wallet/integraciones`, `POST /wallet/integrations`, `DELETE /wallet/integrations/{integration}` | `WalletController@integrations`, `StoreIntegrationController` |
| Reportes | `GET /wallet/reportes`, `/wallet/reports/{shipments,recharges,transactions,extra-charges,pickups,incidents}`, `/wallet/reports/export/{type}/{format}` | `ReportController` |
| Avisos | `GET /wallet/avisos` | `WalletController@notices` |
| Cotizaciones (historial) | `GET /quotes`, `GET /quotes/export` | `QuoteController@index/export` |
| Panel admin | `GET /admin` | `dashboards/admin.blade.php` |
| Paqueterías y APIs | `GET/POST /admin/carriers`, `PUT/PATCH /admin/carriers/{id}`, `POST /admin/carriers/{id}/toggle`, `DELETE /admin/carriers/{id}` | `AdminCarrierController` |
| Anuncios de Inicio | `GET/POST /admin/anuncios`, `POST /admin/anuncios/{id}/toggle`, `DELETE /admin/anuncios/{id}` | `AdminAnnouncementController` |
| Recargas y saldos | `GET /admin/wallet`, `POST /admin/wallet/recharges/{id}/confirm`, `POST /admin/wallet/credit` | `AdminWalletController` |
| Cuenta | `/cuenta`, `/cuenta/perfil`, `/cuenta/seguridad`, `/cuenta/direcciones*`, `/cuenta/notificaciones`, `/cuenta/impresion`, `/cuenta/equipo*`, `/cuenta/marca` | `AccountController`, `ProfileController`, `TeamController`, `BrandController` |
| Webhooks | `POST /webhooks/stp`, `/webhooks/paypal`, `/webhooks/mercadopago` | `StpWebhookController`, `PayPalWebhookController`, `MercadoPagoWebhookController` |

## Permisos y middleware

| Grupo | Middleware | Alcance |
|---|---|---|
| Público | ninguno | `/`, login, registro, recuperación, webhooks |
| Autenticado verificado | `auth`, `verified` | `/dashboard`, `/estadisticas` |
| Autenticado | `auth` | envíos, cotizaciones, rastreo, incidencias, wallet, cuenta, perfil |
| Administrador | `auth`, `role:super_admin` | `/admin*` (panel, carriers, anuncios, recargas y saldos) |

Roles (`RolesAndUsersSeeder`): `super_admin`, `admin_empresa`, `sucursal_admin`, `operador`, `cajero`, `cliente`, `repartidor`, `partner`. En la vista, `super_admin` ve el bloque **Administrador** y el enlace **Carriers**; el resto no.

## Integraciones

| Integración | Uso | Configuración (variables, sin valores) |
|---|---|---|
| STP | Recargas SPEI y CoDi, webhook con firma | `STP_*` (`STP_MODE=sandbox` local) |
| PayPal | Recargas y captura al retorno, webhook | `PAYPAL_*` |
| Mercado Pago | OXXO Pay, tarjeta y webhook | `MERCADOPAGO_*` |
| Catálogo de paqueterías | 21 paqueterías; 6 piden verificación de seguridad (Paquete Express, Estafeta, J&T, Carssa, ampm, UPS) | `CarrierAccount::CARRIERS` |
| Código postal / HS / SAT | Consultas internas para cotizar y aduanas | `PostalCodeController`, `HsCodeController`, `SatClaveProdServController` |
| Tiendas en línea | Integraciones por usuario | `StoreIntegration` |
| LogmothTracer | Trazas de `fx.usd_mxn.fetch` | `routes/api.php`, script `tests/logmoth_agent_traces_check.php` |
| PWA | Manifest, Service Worker `senvios-v3`, offline, iconos, banner | `public/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, `public/icons/` |

## Datos del entorno local auditado

- Modelos: 18 (User, Wallet, WalletRecharge, WalletTransaction, Shipment, ShipmentEvent, Quote, CarrierAccount, Announcement, Pickup, Incident, ExtraCharge, StoreIntegration, BillingProfile, UserAddress, TeamMember, Brand, UserPackage).
- Tablas con datos demo: 5 usuarios, 5 envíos, 1 wallet, 2 anuncios, 8 roles, 0 cotizaciones, 0 carriers.
- Migraciones: 32 aplicadas, 5 pendientes (ver E-01 del informe).
- Base: SQLite local (`database/database.sqlite`).
