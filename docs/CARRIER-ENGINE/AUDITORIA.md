# Auditoría previa: paqueterías en Senvios

Fecha: 2026-12-25. Base: commit `5b955e4` (rama `develop`).

## Respaldos

Copia previa en `backups/carrier-engine-20261225/`:

- `codigo/Carriers/` (servicios, contratos, drivers y DTOs existentes).
- `codigo/CarrierAccount.php`, `AdminCarrierController.php`, `ShipmentController.php`, `ShipmentQuoteController.php`.
- `codigo/carriers.blade.php` (vista de administración).
- `GIT_HEAD.txt` con el commit base y `MANIFEST.txt` con la lista de archivos.

## Inventario encontrado

| Pieza | Ubicación | Estado |
| --- | --- | --- |
| `CarrierAccount` | `app/Models/CarrierAccount.php` | Catálogo de 21 paqueterías, credenciales cifradas (`api_key`, `credentials`), `is_active`. |
| `CarrierInterface` | `app/Services/Carriers/Contracts` | Solo `quote`, `createShipment`, `track`. |
| `CarrierManager` | `app/Services/Carriers/CarrierManager.php` | Recorre cuentas activas; elige driver con `if` fijo (`skydropx` o `TariffDriver`). |
| `SkydropxService` / `SkydropxDriver` | `app/Services/Carriers` | API real SkydropX con OAuth, sandbox/producción, cotización, envío y rastreo. Token en caché. |
| `TariffDriver` / `TariffCatalog` | `app/Services/Carriers` | Motor de precios actual (peso facturable, nacional/internacional, tipo de paquete). |
| Drivers DHL/FedEx/UPS/ZR | `app/Services/Carriers/Drivers` | Legado con precios fijos, sin uso en `CarrierManager`. |
| `QuoteResponseNormalizer` | `app/Services/Carriers` | Archivo vacío. |
| `ShipmentController` | `app/Http/Controllers` | Crea envíos SkydropX directo con `SkydropxService`; el resto genera guía local `SNV...`. |
| `ShipmentQuoteController` | `app/Http/Controllers` | Llama a `CarrierManager`, guarda `Quote` y devuelve errores de paqueterías. |
| Superadmin carriers | `AdminCarrierController` + `admin/carriers.blade.php` | Alta, edición, activar/desactivar, eliminar cuentas. Sin prioridad, ambiente ni prueba de conexión. |
| Monedero | `WalletService` / `ShipmentController` | Débito al crear el envío. No se modificó. |
| Roles/permisos | Spatie (`role:super_admin`) | Se conserva en rutas de administración. |
| Pruebas | `CarrierAccountTest`, `SkydropxCarrierTest`, `CoreFlowTest` | Cubren cotización y flujo SkydropX. |

## Hallazgos

1. El contrato de paqueterías solo cubre 3 operaciones. Faltan cobertura, cancelación, recolecciones y comprobante de entrega.
2. El factory está acoplado en `CarrierManager::driverFor` con condicionales por proveedor.
3. No existe selección de proveedor, idempotencia, reintentos, webhooks de paquetería ni bitácora de errores.
4. Las credenciales ya estaban cifradas con el cast `encrypted`; se reutiliza.
5. `QuoteResponseNormalizer` estaba vacío; ya existe `LogisticsStatus` para normalizar estados.
6. SkydropX decidía sandbox/producción solo por configuración global; no por cuenta.
7. No hay endpoints reales implementados para cancelación, recolección ni comprobante de entrega de otros proveedores. No se inventaron.

## Decisiones de diseño

- El motor nuevo vive en `app/Services/Carriers/{Contracts,DTOs,Adapters,Engine}`.
- `CarrierManager` delega en el motor solo cuando `CARRIER_ENGINE_ENABLED=true`. Por defecto está apagado y el flujo actual no cambia.
- Los adaptadores sin API implementada declaran solo las capacidades reales; el resto lanza `CapabilityNotSupportedException`.
- Los proveedores basados en tarifa reutilizan `TariffDriver`/`TariffCatalog` (no se duplica el motor de precios).
- Los webhooks quedan apagados por defecto (`CARRIER_WEBHOOKS_ENABLED=false`).
