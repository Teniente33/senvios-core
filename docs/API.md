# API Senvios · Documentación general

Referencia completa de la API pública de Senvios (v1) para integradores como Migratio.

- Base URL: `https://TU-DOMINIO/api/v1`
- Formato: JSON (`Content-Type: application/json`, `Accept: application/json`)
- Fechas: ISO 8601 (`2026-12-31T12:10:00-06:00`)
- Montos: MXN, número decimal (`185.50`)

---

## 1. Autenticación

Cada usuario de Senvios tiene una API key. Se genera en **Cuenta → Seguridad** (`POST /cuenta/api-token`) y se muestra una sola vez.

Envía la API key en una de estas dos formas:

```http
Authorization: Bearer snv_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

```http
X-API-Key: snv_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

La API key identifica al usuario dueño de la cartera. Todas las cotizaciones, envíos y cobros quedan a su nombre y se cobran a su saldo.

Si la API key falta o es inválida:

```json
{ "ok": false, "error": "Falta la API key. Envía Authorization: Bearer <token> o X-API-Key." }
```

| Código | Cuándo |
|---|---|
| 400 | Petición mal formada |
| 401 | API key ausente o inválida |
| 402 | Saldo insuficiente al crear un envío (`required`, `available`) |
| 403 | El recurso pertenece a otro usuario |
| 404 | No existe el envío, la guía, la cotización o el código postal |
| 409 | Conflicto: `Idempotency-Key` repetida o etiqueta de paquetería aún no disponible |
| 422 | Datos inválidos (`errors` por campo) |
| 429 | Límite de peticiones excedido |
| 502 | Falla una paquetería externa (SkydropX) |

Formato de error:

```json
{
  "ok": false,
  "error": "Los datos no son válidos.",
  "errors": { "weight": ["El campo weight es obligatorio."] }
}
```

---

## 2. Convenciones

### Respuestas

- Éxito: `ok: true` más los campos del recurso.
- Error: `ok: false`, `error` (mensaje legible) y `errors` (mapa campo → mensajes) cuando es validación.
- Los PDF se devuelven con `Content-Type: application/pdf`.

### Idempotencia

`POST /shipments` y `POST /pickups` aceptan el encabezado `Idempotency-Key: <UUID>`.
Si la misma clave llega dos veces para el mismo usuario, la API responde `409` con el recurso ya creado:

```json
{
  "ok": false,
  "error": "Ya existe un envío creado con esta Idempotency-Key.",
  "resource": { "type": "shipment", "id": 321, "tracking_number": "SNV8H2K9Q1A" }
}
```

La clave se guarda 24 horas.

### Límite de peticiones

60 peticiones por minuto por API key. Al excederlo la API responde `429`.

### Propiedad de recursos

Cada API key solo ve y opera sus propios recursos. Si el recurso existe pero es de otro usuario, responde `403`.

### Estados normalizados

Catálogo (`App\Support\LogisticsStatus`):

| Normalizado | Etiqueta |
|---|---|
| `created` | Guía generada |
| `pickup_scheduled` | Recolección programada |
| `picked_up` | Recolectado |
| `in_transit` | En tránsito |
| `out_for_delivery` | En reparto |
| `delivered` | Entregado |
| `exception` | Incidencia |
| `delivery_failed` | Entrega no realizada |
| `returned` | Devuelto |
| `cancelled` | Cancelado |
| `unknown` | Estado no disponible |

---

## 3. Resumen de endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/me` | Usuario, saldo y límites |
| GET | `/postal-codes/{cp}` | Código postal: ciudad, estado y colonias |
| POST | `/quotes` | Cotizar servicios |
| GET | `/quotes/{quote_number}` | Consultar cotización guardada |
| POST | `/shipments` | Crear envío desde una cotización |
| GET | `/shipments` | Listar envíos con filtros y paginación |
| GET | `/shipments/{tracking}` | Detalle del envío (eventos opcionales) |
| GET | `/tracking/{tracking}` | Rastreo con eventos |
| GET | `/shipments/{tracking}/label` | Etiqueta (URL o PDF 4x6) |
| GET | `/shipments/{tracking}/guia` | Guía de envío (PDF) |
| GET | `/shipments/{tracking}/ticket-envio` | Datos del ticket y URL firmada del PDF |
| GET | `/shipments/{tracking}/ticket-envio/pdf` | PDF del ticket de envío |
| POST | `/pickups` | Programar recolección |

