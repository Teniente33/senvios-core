# Motor Universal de Integración de Paqueterías

## Componentes

| Componente | Archivo | Responsabilidad |
| --- | --- | --- |
| Contrato | `app/Services/Carriers/Contracts/CarrierAdapterInterface.php` | Interfaz común: cotización, cobertura, guía, cancelación, rastreo, recolección, comprobante de entrega, prueba de conexión y webhooks. |
| DTOs | `app/Services/Carriers/DTOs/*` | Solicitudes y respuestas normalizadas (`QuoteRequestDTO`, `LabelResultDTO`, `TrackingEventDTO`, etc.). |
| Base de adaptadores | `app/Services/Carriers/Adapters/AbstractAdapter.php` | Capacidades máximas, errores de capacidad no soportada, prueba de conexión base, firma HMAC y parseo genérico de webhooks. |
| Adaptador de tarifa | `app/Services/Carriers/Adapters/TariffProviderAdapter.php` | Reutiliza `TariffDriver`/`TariffCatalog`. Cobertura por perfil de tarifa; guía y cancelación locales en `ground` y `own_logistics`. |
| Adaptador SkydropX | `app/Services/Carriers/Adapters/SkydropxAdapter.php` | Agregador real: cotización, guía, rastreo y prueba de conexión vía `SkydropxService`. |
| Adaptadores por proveedor | `app/Services/Carriers/Adapters/*Adapter.php` | Una clase por proveedor del catálogo (DHL, FedEx, UPS, Estafeta, Pullman, Senvios, Lalamove, etc.). |
| Factory | `app/Services/Carriers/Engine/AdapterFactory.php` | Resuelve adaptador por cuenta, lee `config/carriers.php`, aplica overrides de BD y permite `register()` en ejecución. |
| Motor | `app/Services/Carriers/Engine/CarrierIntegrationEngine.php` | Cotizaciones simultáneas, selección, caché, reintentos, idempotencia, errores, conexión y webhooks. |
| Normalizador | `app/Services/Carriers/QuoteResponseNormalizer.php` | Precios, eventos y estados (usa `LogisticsStatus`). |
| Webhooks | `CarrierWebhookController`, `ProcessCarrierWebhook`, `CarrierWebhookEvent` | Firma HMAC, registro único por proveedor+evento, cola con reintentos y aplicación idempotente al envío. |
| Idempotencia | `CarrierOperation` | Clave única por proveedor+operación+clave; devuelve la respuesta previa si ya tuvo éxito. |
| Errores | `CarrierErrorLog` | Bitácora por cuenta, proveedor y operación. |

## Patrones

- **Adapter**: cada proveedor implementa `CarrierAdapterInterface`. El motor no conoce detalles de API.
- **Strategy**: las capacidades y el cálculo de cada proveedor se resuelven en su adaptador; `TariffProviderAdapter` usa el catálogo de tarifas como estrategia de precio.
- **Factory**: `AdapterFactory` crea el adaptador desde `config/carriers.php`. Un proveedor nuevo se agrega creando su clase y registrándola en configuración; no se toca el núcleo.

## Categorías de proveedores

- `aggregator`: SkydropX.
- `direct`: DHL, FedEx, UPS, Estafeta, Paquete Express, 99 minutos, J&T, Carssa, ampm, Lalamove.
- `ground`: Pullman, Tres Guerras, Afimex, Coordi, Estrella Blanca, Yaslan, Sandex, Punto Post, ZR Soluciones.
- `own_logistics`: Senvios.

## Flujo de cotización

1. `CarrierManager::quote()` detecta `carriers.engine.enabled`.
2. El motor obtiene cuentas activas ordenadas por `priority`, filtra proveedores habilitados y con adaptador.
3. Para cada cuenta verifica la capacidad `quote`, aplica caché por cuenta/ambiente/versión/payload y ejecuta con reintentos.
4. Un fallo se registra en `carrier_error_logs` y en `errors()`, sin cancelar los demás proveedores.
5. Los resultados se normalizan y ordenan por precio. El flujo de `Quote` y el monedero no cambian.

