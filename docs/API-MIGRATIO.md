# API Senvios · Integración Migratio

Estructura de la API para que Migratio cotice, genere envíos, descargue documentos y rastree paquetes en Senvios.

Base URL: `https://TU-DOMINIO/api/v1`

---

## 1. Autenticación y convenciones

- Cada cuenta de usuario de Senvios tiene una API key. Se genera en **Cuenta → Seguridad** (`POST /cuenta/api-token`).
- La API key se envía en `Authorization: Bearer <API_KEY>` o en `X-API-Key: <API_KEY>`.
- La API key identifica al usuario dueño de la cartera. Todas las cotizaciones, envíos y cobros quedan a su nombre y se cobran a su saldo.
- Middleware actual: `api.token` (`AuthenticateApiToken`). Acepta las dos formas.
- Formato: JSON (`Content-Type: application/json`, `Accept: application/json`).
- Fechas: ISO 8601 (`2026-12-31T12:00:00-06:00`).
- Montos: MXN, número decimal (`125.50`).
- Respuesta base: `ok: true|false`. Los errores traen `error` (mensaje legible) y, si son de validación, `errors` (mapa campo → mensajes).

### Códigos de error

| Código | Cuándo |
|---|---|
| 400 | Petición mal formada |
| 401 | API key ausente o inválida |
| 403 | El recurso pertenece a otro usuario |
| 404 | No existe el envío, la guía o la cotización |
| 409 | Conflicto (guía duplicada por `Idempotency-Key`) |
| 422 | Datos inválidos (`errors` por campo) |
| 402 / 409 | Saldo insuficiente al crear un envío |
| 429 | Límite de peticiones excedido |
| 502 | Falla una paquetería externa (SkydropX, etc.) |

Error de ejemplo (422):

```json
{
  "ok": false,
  "error": "Los datos no son válidos.",
  "errors": { "weight": ["El peso es obligatorio."] }
}
```

### Idempotencia

Los `POST` que crean recursos (envío, recolección) aceptan `Idempotency-Key: <UUID>`.
Si la misma clave llega dos veces, la API devuelve el mismo resultado (409 con el recurso ya creado).

---

## 2. Resumen de endpoints

| Método | Ruta | Estado | Descripción |
|---|---|---|---|
| GET | `/me` | **Existe** | Usuario, empresa, saldo y límites |
| GET | `/postal-codes/{cp}` | **Existe** | Código postal: ciudad, estado, colonias |
| POST | `/quotes` | **Existe** | Cotizar servicios |
| GET | `/quotes/{quote_number}` | **Existe** | Consultar cotización y sus opciones |
| POST | `/shipments` | **Existe** | Crear envío desde una cotización |
| GET | `/shipments` | **Existe** | Listar envíos con filtros y paginación |
| GET | `/shipments/{tracking}` | **Existe** | Detalle del envío |
| GET | `/tracking/{tracking}` | **Existe** | Rastreo con eventos |
| GET | `/shipments/{tracking}/label` | **Existe** | Etiqueta (URL o PDF) |
| GET | `/shipments/{tracking}/guia` | **Existe** | Guía de envío (PDF) |
| GET | `/shipments/{tracking}/ticket-envio` | **Existe** | Datos del ticket de envío y URL firmada del PDF |
| GET | `/shipments/{tracking}/ticket-envio/pdf` | **Existe** | PDF del ticket de envío |
| POST | `/pickups` | **Existe** | Programar recolección |
| Webhook | Migratio → Senvios | Por crear | Avisos de cambio de estado |

Las rutas viven en `routes/api.php` con middleware `api.token` y límite de 60 peticiones por minuto por API key. El controlador es `App\Http\Controllers\Api\MigratioApiController`.

---

## 3. Detalle de endpoints

### 3.1 `GET /me`

```json
{
  "ok": true,
  "user": { "id": 12, "name": "Operador Migratio", "email": "ops@migratio.mx", "company": "Migratio" },
  "wallet": { "balance": 1500.00, "currency": "MXN" },
  "limits": { "requests_per_minute": 60 }
}
```

### 3.2 `POST /quotes`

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

Campos: `shipment_type` (`nacional` | `internacional`), `origin_country`/`destination_country` (ISO de 2 letras), códigos postales, `weight` (kg, 0.1 a 500), medidas y `declared_value` opcionales, `delivery_type` (`domicilio` | `sucursal`).
Nacional exige el mismo país; internacional, países distintos.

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

- El `quote_number` es el que se envía al crear el envío. Se guarda la cotización con el servicio más barato como referencia.
- `errors` trae fallas por paquetería (por ejemplo, SkydropX sin cobertura).
- Los servicios de SkydropX traen `metadata.quote_source = "skydropx"`, `metadata.skydropx_rate_id` y `metadata.skydropx_quotation_id`. Esos datos alimentan la creación del envío.

### 3.3 `GET /quotes/{quote_number}`

Devuelve la cotización guardada: origen, destino, peso, total, paquetería y `results` (las mismas opciones del punto 3.2). Solo del usuario dueño de la API key.

### 3.4 `POST /shipments`

Body: los mismos campos del formulario web (`StoreShipmentRequest`) más `quote_number`, `service_carrier` y `service_name`.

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