`{tracking}` acepta el número de guía (por ejemplo `SNV8H2K9Q1A`) o el id numérico del envío.

---

## 4. Endpoints

### 4.1 `GET /me`

```bash
curl -H "Authorization: Bearer $API_KEY" https://TU-DOMINIO/api/v1/me
```

Respuesta 200:

```json
{
  "ok": true,
  "user": { "id": 12, "name": "Operador Migratio", "email": "ops@migratio.mx", "company": "Migratio" },
  "wallet": { "balance": 1500.00, "currency": "MXN" },
  "limits": { "requests_per_minute": 60 }
}
```

---

### 4.2 `GET /postal-codes/{cp}`

Parámetro opcional: `?country=MX` (ISO de 2 letras, por omisión `MX`).

```bash
curl -H "X-API-Key: $API_KEY" https://TU-DOMINIO/api/v1/postal-codes/62000
```

Respuesta 200:

```json
{
  "ok": true,
  "postal_code": "62000",
  "country": "MX",
  "city": "Cuernavaca",
  "municipality": "Cuernavaca",
  "state": "Morelos",
  "colonies": ["Centro", "Las Palmas", "Vista Hermosa"],
  "source": "sepomex"
}
```

`404` si el código postal no existe.

---

### 4.3 `POST /quotes`

Body:

```json
{
  "shipment_type": "nacional",
  "origin_country": "MX",
  "origin_zip": "62000",
  "destination_country": "MX",
  "destination_zip": "77001",
  "weight": 3.5,
  "length": 30,
  "width": 20,
  "height": 15,
  "declared_value": 800,
  "package_type": "Paquete",
  "delivery_type": "domicilio"
}
```

Campos:

- `shipment_type`: `nacional` | `internacional`.
- `origin_country`, `destination_country`: ISO de 2 letras. Nacional exige el mismo país; internacional, países distintos.
- `origin_zip`, `destination_zip`: código postal.
- `weight`: kg, 0.1 a 500.
- `length`, `width`, `height`: cm, opcionales.
- `declared_value`: opcional.
- `delivery_type`: `domicilio` | `sucursal`, opcional.
- `package_type`: opcional.
- `total_weight`, `total_declared_value`: opcionales; si llegan, sustituyen a `weight` y `declared_value`.

Respuesta 200:

```json
{
  "ok": true,
  "quote_number": "QT-20261231-AB12C",
  "results": [
    {
      "carrier": "Senvios",
      "service": "Terrestre 48h",
      "mode": "Terrestre",
      "eta": "48 horas",
      "eta_hours": 48,
      "sla": "2 días",
      "price": 185.50,
      "currency": "MXN",
      "badge": "Mejor precio",
      "badgeType": "best",
      "logoClass": "logo-senvios",
      "metadata": {}
    }
  ],
  "errors": {}
}
```

Notas:

- `quote_number` es el folio que se envía al crear el envío. Se guarda la cotización con el servicio más barato como referencia.
- `errors` trae fallas por paquetería (por ejemplo, SkydropX sin cobertura).
- Los servicios de SkydropX traen `metadata.quote_source = "skydropx"`, `metadata.skydropx_rate_id` y `metadata.skydropx_quotation_id`. Esos datos alimentan la creación del envío.

---

### 4.4 `GET /quotes/{quote_number}`

Devuelve la cotización guardada del usuario dueño de la API key.

Respuesta 200:

```json
{
  "ok": true,
  "quote_number": "QT-20261231-AB12C",
  "origin_postal_code": "62000",
  "destination_postal_code": "77001",
  "weight": 3.5,
  "length": 30,
  "width": 20,
  "height": 15,
  "total": 185.50,
  "carrier": "Senvios",
  "status": "calculated",
  "results": [],
  "created_at": "2026-12-31T12:00:00-06:00"
}
```

`404` si no existe; `403` si es de otro usuario.

---

### 4.5 `POST /shipments`

Acepta `Idempotency-Key` (opcional).

Body: los campos del formulario web más `quote_number`, `service_carrier` y `service_name`.