La selección de proveedor se hace con `options['provider']` o `options['carrier_account_id']`; también por `CarrierIntegrationEngine::findAccount()`.

## Seguridad y operación

- Credenciales: se mantienen cifradas con los casts `encrypted` de `CarrierAccount`; el nuevo `environment` por cuenta es `sandbox` o `production`.
- Interruptores por defecto (apagados): `CARRIER_ENGINE_ENABLED=false`, `CARRIER_WEBHOOKS_ENABLED=false`.
- Webhooks: `POST /webhooks/carriers/{provider}`, firma `X-Carrier-Signature: sha256=<hmac>` con `CARRIER_WEBHOOK_SECRET`, sin CSRF, evento único y job en cola con 3 intentos y backoff 10/30/60 s.
- Reintentos: `CARRIER_RETRY_TIMES` (3) y `CARRIER_RETRY_DELAY_MS` (250) solo para HTTP 5xx, 429, timeout o error de red.
- Caché de cotización: `CARRIER_QUOTE_CACHE_TTL` (300 s; 0 desactiva).
- Superadmin (`role:super_admin`): `/admin/carriers` agrega prioridad, ambiente y prueba de conexión por cuenta; `/admin/carriers/proveedores` administra interruptor, prioridad y capacidades por proveedor.

## Variables de entorno

```env
CARRIER_ENGINE_ENABLED=false
CARRIER_QUOTE_CACHE_TTL=300
CARRIER_RETRY_TIMES=3
CARRIER_RETRY_DELAY_MS=250
CARRIER_WEBHOOKS_ENABLED=false
CARRIER_WEBHOOK_SECRET=
CARRIER_QUEUE_CONNECTION=
```

## Activación segura

1. Correr migraciones y pruebas (`php artisan test --filter=CarrierEngineTest`).
2. Validar credenciales con el botón **Probar conexión** en `/admin/carriers`.
3. Activar el proveedor en `/admin/carriers/proveedores`.
4. Poner `CARRIER_ENGINE_ENABLED=true` y limpiar caché de configuración.
5. Activar webhooks solo después de confirmar el formato real del proveedor y su secreto.

## Pruebas

`tests/Feature/CarrierEngineTest.php` cubre: motor apagado por defecto, factory y capacidades, cotización multi-proveedor, orden por precio, aislamiento y bitácora de errores, caché, cobertura, selección, idempotencia, reintentos, rastreo normalizado, webhooks con y sin firma, administración de proveedores y prueba de conexión, y alta de un proveedor nuevo por registro.

## Agregar un proveedor nuevo sin tocar el núcleo

1. Crear `app/Services/Carriers/Adapters/MiProveedorAdapter.php`:

```php
class MiProveedorAdapter extends AbstractAdapter
{
    public function providerKey(): string { return 'mi_proveedor'; }

    public function capabilities(): array
    {
        return $this->resolveCapabilities([
            CarrierAdapterInterface::CAP_QUOTE,
            CarrierAdapterInterface::CAP_TEST,
        ]);
    }

    public function quote(QuoteRequestDTO $request): array { /* llamadas reales */ }
    public function testConnection(): ConnectionResultDTO { /* ping real */ }
}
```

2. Registrar en `config/carriers.php`:

```php
'mi_proveedor' => [
    'name' => 'Mi Proveedor',
    'category' => 'direct',
    'adapter' => MiProveedorAdapter::class,
    'enabled' => false, // se habilita tras validar
    'priority' => 100,
],
```

3. Agregar la paquetería al catálogo de `CarrierAccount` solo si necesita logo o campos de credenciales.

No se modifican `CarrierManager`, `CarrierIntegrationEngine` ni `AdapterFactory`.
