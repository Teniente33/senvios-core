# SkydropX — Integración y pruebas en sandbox

SkydropX es un **carrier propio** dentro de Senvios. Tiene su propio driver
(`SkydropxDriver`), su cliente de API (`SkydropxService`) y su cuenta en
Admin › Carriers. No usa las tarifas locales de las demás paqueterías.

Referencia: especificación OpenAPI `Skydropx_api-1.json` (v1) y
<https://sb-pro.skydropx.com/es-MX/api-docs>.

## 1. Ambientes

| Ambiente | Panel de credenciales | URL base de la API |
| --- | --- | --- |
| Sandbox | <https://sb-pro.skydropx.com/merchant_stores/applications> (Conexiones › API) | `https://sb-pro.skydropx.com/api/v1` |
| Producción | <https://pro.skydropx.com/merchant_stores/applications> (Conexiones › API) | `https://api-pro.skydropx.com/api/v1` |

El ambiente se elige con `SKYDROPX_MODE` (`sandbox` por defecto,
`production` para envíos reales). `SKYDROPX_BASE_URL` permite sobrescribir la
URL base si se necesita.

## 2. Configuración

En el `.env`:

```env
SKYDROPX_MODE=sandbox
SKYDROPX_CLIENT_ID=tu_client_id
SKYDROPX_CLIENT_SECRET=tu_client_secret
# Opcionales
SKYDROPX_BASE_URL=
SKYDROPX_TIMEOUT=20
SKYDROPX_POLL_ATTEMPTS=6
SKYDROPX_POLL_DELAY_MS=700
SKYDROPX_CONSIGNMENT_NOTE=53102400
SKYDROPX_PACKAGE_TYPE=4G
SKYDROPX_TRACKING_CARRIER=skydropx
```

También se pueden guardar las credenciales por cuenta en **Admin › Carriers**:
selecciona `SkydropX` y en **API Key** captura
`client_id:client_secret` (o JSON `{"client_id":"…","client_secret":"…"}`).
Las variables del `.env` se usan si la cuenta no tiene API Key.

## 3. Flujo implementado

1. **Token:** `POST /api/v1/oauth/token` con `Content-Type: application/x-www-form-urlencoded` y los campos `grant_type=client_credentials`, `client_id` y `client_secret`.
   Se envía al host del ambiente: `https://sb-pro.skydropx.com/api/v1/oauth/token` (sandbox) o `https://api-pro.skydropx.com/api/v1/oauth/token` (producción).
   El token dura ~2 horas y se guarda en caché hasta 60 s antes de expirar;
   las demás llamadas lo envían como `Authorization: Bearer <token>`.
2. **Cotización:** `POST /api/v1/quotations` con `quotation.address_from`,
   `address_to` y `parcels`. Luego consulta `GET /api/v1/quotations/{id}`
   hasta que `is_completed` es `true` (reintentos con `SKYDROPX_POLL_ATTEMPTS`
   y `SKYDROPX_POLL_DELAY_MS`).
3. **Tarifas:** cada rate con `success` distinto de `false` y un importe > 0
   (`total` o `amount`) se devuelve como opción de Senvios, sea de FedEx, DHL,
   UPS, Estafeta, Paquete Express u otra paquetería disponible en la cuenta.
   - `carrier` = paquetería real del rate (por ejemplo `FedEx`, `DHL`, `UPS`,
     `Estafeta`, `Paquete Express`) y se usa su logo en la cotización.
   - `service` = `Paquetería Servicio (By Skydropx)`, por ejemplo
     `Paquete Express Second Day (By Skydropx)` o
     `DHL Express (By Skydropx)`. El texto se puede cambiar con
     `SKYDROPX_LABEL_SOURCE`.
   - Si una tarifa se cotiza desde una cuenta ZR Soluciones, el servicio lleva
     el sufijo `(By ZR Soluciones)`.
   - El `rate_id`, `quotation_id`, paquetería y origen se guardan en
     `metadata` de la opción y de la cotización.