```json
{
  "quote_number": "QT-20261231-AB12C",
  "service_carrier": "Senvios",
  "service_name": "Terrestre 48h",
  "shipment_type": "nacional",
  "sender_name": "Juan Pérez",
  "sender_phone": "5512345678",
  "sender_email": "juan@empresa.mx",
  "sender_address": "Av. Reforma 100",
  "sender_colony": "Centro",
  "sender_city": "Cuauhtémoc",
  "sender_state": "CDMX",
  "sender_postal_code": "06000",
  "sender_country": "MX",
  "receiver_name": "Ana López",
  "receiver_phone": "3398765432",
  "receiver_address": "Av. Vallarta 2000",
  "receiver_colony": "Americana",
  "receiver_city": "Guadalajara",
  "receiver_state": "Jalisco",
  "receiver_postal_code": "44160",
  "receiver_country": "MX",
  "receiver_delivery_type": "domicilio",
  "package_type": "Paquete",
  "package_content": "Ropa",
  "weight": 3.5,
  "length": 30,
  "width": 20,
  "height": 15,
  "declared_value": 800,
  "insured": false
}
```

Validaciones clave:

- `quote_number`, `service_carrier`, `service_name`, `sender_name`, `receiver_name` y `weight` son obligatorios.
- `package_content` y `hs_code` son obligatorios si `shipment_type = internacional`.
- `quote_number` debe existir, ser del usuario y estar en estado `calculated`.
- `service_carrier` + `service_name` deben existir en las opciones de esa cotización.
- El precio sale de la opción elegida y se cobra al saldo del usuario. Si no alcanza, responde `402` con `required` y `available`.
- Si el servicio es de SkydropX, primero se crea el envío en SkydropX. Si falla, responde `502` y no se crea ni se cobra nada.

Respuesta 201:

```json
{
  "ok": true,
  "shipment": {
    "id": 321,
    "tracking_number": "SNV8H2K9Q1A",
    "status": "pending",
    "normalized_status": "created",
    "service_name": "Senvios - Terrestre 48h",
    "service_price": 185.50,
    "label_url": null,
    "tracking_url": null,
    "created_at": "2026-12-31T12:10:00-06:00"
  },
  "documents": {
    "label": "/api/v1/shipments/SNV8H2K9Q1A/label",
    "guia": "/api/v1/shipments/SNV8H2K9Q1A/guia",
    "ticket_envio": "/api/v1/shipments/SNV8H2K9Q1A/ticket-envio"
  }
}
```

Notas:

- Para Senvios/Pullman la etiqueta 4x6 es un PDF propio (`label`).
- Para SkydropX, `label_url` puede llegar después de crear el envío. `GET .../label` la consulta en ese momento.
- Para envíos de SkydropX, `tracking_number` puede ser el de la paquetería externa.

---

### 4.6 `GET /shipments`

Parámetros: `status`, `search` (guía, remitente o destinatario), `date_from`, `date_to`, `page`, `per_page` (10, 25, 50, 100; por omisión 25).

Respuesta 200:

```json
{
  "ok": true,
  "data": [
    {
      "id": 321,
      "tracking_number": "SNV8H2K9Q1A",
      "status": "in_transit",
      "normalized_status": "in_transit",
      "service_name": "Senvios - Terrestre 48h",
      "service_price": 185.50,
      "sender_name": "Juan Pérez",
      "receiver_name": "Ana López",
      "created_at": "2026-12-31T12:10:00-06:00"
    }
  ],
  "meta": { "page": 1, "per_page": 25, "total": 1 },
  "links": { "next": null, "prev": null }
}
```

---

### 4.7 `GET /shipments/{tracking}`

Acepta número de guía o id numérico. Con `?include=events` agrega los eventos del envío.

Respuesta 200:

```json
{
  "ok": true,
  "shipment": {
    "id": 321,
    "tracking_number": "SNV8H2K9Q1A",
    "status": "in_transit",
    "normalized_status": "in_transit",
    "status_label": "En tránsito",
    "service_name": "Senvios - Terrestre 48h",
    "service_price": 185.50,
    "sender_name": "Juan Pérez",
    "sender_company": null,
    "sender_phone": "5512345678",
    "sender_email": "juan@empresa.mx",
    "sender_address": "Av. Reforma 100",
    "sender_colony": "Centro",
    "sender_city": "Cuauhtémoc",
    "sender_state": "CDMX",
    "sender_postal_code": "06000",
    "sender_country": "MX",
    "receiver_name": "Ana López",
    "receiver_company": null,
    "receiver_phone": "3398765432",
    "receiver_email": null,
    "receiver_address": "Av. Vallarta 2000",
    "receiver_colony": "Americana",
    "receiver_city": "Guadalajara",
    "receiver_state": "Jalisco",
    "receiver_postal_code": "44160",
    "receiver_country": "MX",
    "receiver_delivery_type": "domicilio",
    "package_type": "Paquete",
    "package_content": "Ropa",
    "weight": 3.5,
    "length": 30,
    "width": 20,
    "height": 15,
    "declared_value": 800,
    "insured": false,
    "provider_shipment_id": null,
    "master_tracking_number": null,
    "label_url": null,
    "tracking_url": null,
    "last_synced_at": null,
    "created_at": "2026-12-31T12:10:00-06:00"
  },
  "events": []
}
```