- `sender_name`, `receiver_name` y `weight` son obligatorios.
- `package_content` y `hs_code` son obligatorios si `shipment_type = internacional`.
- `quote_number` debe existir, ser del usuario y estar en estado `calculated`.
- `service_carrier` + `service_name` deben existir en las opciones de esa cotización.
- El precio sale de la opción elegida. Se cobra al saldo del usuario. Si no alcanza, responde 402/409 con `required` y `available`.
- Si el servicio es de SkydropX, primero se crea el envío en SkydropX. Si falla, no se crea ni se cobra nada.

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

### 3.5 `GET /shipments`

Parámetros: `status`, `search` (guía, remitente o destinatario), `date_from`, `date_to`, `page`, `per_page` (10, 25, 50, 100).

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

### 3.6 `GET /shipments/{tracking}`

Acepta número de guía o id numérico. Devuelve el envío completo: origen, destino, paquete, servicio, precio, `provider_shipment_id`, `master_tracking_number`, `label_url`, `tracking_url`, `last_synced_at` y, si se pide, los eventos.

### 3.7 `GET /tracking/{tracking}`

Mismo formato que el rastreo web actual:

```json
{
  "ok": true,
  "shipment": {
    "tracking_number": "SNV8H2K9Q1A",
    "status": "in_transit",
    "normalized_status": "in_transit",
    "status_label": "En tránsito",
    "service_name": "Senvios - Terrestre 48h",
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

Eventos ordenados del más reciente al más antiguo. 404 si la guía no existe.

### 3.8 Estados normalizados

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

### 3.9 Documentos

- `GET /shipments/{tracking}/label`: si el envío tiene `label_url` (SkydropX), responde `{ "ok": true, "url": "https://..." }`. Si es Senvios/Pullman, devuelve `application/pdf` (etiqueta 4x6).
- `GET /shipments/{tracking}/guia`: PDF de la guía (2 páginas). Acepta `?download=1`.
- `GET /shipments/{tracking}/ticket-envio`: JSON con URL firmada del PDF (vence en 7 días). Acepta `?format=pdf` para el PDF directo.
- `GET /shipments/{tracking}/ticket-envio/pdf`: PDF del ticket de envío (datos del envío, sin montos).

### 3.10 `POST /pickups`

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

En la web el envío se identifica por `shipment_id`; en la API conviene aceptar `tracking_number`.
Solo aplica a envíos pendientes de recolección (no entregados, en tránsito, en reparto, recolectados, cancelados o devueltos).
Respuesta 201: `{ "ok": true, "id": 45, "status": "scheduled" }`.

---

## 4. Webhooks (Senvios → Migratio)

Para que Migratio no tenga que consultar a cada rato, Senvios avisa cuando cambia un estado.

- Registro: Migratio indica su URL y un secreto compartido (se guarda por usuario).
- Petición: `POST <URL_MIGRATIO>` con `Content-Type: application/json`.
- Encabezados:
  - `X-Senvios-Event: shipment.status_changed | tracking.event.created | shipment.created`
  - `X-Senvios-Delivery: <uuid>` (idempotencia)
  - `X-Senvios-Signature: sha256=<hmac>`, donde `<hmac> = HMAC_SHA256(secreto, "<timestamp>.<cuerpo>")`
  - `X-Senvios-Timestamp: <unix>`
- Reintentos: hasta 5, con espera creciente (1 min, 5 min, 30 min, 2 h, 12 h). Si Migratio responde 2xx, se detiene.
- Migratio debe responder 2xx rápido (menos de 5 s) y procesar después.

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

## 5. Flujo recomendado para Migratio

1. `GET /me` para confirmar la API key y el saldo.
2. `POST /quotes` con origen, destino y paquete. Guardar `quote_number` y las opciones.
3. Elegir una opción (`carrier` + `service`).
4. `POST /shipments` con `quote_number`, `service_carrier`, `service_name` y direcciones. Guardar `tracking_number`.
5. `GET /shipments/{tracking}/label`, `/guia` y `/ticket-envio` para imprimir.
6. `POST /pickups` si necesita recolección.
7. Rastrear con `GET /tracking/{tracking}` o recibir webhooks.

---

## 6. Seguridad y alcance

- Cada API key pertenece a un usuario. Solo ve y opera sus propios recursos.
- La API no expone datos de otros usuarios ni funciones de administrador.
- Las llaves de paqueterías y credenciales de pago quedan del lado de Senvios.
- Recomendado: HTTPS obligatorio, límite de 60 peticiones por minuto por API key y registro de auditoría por petición.

---

## 7. Brechas por implementar

1. Rutas API nuevas en `routes/api.php` con middleware `api.token`: `/me`, `/postal-codes/{cp}`, `/quotes`, `/quotes/{quote}`, `/shipments` (GET/POST), `/shipments/{tracking}`, `/tracking/{tracking}`, `/shipments/{tracking}/label`, `/shipments/{tracking}/guia`, `/pickups`.
2. Controlador API que reutilice `ShipmentQuoteController`, `ShipmentController` y `ShipmentTrackingController` y responda JSON en lugar de redirecciones o vistas.
3. Manejo de errores homogéneo (`ok: false`, `error`, `errors`) en todas las rutas API.
4. `Idempotency-Key` en `POST /shipments` y `POST /pickups`.
5. Límite de peticiones (`throttle`) y bitácora de accesos.
6. Webhooks salientes: tabla de suscripciones por usuario, firma HMAC, cola de reintentos y disparo en cambios de estado.
7. Pruebas de integración con una API key de usuario de prueba.