4. **Envío:** al crear un envío en `/shipments` con un servicio cotizado por
   SkydropX, `ShipmentController::store` toma `skydropx_rate_id` y
   `skydropx_quotation_id` de la metadata de la cotización y llama a
   `POST /api/v1/shipments` con `rate_id`, direcciones, `consignment_note` y
   `package_type`. En sandbox envía `auto_advance=true` para que el rastreo
   avance solo (created → picked_up → in_transit → last_mile → delivered).
   Devuelve `tracking_number`, `label_url` y estado. El envío guarda el
   `tracking_number` de SkydropX, `provider_shipment_id`,
   `master_tracking_number`, `label_url` y `tracking_url`. Si SkydropX falla,
   no se crea el envío local ni se debita saldo y se muestra el error.
   Columnas nuevas: migración `2026_12_24_000003_add_skydropx_fields_to_shipments.php`.
5. **Rastreo:** `GET /api/v1/shipments/tracking?tracking_number=…&carrier_name=…`.

Notas de la API: las tarifas valen 24 horas, el límite es ~2 solicitudes por
segundo y los envíos internacionales requieren `products`, `hs_code` y
`customs_payment_payer` (no forma parte de la cotización nacional básica).

## 4. Probar en sandbox

1. Configura `SKYDROPX_MODE=sandbox` y las credenciales del panel sandbox.
2. Prueba solo el token:

```bash
php artisan skydropx:test
```

3. Prueba token + cotización de ejemplo (Cuernavaca → Monterrey, 2 kg):

```bash
php artisan skydropx:test --quote
```

4. Prueba desde la app: inicia sesión y cotiza en `/quotes/create`. Las
   opciones de SkydropX aparecen con la etiqueta `Sandbox` y el logo del
   carrier. La cotización guarda `metadata.skydropx_rate_id`.
5. Para crear un envío de prueba en sandbox con el `rate_id` obtenido:

```bash
php artisan tinker
```

```php
$service = new App\Services\Carriers\SkydropxService(
    App\Models\CarrierAccount::where('carrier', 'skydropx')->first()
);
$quotes = $service->quote([
    'origin_country' => 'MX', 'origin_zip' => '62000',
    'origin_state' => 'Morelos', 'origin_city' => 'Cuernavaca', 'origin_colony' => 'Centro',
    'destination_country' => 'MX', 'destination_zip' => '64000',
    'destination_state' => 'Nuevo León', 'destination_city' => 'Monterrey', 'destination_colony' => 'Monterrey Centro',
    'weight' => 2, 'length' => 20, 'width' => 15, 'height' => 10,
]);
$shipment = $service->createShipment([
    'rate_id' => $quotes[0]['rate_id'],
    'sender_name' => 'Remitente Prueba', 'sender_phone' => '7771234567', 'sender_email' => 'prueba@example.com',
    'sender_address' => 'Av. Álvaro Obregón 100', 'sender_colony' => 'Centro',
    'sender_city' => 'Cuernavaca', 'sender_state' => 'Morelos', 'sender_postal_code' => '62000', 'sender_country' => 'MX',
    'receiver_name' => 'Destinatario Prueba', 'receiver_phone' => '8111234567', 'receiver_email' => 'destino@example.com',
    'receiver_address' => 'Av. Constitución 200', 'receiver_colony' => 'Monterrey Centro',
    'receiver_city' => 'Monterrey', 'receiver_state' => 'Nuevo León', 'receiver_postal_code' => '64000', 'receiver_country' => 'MX',
]);
dump($shipment);
```

## 5. Pruebas automatizadas

`tests/Feature/SkydropxCarrierTest.php` usa `Http::fake` (no llama a la API
real) y cubre: cotización por `CarrierManager` en sandbox, token en caché,
persistencia de `metadata` en `/quotes/calculate`, ausencia de llamadas si no
hay credenciales, creación de envío con `auto_advance` y rastreo.

```bash
php artisan test --filter=SkydropxCarrierTest
```

## 6. Producción

- Cambia `SKYDROPX_MODE=production` y usa credenciales del panel de producción.
- `auto_advance` se ignora en producción (SkydropX lo documenta así).
- Las demás paqueterías no cambian: siguen usando sus drivers y tarifas
  actuales.