Con `?include=events`, `events` trae el mismo formato que `GET /tracking/{tracking}`.

---

### 4.8 `GET /tracking/{tracking}`

Mismo formato que el rastreo web actual. Eventos del más reciente al más antiguo.

Respuesta 200:

```json
{
  "ok": true,
  "shipment": {
    "tracking_number": "SNV8H2K9Q1A",
    "status": "in_transit",
    "normalized_status": "in_transit",
    "status_label": "En tránsito",
    "service_name": "Senvios - Terrestre 48h",
    "service_price": 185.50,
    "sender_city": "Cuauhtémoc",
    "sender_state": "CDMX",
    "receiver_city": "Guadalajara",
    "receiver_state": "Jalisco",
    "created_at": "2026-12-31 12:10:00",
    "last_synced_at": "2026-12-31 18:00:00"
  },
  "events": [
    {
      "status": "in_transit",
      "normalized_status": "in_transit",
      "status_label": "En tránsito",
      "description": "Salida de oficina origen",
      "original_description": null,
      "location": "Querétaro",
      "city": "Querétaro",
      "province": "Querétaro",
      "country": "MX",
      "logistics_center": null,
      "source": "carrier",
      "event_date": "2026-12-31 17:30:00"
    }
  ]
}
```

`404` si la guía no existe; `403` si es de otro usuario.

---

### 4.9 Documentos

#### `GET /shipments/{tracking}/label`

- Si el envío tiene `label_url` (SkydropX), responde JSON:

```json
{ "ok": true, "url": "https://labels.example/guia.pdf" }
```

- Si es Senvios/Pullman, devuelve el PDF de la etiqueta 4x6 (`application/pdf`).
- Para SkydropX sin etiqueta guardada, la consulta en ese momento y responde `{ "ok": true, "url": "..." }`.
- Si la etiqueta aún no está lista o SkydropX falla, responde `409` con mensaje para reintentar en unos minutos.
- `404` si el envío no usa etiqueta propia ni SkydropX.

#### `GET /shipments/{tracking}/guia`

PDF de la guía de envío (2 páginas). Acepta `?download=1` para descargar en vez de mostrar.

#### `GET /shipments/{tracking}/ticket-envio`

Respuesta 200:

```json
{
  "ok": true,
  "shipment": {
    "id": 321,
    "tracking_number": "SNV8H2K9Q1A",
    "service_name": "Senvios - Terrestre 48h",
    "status": "in_transit",
    "created_at": "2026-12-31T12:10:00-06:00"
  },
  "ticket": {
    "filename": "ticket_envio_SNV8H2K9Q1A.pdf",
    "mime": "application/pdf",
    "url": "https://TU-DOMINIO/api/v1/ticket-envio/321/pdf?expires=...&signature=...",
    "expires_at": "2027-01-07T12:10:00-06:00"
  }
}
```

- `?format=pdf` devuelve el PDF directo.
- La `url` es firmada y vence en 7 días; no requiere API key.

#### `GET /shipments/{tracking}/ticket-envio/pdf`

PDF del ticket de envío (datos del envío, sin montos).

---

### 4.10 `POST /pickups`

Acepta `Idempotency-Key` (opcional).

Body:

```json
{
  "tracking_number": "SNV8H2K9Q1A",
  "scheduled_date": "2027-01-02",
  "preferred_time": "09:00",
  "time_to": "13:00",
  "street": "Av. Reforma",
  "number": "100",
  "postal_code": "06000",
  "colony": "Centro",
  "city": "Cuauhtémoc",
  "state": "CDMX",
  "contact_name": "Juan Pérez",
  "contact_phone": "5512345678",
  "multiple_packages": false,
  "packages": 1,
  "weight": 3.5,
  "references": "Portón azul"
}
```

- Se identifica el envío con `tracking_number` o con `shipment_id`. Debes enviar uno de los dos.
- `scheduled_date` debe ser hoy o una fecha futura.
- `multiple_packages = true` exige `packages >= 2`.
- Solo aplica a envíos pendientes de recolección (no entregados, en tránsito, en reparto, recolectados, cancelados o devueltos).
- `time_to` debe ser posterior a `preferred_time`.

Respuesta 201:

```json
{ "ok": true, "id": 45, "status": "scheduled" }
```

---

## 5. Flujo recomendado para un integrador

1. `GET /me` para confirmar la API key y el saldo.
2. `POST /quotes` con origen, destino y paquete. Guardar `quote_number` y las opciones.
3. Elegir una opción (`carrier` + `service`).
4. `POST /shipments` con `quote_number`, `service_carrier`, `service_name` y direcciones. Guardar `tracking_number`.
5. `GET /shipments/{tracking}/label`, `/guia` y `/ticket-envio` para imprimir.
6. `POST /pickups` si necesita recolección.
7. Rastrear con `GET /tracking/{tracking}` o `GET /shipments/{tracking}?include=events`.

---

## 6. Seguridad y alcance

- Cada API key pertenece a un usuario. Solo ve y opera sus propios recursos.
- La API no expone datos de otros usuarios ni funciones de administrador.
- Las llaves de paqueterías y credenciales de pago quedan del lado de Senvios.
- Se aplica HTTPS obligatorio y un límite de 60 peticiones por minuto por API key.

---

## 7. Webhooks (pendiente)

La API aún no envía webhooks. La propuesta para Senvios → Migratio es:

- Registro: el integrador indica su URL y un secreto compartido (se guarda por usuario).
- Petición: `POST <URL_DEL_INTEGRADOR>` con `Content-Type: application/json`.
- Encabezados:
  - `X-Senvios-Event: shipment.status_changed | tracking.event.created | shipment.created`
  - `X-Senvios-Delivery: <uuid>` (idempotencia)
  - `X-Senvios-Signature: sha256=<hmac>`, donde `<hmac> = HMAC_SHA256(secreto, "<timestamp>.<cuerpo>")`
  - `X-Senvios-Timestamp: <unix>`
- Reintentos: hasta 5, con espera creciente (1 min, 5 min, 30 min, 2 h, 12 h). Si el integrador responde 2xx, se detiene.
- El integrador debe responder 2xx rápido (menos de 5 s) y procesar después.

Evento de ejemplo:

```json
{
  "id": "evt_01J...",
  "type": "shipment.status_changed",
  "created_at": "2026-12-31T18:00:00-06:00",
  "data": {
    "tracking_number": "SNV8H2K9Q1A",
    "status": "in_transit",
    "normalized_status": "in_transit",
    "event": {
      "description": "Salida de oficina origen",
      "location": "Querétaro",
      "event_date": "2026-12-31T17:30:00-06:00"
    }
  }
}
```

---

## 8. Anexos

### Rutas internas de la aplicación web

Estas rutas usan sesión de usuario (no API key) y son para el panel web. No forman parte de la API pública:

| Método | Ruta | Uso |
|---|---|---|
| GET | `/api/postal-code?cp=...&country=MX` | Búsqueda de código postal |
| GET | `/api/hs-codes?q=...` | Búsqueda de códigos HS |
| GET | `/api/sat-clave-prodserv?q=...` | Búsqueda de claves SAT |
| POST | `/quotes/calculate` | Cotización del panel web |
| POST | `/tracking/search` | Rastreo del panel web |

### Tipo de cambio

`GET /api/fx/usd-mxn` (público, sin API key): devuelve `compra`, `venta` y `fecha` del dólar en MXN. Se actualiza cada hora.

### Generar o revocar la API key

Desde el panel web: **Cuenta → Seguridad**. La API key completa se muestra una sola vez; Senvios guarda solo su hash. La key anterior deja de funcionar al generar una nueva o al revocarla.

---

*Guía de integración resumida: `docs/API-MIGRATIO.md`.*

---

*Controlador: `App\Http\Controllers\Api\MigratioApiController`. Rutas: `routes/api.php`.*
