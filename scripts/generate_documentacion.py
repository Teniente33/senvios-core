# -*- coding: utf-8 -*-
"""Genera docs/Senvios-Documentacion.docx (Word) sin dependencias externas."""
import os
import re
import zipfile
from xml.sax.saxutils import escape

OUT = os.path.join("docs", "Senvios-Documentacion.docx")
DATE = "23 de diciembre de 2026"

W_NS = (
    'xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
    'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
)


def esc(t):
    return escape(t)


def runs(text, base_bold=False, color=None, size=None, font=None):
    """Convierte **negritas** y `codigo` en runs de Word."""
    out = []
    parts = re.split(r"(\*\*.+?\*\*|`.+?`)", text)
    for part in parts:
        if not part:
            continue
        bold = base_bold
        is_code = False
        if part.startswith("**") and part.endswith("**") and len(part) > 4:
            part = part[2:-2]
            bold = True
        elif part.startswith("`") and part.endswith("`") and len(part) > 2:
            part = part[1:-1]
            is_code = True
        rpr = ""
        if bold:
            rpr += "<w:b/>"
        if is_code:
            rpr += '<w:rFonts w:ascii="Consolas" w:hAnsi="Consolas" w:cs="Consolas"/><w:color w:val="7C3AED"/>'
        elif color:
            rpr += '<w:color w:val="%s"/>' % color
        if font and not is_code:
            rpr += '<w:rFonts w:ascii="%s" w:hAnsi="%s"/>' % (font, font)
        if size and not is_code:
            rpr += '<w:sz w:val="%d"/><w:szCs w:val="%d"/>' % (size * 2, size * 2)
        if rpr:
            rpr = "<w:rPr>%s</w:rPr>" % rpr
        out.append('<w:r>%s<w:t xml:space="preserve">%s</w:t></w:r>' % (rpr, esc(part)))
    return "".join(out)


def para(text="", style=None, bold=False, color=None, size=None, align=None,
         space_before=None, space_after=None, shade=None, indent=None,
         keep_next=False, border_bottom=None, font=None):
    ppr = ""
    if style:
        ppr += '<w:pStyle w:val="%s"/>' % style
    if align:
        ppr += '<w:jc w:val="%s"/>' % align
    if space_before is not None or space_after is not None:
        attrs = ""
        if space_before is not None:
            attrs += ' w:before="%d"' % space_before
        if space_after is not None:
            attrs += ' w:after="%d"' % space_after
        ppr += "<w:spacing%s/>" % attrs
    if shade:
        ppr += '<w:shd w:val="clear" w:color="auto" w:fill="%s"/>' % shade
    if indent is not None:
        ppr += '<w:ind w:left="%d"/>' % indent
    if keep_next:
        ppr += "<w:keepNext/>"
    if border_bottom:
        ppr += ('<w:pBdr><w:bottom w:val="single" w:sz="8" w:space="4" '
                'w:color="%s"/></w:pBdr>' % border_bottom)
    if ppr:
        ppr = "<w:pPr>%s</w:pPr>" % ppr
    body = runs(text, base_bold=bold, color=color, size=size, font=font) if text else ""
    return "<w:p>%s%s</w:p>" % (ppr, body)


def bullet(text, num_id=1, level=0):
    return (
        '<w:p><w:pPr><w:pStyle w:val="ListParagraph"/>'
        '<w:numPr><w:ilvl w:val="%d"/><w:numId w:val="%d"/></w:numPr>'
        '<w:spacing w:after="60"/></w:pPr>%s</w:p>'
        % (level, num_id, runs(text))
    )


def code_block(text):
    lines = text.strip("\n").split("\n")
    out = []
    for i, line in enumerate(lines):
        is_first = i == 0
        is_last = i == len(lines) - 1
        borders = ""
        if is_first:
            borders += '<w:top w:val="single" w:sz="4" w:space="3" w:color="E5E7EB"/>'
        if is_last:
            borders += '<w:bottom w:val="single" w:sz="4" w:space="3" w:color="E5E7EB"/>'
        borders += '<w:left w:val="single" w:sz="4" w:space="3" w:color="E5E7EB"/>'
        borders += '<w:right w:val="single" w:sz="4" w:space="3" w:color="E5E7EB"/>'
        ppr = (
            '<w:pPr><w:pStyle w:val="CodeBlock"/>'
            '<w:shd w:val="clear" w:color="auto" w:fill="F8FAFC"/>'
            '<w:pBdr>%s</w:pBdr>'
            '<w:spacing w:before="%d" w:after="%d" w:line="240" w:lineRule="auto"/>'
            '</w:pPr>' % (borders, 120 if is_first else 0, 160 if is_last else 0)
        )
        out.append(
            '<w:p>%s<w:r><w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas" w:cs="Consolas"/>'
            '<w:sz w:val="17"/><w:szCs w:val="17"/><w:color w:val="1F2937"/></w:rPr>'
            '<w:t xml:space="preserve">%s</w:t></w:r></w:p>' % (ppr, esc(line))
        )
    return "".join(out)


def table(headers, rows, widths=None):
    ncols = len(headers)
    if widths is None:
        widths = [1] * ncols
    total = sum(widths)
    twips = [int(9360 * w / total) for w in widths]
    grid = "".join('<w:gridCol w:w="%d"/>' % w for w in twips)

    def cell(text, w, header=False):
        shade = '<w:shd w:val="clear" w:color="auto" w:fill="4F46E5"/>' if header else ""
        body = runs(text, base_bold=header, color="FFFFFF" if header else None)
        if not body:
            body = ""
        return (
            '<w:tc><w:tcPr><w:tcW w:w="%d" w:type="dxa"/>%s'
            '<w:vAlign w:val="center"/></w:tcPr>'
            '<w:p><w:pPr><w:pStyle w:val="TableText"/></w:pPr>%s</w:p></w:tc>'
            % (w, shade, body)
        )

    trs = []
    trs.append(
        "<w:tr><w:trPr><w:tblHeader/></w:trPr>%s</w:tr>"
        % "".join(cell(h, twips[i], True) for i, h in enumerate(headers))
    )
    for ri, row in enumerate(rows):
        fill = 'w:fill="F5F3FF"' if ri % 2 == 1 else ""
        tc = []
        for i, value in enumerate(row):
            shade = ('<w:shd w:val="clear" w:color="auto" %s/>' % fill) if fill else ""
            tc.append(
                '<w:tc><w:tcPr><w:tcW w:w="%d" w:type="dxa"/>%s'
                '<w:vAlign w:val="center"/></w:tcPr>'
                '<w:p><w:pPr><w:pStyle w:val="TableText"/></w:pPr>%s</w:p></w:tc>'
                % (twips[i], shade, runs(value))
            )
        trs.append("<w:tr>%s</w:tr>" % "".join(tc))

    borders = (
        '<w:tblBorders>'
        '<w:top w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '<w:left w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '<w:right w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="D1D5DB"/>'
        '</w:tblBorders>'
    )
    return (
        '<w:tbl><w:tblPr><w:tblW w:w="5000" w:type="pct"/>%s'
        '<w:tblCellMar>'
        '<w:top w:w="70" w:type="dxa"/><w:left w:w="110" w:type="dxa"/>'
        '<w:bottom w:w="70" w:type="dxa"/><w:right w:w="110" w:type="dxa"/>'
        '</w:tblCellMar></w:tblPr><w:tblGrid>%s</w:tblGrid>%s</w:tbl>'
        '<w:p><w:pPr><w:spacing w:after="80"/></w:pPr></w:p>'
        % (borders, grid, "".join(trs))
    )


BLOCKS = []


def h1(t):
    BLOCKS.append(("h1", t))


def h2(t):
    BLOCKS.append(("h2", t))


def p(t, **kw):
    BLOCKS.append(("p", t, kw))


def ul(items):
    BLOCKS.append(("ul", items))


def ol(items):
    BLOCKS.append(("ol", items))


def tbl(headers, rows, widths=None):
    BLOCKS.append(("table", headers, rows, widths))


def code(t):
    BLOCKS.append(("code", t))


# ---------------------------------------------------------------------------
# CONTENIDO
# ---------------------------------------------------------------------------

# PORTADA (se inserta aparte)
TITLE = "Senvios"
SUBTITLE = "Documentación del sistema"
TAGLINE = ("Plataforma SaaS de gestión de envíos, cotización con paqueterías, "
           "saldo prepago (Wallet) y administración.")

h1("1. Introducción")
p("Senvios es una aplicación web tipo SaaS (software como servicio) hecha con Laravel y "
  "Blade para gestionar envíos de paquetería en México. Permite cotizar con varias "
  "paqueterías, crear y rastrear envíos, generar documentos, administrar un saldo "
  "prepago (Wallet), gestionar recolecciones e incidencias, y ofrecer un panel de "
  "administración para el rol **super_admin**.")
p("El sistema está publicado en **https://dev.senvios.com** y el repositorio de código "
  "es **Teniente33/senvios-core** (rama `main`).")
h2("1.1 Alcance de este documento")
ul([
    "Describir los módulos y funciones visibles para el usuario y para el administrador.",
    "Explicar roles, permisos y reglas de negocio principales.",
    "Resumir la arquitectura técnica (modelos, controladores, rutas y vistas).",
    "Servir de guía para instalación local, despliegue en Hostinger y mantenimiento.",
])
h2("1.2 Perfiles de lectura")
tbl(
    ["Perfil", "Qué le interesa"],
    [
        ["Usuario final / cliente", "Módulos de operación, Wallet, cuenta y navegación."],
        ["Administrador (super_admin)", "Paqueterías y APIs, anuncios, recargas y saldos, reportes."],
        ["Desarrollo / soporte", "Arquitectura, rutas, modelos, instalación, despliegue y solución de problemas."],
    ],
    [2, 4],
)

h1("2. Tecnologías y requisitos")
tbl(
    ["Componente", "Detalle"],
    [
        ["Lenguaje / framework", "PHP >= 8.2 con Laravel 12."],
        ["Vistas", "Laravel Blade con CSS propio embebido y Tailwind CSS 3 (compilado con Vite 7)."],
        ["Base de datos", "SQLite en local (`database/database.sqlite`); en producción la configurada en `.env`."],
        ["Autenticación y roles", "Laravel Breeze (sesiones) y spatie/laravel-permission."],
        ["PDF", "barryvdh/laravel-dompdf (comprobantes, carta porte, factura comercial, reportes)."],
        ["Excel / CSV", "maatwebsite/excel y exportaciones CSV propias."],
        ["Pagos", "STP (SPEI / CoDi), PayPal, Mercado Pago (OXXO Pay, tarjeta), con webhooks."],
        ["HTTP / caché", "Guzzle (`guzzlehttp/guzzle`) y Predis para Redis."],
        ["Tareas / depuración", "Colas de Laravel, Laravel Pail, Debugbar y Log Viewer (entorno de desarrollo)."],
        ["Pruebas", "PHPUnit 11 (`php artisan test`)."],
    ],
    [2, 5],
)

h1("3. Roles y permisos")
p("Los roles se crean con el seeder `RolesAndUsersSeeder`. El control de acceso a los "
  "módulos de administración usa el rol **super_admin** (middleware `auth` + `role:super_admin`).")
tbl(
    ["Rol", "Uso previsto"],
    [
        ["super_admin", "Acceso total. Ve el grupo Administrador (Panel admin, Paqueterías y APIs, Anuncios de Inicio, Recargas y saldos) y Carriers en Configuración."],
        ["admin_empresa", "Rol de empresa (reservado para administración de negocio)."],
        ["sucursal_admin", "Rol de administración de sucursal."],
        ["operador", "Operación de envíos."],
        ["cajero", "Operación de caja / cobros."],
        ["cliente", "Cliente final: cotiza, crea y rastrea envíos, usa su Wallet."],
        ["repartidor", "Reparto / recolección."],
        ["partner", "Socio comercial."],
    ],
    [2, 5],
)
p("En la interfaz, los usuarios con rol **super_admin** ven la etiqueta ADMIN en la sidebar "
  "y los enlaces del bloque Administrador. El resto de usuarios solo ve los módulos normales.")
h2("3.1 Usuarios demo del seeder")
tbl(
    ["Correo", "Contraseña", "Rol"],
    [
        ["admin@senvios.com", "password123", "super_admin"],
        ["operador@senvios.com", "password123", "operador"],
        ["cliente@senvios.com", "password123", "cliente"],
        ["repartidor@senvios.com", "password123", "repartidor"],
        ["partner@senvios.com", "password123", "partner"],
    ],
    [3, 2, 2],
)
p("**Importante:** cambia o elimina estos usuarios demo antes de abrir el sistema a clientes reales.")

h1("4. Acceso y navegación")
h2("4.1 Sesión")
ul([
    "**Inicio de sesión:** ruta `/login`; registro en `/register`; recuperación de contraseña en `/forgot-password`.",
    "**Verificación de correo:** las rutas del panel usan `auth` y `/dashboard` usa también `verified`.",
    "**Cerrar sesión:** botón al pie de la sidebar. En escritorio se anima un paquete que sale por una puerta; en móvil se desliza el paquete hasta el final.",
    "**Cierre de sesión:** `POST /logout` (ruta `logout` de Breeze).",
])
h2("4.2 Estructura de la pantalla")
ul([
    "**Sidebar (menú lateral):** barra fija azul-violeta con degradado, logo, datos del usuario, navegación por grupos y cierre de sesión.",
    "**Topbar:** barra superior con reloj en vivo (hora local del usuario con segundos) y accesos rápidos (saldo de Wallet y botón de recarga).",
    "**Área de contenido:** las páginas ocupan todo el ancho disponible cuando la sidebar está como riel.",
])
h2("4.3 Sidebar en escritorio: modo riel y botón de doble flecha")
p("En pantallas de más de 992 px, la sidebar puede estar **abierta** (248 px) o como "
  "**riel de iconos** (72 px). El riel muestra el logo, el avatar, los iconos de todos "
  "los enlaces y el título nativo (tooltip) al pasar el cursor.")
ul([
    "El botón flotante de **doble flecha** (`.sb-pin`) mide 26 px y está en el borde derecho de la sidebar, abajo, a la altura de Cerrar Sesión.",
    "Al pulsarlo, la sidebar pasa de riel a abierta y viceversa; el icono gira 180°.",
    "El estado se guarda en `localStorage` con la clave `senvios-sidebar-collapsed` (`1` = riel, `0` = abierta). Si no hay valor, inicia en riel.",
    "El botón se oculta en móvil (menos de 992 px).",
])
h2("4.4 Sidebar en móvil")
ul([
    "En pantallas de 992 px o menos la sidebar es un panel deslizante que se abre con el botón de menú del footer.",
    "Se cierra con la X de la esquina o al elegir un enlace.",
    "El cierre de sesión usa un control deslizante (arrastrar el paquete).",
])
h2("4.5 Comportamiento del menú")
ul([
    "Los grupos **Finanzas**, **Gestión** y **Configuración** se pliegan y despliegan; el grupo que contiene la página actual inicia abierto.",
    "Al hacer clic en un enlace se guarda en `sessionStorage` la posición del enlace cliqueado (`senvios-sidebar-link`) y el scroll (`senvios-sidebar-scroll`) para restaurarla al cargar la página siguiente.",
    "Cada enlace y título de grupo tiene un atributo `title` con su texto para verse en el riel.",
])

h1("5. Módulos")
h2("5.1 Inicio (Dashboard)")
ul([
    "Ruta `/dashboard` (`dashboard`). Requiere sesión y correo verificado.",
    "Muestra indicadores: envíos en tránsito, entregados, recolecciones e incidencias abiertas o en proceso.",
    "Lista los 6 envíos más recientes y los anuncios activos publicados por el administrador.",
])
p("**Anuncios de Inicio:** bloque dinámico en el tablero. Los anuncios activos y vigentes "
  "se muestran como carrusel deslizante, con color e icono por tipo (Promoción, Aviso, "
  "Información) y botones de acción con color propio.")
h2("5.2 Operación")
tbl(
    ["Módulo", "Ruta base", "Funciones"],
    [
        ["Cotizar", "`/quotes/create`", "Formulario de cotización con código postal de origen/destino, búsqueda de CP (`/api/postal-code`), códigos HS (`/api/hs-codes`) y claves SAT (`/api/sat-clave-prodserv`). El cálculo se envía a `POST /quotes/calculate`."],
        ["Envíos", "`/shipments`", "Listado, alta, detalle y exportación (`/shipments/export`). Documentos: factura comercial (`/shipments/{id}/commercial-invoice`) y carta porte (`/shipments/{id}/carta-porte`), generada para envíos terrestres Senvios/Pullman."],
        ["Crear envío", "`/shipments/create`", "Captura de remitente, destinatario, paquete, servicios y confirmación."],
        ["Rastreo", "`/tracking`", "Consulta de guías; búsqueda con `POST /tracking/search`."],
        ["Recolecciones", "`/wallet/recolecciones`", "Listado, alta y eliminación de recolecciones; exportación (`/wallet/recolecciones/export`)."],
        ["Incidencias", "`/incidencias`", "Listado y alta de incidencias (`POST /incidencias`)."],
    ],
    [1.3, 2, 4],
)
h2("5.3 Finanzas")
ul([
    "**Wallet (`/wallet`):** saldo prepago en la moneda de la cuenta (`balance`, `currency`).",
    "**Recargas (`POST /wallet/recharges`):** métodos SPEI, CoDi (STP), OXXO Pay, PayPal, Mercado Pago y tarjeta. Cada recarga tiene folio (`recharge_number`), monto, referencia, CLABE o datos de pago, estado y vigencia.",
    "**Estados de recarga:** pendiente, pagada o fallida. La orden genera una página de detalle (`/wallet/recharges/{id}`) con sondeo de estado (`/wallet/recharges/{id}/status`).",
    "**Simulación en sandbox:** `POST /wallet/recharges/{id}/simulate` solo funciona en modo sandbox; en producción responde 404.",
    "**Cargos extras (`/wallet/cargos-extras`):** alta y eliminación de cargos adicionales.",
    "**Facturación (`/wallet/facturacion`):** datos de facturación del usuario y solicitudes.",
    "**Webhooks:** `/webhooks/stp`, `/webhooks/paypal` y `/webhooks/mercadopago` confirman pagos automáticamente.",
])
h2("5.4 Gestión")
tbl(
    ["Módulo", "Ruta", "Descripción"],
    [
        ["Reportes", "`/wallet/reportes`", "Reportes de envíos, recargas, transacciones, cargos extras, recolecciones e incidencias. Descargas CSV/exportaciones por tipo y formato (`/wallet/reports/export/{type}/{format}`)."],
        ["Estadísticas", "`/estadisticas`", "Tablero de estadísticas de operación."],
        ["Cotizaciones", "`/quotes`", "Historial de cotizaciones con exportación (`/quotes/export`)."],
        ["Integraciones", "`/wallet/integraciones`", "Conexión y desconexión de tiendas en línea (`StoreIntegration`)."],
        ["Avisos", "`/wallet/avisos`", "Avisos y notificaciones del sistema relacionadas con la Wallet."],
    ],
    [1.4, 2, 4],
)
h2("5.5 Administrador (solo super_admin)")
tbl(
    ["Módulo", "Ruta", "Descripción"],
    [
        ["Panel admin", "`/admin`", "Vista general de administración."],
        ["Paqueterías y APIs", "`/admin/carriers`", "Alta, edición, activación y eliminación de cuentas de paquetería con su API key (cifrada)."],
        ["Anuncios de Inicio", "`/admin/anuncios`", "Alta, activación y eliminación de anuncios con tipo, vigencia (inicio/fin) y carrusel en el dashboard."],
        ["Recargas y saldos", "`/admin/wallet`", "Listado de recargas; confirmación manual (`POST /admin/wallet/recharges/{id}/confirm`) y abono de saldo (`POST /admin/wallet/credit`)."],
    ],
    [1.6, 1.9, 4],
)
p("**Paqueterías soportadas** (catálogo en `CarrierAccount`): Senvios, DHL, FedEx, UPS, Estafeta, "
  "Paquete Express, 99 minutos, Sandex, Punto Post, Tres Guerras, Lalamove, Pullman, Afimex, "
  "Coordi, Estrella Blanca, Yaslan, ampm, J&T Express, Carssa, ZR Soluciones y SkydropX.")
p("**Verificación de seguridad:** Paquete Express, Estafeta, J&T Express, Carssa, ampm y UPS "
  "solicitan celular y INE o pasaporte para abrir la cuenta. La API key se guarda cifrada "
  "(`encrypted`) y solo se muestra el final (`••••1234`).")
h2("5.6 Configuración")
ul([
    "**Datos de perfil (`/cuenta`):** nombre, empresa, correo, teléfono y preferencias.",
    "**Seguridad (`/cuenta/seguridad`):** cambio de contraseña.",
    "**Mis direcciones (`/cuenta/direcciones`):** alta, edición y eliminación de direcciones del usuario.",
    "**Notificaciones (`/cuenta/notificaciones`):** preferencias de notificación por evento.",
    "**Impresión (`/cuenta/impresion`):** formato de impresión y detalle de orden.",
    "**Carriers (`/admin/carriers`):** enlace directo para super_admin; el resto de usuarios no lo ve.",
    "**Cuenta, marca y equipo:** `/cuenta/marca` (logotipo/marca) y `/cuenta/equipo` (miembros del equipo).",
])

h1("6. Reglas de negocio")
tbl(
    ["Tema", "Regla"],
    [
        ["Saldo prepago", "Cada usuario tiene una Wallet con saldo y moneda. Las recargas pagadas abonan saldo; las operaciones descuentan del saldo."],
        ["Recargas", "Una recarga nace pendiente y pasa a pagada o fallida según el webhook, la pasarela o la confirmación manual del super_admin."],
        ["Sandbox", "La simulación de pago solo está disponible fuera de producción (`services.stp.mode` distinto de `production`)."],
        ["Anuncios", "Un anuncio es visible si `is_active` es verdadero y la fecha actual está entre `starts_at` (si existe) y `ends_at` (si existe). Estados: Activo, Programado, Vencido, Inactivo."],
        ["Tipos de anuncio", "`promo` (Promoción, icono `fa-tags`), `aviso` (Aviso, icono `fa-bullhorn`) e `info` (Información, icono `fa-circle-info`)."],
        ["Documentos", "La carta porte solo se genera en envíos terrestres de Senvios y Pullman."],
        ["Carriers", "Solo el super_admin administra cuentas de paquetería y puede ver el módulo Carriers."],
        ["Ancho de contenido", "Los módulos de operación y administración ocupan todo el ancho; las páginas de cuenta (`acct-page`) quedan angostas y centradas."],
        ["Scroll de sidebar", "Se conserva la posición del enlace que el usuario cliqueó al navegar entre módulos."],
    ],
    [1.5, 5],
)

h1("7. Arquitectura técnica")
h2("7.1 Estructura de carpetas")
code("""app/
  Http/Controllers/        Lógica de cada módulo (incluye Admin/ y Auth/)
  Models/                  18 modelos Eloquent
  Services/Payments/       PayPalGateway, MercadoPagoGateway
  Services/Wallet/         WalletService (recargas, saldo, transacciones)
database/
  migrations/              Esquema de tablas
  seeders/                 RolesAndUsersSeeder, CarrierAccountSeeder, MockDataSeeder
resources/views/
  layouts/                 app.blade.php (layout principal), guest.blade.php
  components/              sidebar.blade.php, topbar.blade.php, KPI cards, etc.
  dashboard.blade.php      Inicio / tablero
  admin/                   carriers, announcements, wallet
  wallet/                  index, billing, extra-charges, integrations, notices, pickups, reports, recharges
  account/                 perfil, seguridad, direcciones, notificaciones, equipo, marca, impresión
  shipments/, quotes/, tracking/, stats/, incidents/, reports/
routes/web.php             Rutas web agrupadas por middleware
routes/auth.php            Rutas de autenticación de Breeze
tests/                     Pruebas (p. ej. CarrierAccountTest)
""")
h2("7.2 Capas")
ul([
    "**Rutas:** `routes/web.php` agrupa por `auth`, `verified` y `role:super_admin`. Los webhooks de pago quedan fuera de `auth`.",
    "**Controladores:** cada módulo tiene su controlador; las operaciones de pago y saldo se delegan en `WalletService` y en las pasarelas de `Services/Payments`.",
    "**Modelos:** Eloquent con relaciones (`User` tiene wallet, direcciones, equipo, marca, billing profile, integraciones, cargos, recolecciones).",
    "**Vistas:** Blade con estilos embebidos por componente (sidebar, topbar, módulos) y parciales reutilizables (`partials/`).",
    "**Permisos:** spatie/laravel-permission con roles y middleware `role`.",
])
h2("7.3 Modelos de datos")
tbl(
    ["Modelo", "Tabla / propósito"],
    [
        ["User", "Usuarios; datos de empresa, preferencias de precio/notificación e impresión."],
        ["Wallet", "Saldo prepago por usuario, moneda y datos STP (cuenta/CLABE)."],
        ["WalletRecharge", "Órdenes de recarga: método, estado, referencia, CLABE, concepto, vigencia y respuesta del proveedor."],
        ["WalletTransaction", "Movimientos de la Wallet."],
        ["Shipment / ShipmentEvent", "Envíos y su historial de eventos de rastreo."],
        ["Quote", "Cotizaciones realizadas."],
        ["CarrierAccount", "Cuentas de paquetería con API key cifrada y catálogo de paqueterías."],
        ["Announcement", "Anuncios de Inicio con tipo, vigencia y estado."],
        ["Pickup", "Recolecciones."],
        ["Incident", "Incidencias."],
        ["ExtraCharge", "Cargos extras."],
        ["StoreIntegration", "Integraciones con tiendas en línea."],
        ["BillingProfile", "Datos de facturación."],
        ["UserAddress", "Direcciones del usuario."],
        ["TeamMember", "Equipo de la cuenta."],
        ["Brand", "Marca personalizada de la cuenta."],
        ["UserPackage", "Paquetes guardados del usuario."],
    ],
    [1.8, 5],
)
h2("7.4 Rutas principales por grupo")
tbl(
    ["Grupo / middleware", "Rutas destacadas"],
    [
        ["Públicas", "`/` (bienvenida), `/login`, `/register`, recuperación de contraseña."],
        ["auth + verified", "`/dashboard`, `/estadisticas`."],
        ["auth", "`/shipments*`, `/quotes*`, `/tracking*`, `/recoleccion`, `/incidencias`, `/wallet*`, `/cuenta*`, `/profile`."],
        ["auth + role:super_admin", "`/admin`, `/admin/wallet*`, `/admin/carriers*`, `/admin/anuncios*`."],
        ["Públicas (webhooks)", "`POST /webhooks/stp`, `POST /webhooks/paypal`, `POST /webhooks/mercadopago`."],
        ["API interna (auth)", "`/api/postal-code`, `/api/hs-codes`, `/api/sat-clave-prodserv`."],
    ],
    [2.2, 5],
)

h1("8. Instalación y entorno local")
h2("8.1 Requisitos")
ul([
    "PHP 8.2 o superior con extensiones de Laravel (openssl, pdo, mbstring, zip, curl, gd).",
    "Composer y Node.js con npm.",
    "SQLite para local o MySQL/MariaDB si se prefiere.",
])
h2("8.2 Pasos")
code("""composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
""")
p("En este equipo el PHP local está en `C:/xampp/php/php` y la base local es "
  "`database/database.sqlite`. El servidor de pruebas se inicia con "
  "`php artisan serve --host=127.0.0.1 --port=8123`.")
h2("8.3 Pruebas")
code("""php artisan test
php artisan test --filter=CarrierAccountTest
""")
p("Al cierre de esta documentación, la prueba `CarrierAccountTest` pasa con 6 pruebas y "
  "48 aserciones, y `php artisan view:cache` compila todas las vistas sin errores.")

h1("9. Despliegue en Hostinger")
p("El despliegue es manual: se sube el código con `git pull` desde la rama `main` y se "
  "refrescan las cachés de Laravel. En Hostinger, ejecuta:")
code("""cd /home/u614241854/senvios && \\
git pull --ff-only origin main && \\
php artisan view:clear && \\
php artisan view:cache && \\
php artisan optimize:clear""")
h2("9.1 Lista de verificación después del deploy")
ul([
    "La página `/login` carga sin errores 500.",
    "Al entrar como super_admin, la sidebar muestra el grupo **Administrador** y el enlace **Carriers**.",
    "El botón de doble flecha aparece abajo, sobre el borde derecho de la sidebar, y alterna riel ↔ abierto.",
    "Los grupos de la sidebar se llaman **Operación**, **Finanzas**, **Gestión**, **Administrador** y **Configuración**.",
    "El reloj de la topbar avanza con segundos.",
    "Los anuncios de Inicio vigentes aparecen en el carrusel del dashboard.",
])
h2("9.2 Notas de entorno")
ul([
    "En producción deben configurarse credenciales reales de STP, PayPal y Mercado Pago en `.env`.",
    "El modo producción de STP desactiva la simulación de recargas.",
    "El archivo `preview-addresses-mobile.png` y las capturas de vista previa no se versionan ni se suben al repositorio.",
])

h1("10. Cambios recientes de interfaz y operación")
tbl(
    ["Cambio", "Commit"],
    [
        ["Renombrar grupos repetidos de la sidebar a Gestión y Administrador.", "b38517e"],
        ["Iconos distintos para Finanzas, Administración, Mis direcciones, Avisos y Carriers.", "280ea37"],
        ["Bajar la flecha doble al pie de la sidebar, junto a Cerrar Sesión.", "b7f0b54"],
        ["Flecha doble más pequeña y fuera de la sidebar, sobre el borde derecho.", "b05f9ca"],
        ["Sidebar en escritorio como riel de iconos con botón para fijarla abierta.", "e1a8047"],
        ["Módulos a ancho completo cuando la sidebar está como riel.", "a1f3489"],
        ["Conservar la posición del enlace cliqueado al navegar entre módulos.", "4c4c022"],
        ["Quitar espacio vacío al ocultar la sidebar y ajustar topbar en móvil.", "ea8d81b"],
        ["Reloj con segundero y hora de ubicación en la topbar.", "46fd55d"],
        ["Vigencia y carrusel deslizante en anuncios de Inicio; botones con color.", "0782d04"],
        ["Colores de botones en Carriers y conservar scroll de la sidebar.", "7249eb1"],
        ["Edición de cuentas de carrier.", "c943aa1"],
        ["Configuración de carriers, impresión, facturación y mejora de cargos extras.", "042cfa6"],
    ],
    [5, 1.4],
)

h1("11. Mantenimiento y solución de problemas")
tbl(
    ["Síntoma", "Causa probable", "Solución"],
    [
        ["Un cambio de vista no se ve en producción", "Caché de vistas compiladas.", "Ejecutar `php artisan view:clear && php artisan view:cache`."],
        ["La sidebar no recuerda si estaba abierta o en riel", "Datos locales del navegador borrados.", "Pulsar la doble flecha; el estado se guarda en `senvios-sidebar-collapsed`."],
        ["El menú lateral pierde el scroll al navegar", "Navegación sin soporte de `sessionStorage`.", "Revisar que el navegador permita `sessionStorage` y que el JS de `sidebar.blade.php` esté desplegado."],
        ["Una recarga pagada no acredita saldo", "Webhook no recibido o pendiente de confirmación.", "Revisar `/admin/wallet`: confirmar la recarga o abonar saldo manualmente."],
        ["Un anuncio no aparece en Inicio", "Inactivo, programado o vencido.", "Revisar vigencia en `/admin/anuncios` y activar el anuncio."],
        ["Error 403 en `/admin/*`", "El usuario no es super_admin.", "Asignar el rol `super_admin` con el seeder o desde la administración de roles."],
        ["El texto de un icono no se ve en el riel", "El riel solo muestra iconos.", "Pasar el cursor para ver el tooltip (`title`) o abrir la sidebar con la doble flecha."],
    ],
    [2.2, 2.2, 3],
)

h1("12. Glosario")
tbl(
    ["Término", "Significado"],
    [
        ["Wallet", "Monedero o saldo prepago del usuario para pagar envíos y cargos."],
        ["Recarga", "Orden de pago para aumentar el saldo de la Wallet."],
        ["Carrier / paquetería", "Empresa de mensajería con la que se cotiza o envía (DHL, FedEx, Estafeta, etc.)."],
        ["Guía", "Número de rastreo de un envío."],
        ["Carta porte", "Documento de transporte terrestre generado para envíos Senvios o Pullman."],
        ["SPEI / CoDi", "Medios de pago inmediato de STP (transferencia y cobro con QR)."],
        ["Webhook", "Aviso automático que envía la pasarela de pago al sistema cuando cambia el estado de un pago."],
        ["Riel", "Modo colapsado de la sidebar en escritorio: solo iconos, 72 px de ancho."],
        ["sb-pin", "Botón flotante de doble flecha que alterna riel ↔ sidebar abierta."],
        ["Super_admin", "Rol con acceso a los módulos de administración."],
    ],
    [1.8, 5],
)

p("Fin del documento. Generado el %s para el proyecto Senvios." % DATE,
  color="6B7280", size=9, space_before=240)


# ---------------------------------------------------------------------------
# CONSTRUCCIÓN DEL DOCX
# ---------------------------------------------------------------------------

def build_document():
    body = []

    # Portada
    body.append(para("", space_after=1200))
    body.append(para("SENVIOS", bold=True, color="2563EB", size=44, align="center",
                     space_before=1600, space_after=120, font="Sora"))
    body.append(para(SUBTITLE, bold=True, color="111827", size=26, align="center",
                     space_after=240))
    body.append(para(TAGLINE, color="4B5563", size=13, align="center",
                     space_after=480))
    body.append(para("", border_bottom="7C3AED", space_after=480, align="center"))
    body.append(para("Versión 1.0  ·  %s" % DATE, color="6B7280", size=11,
                     align="center", space_after=60))
    body.append(para("Proyecto: senvios-core  ·  https://dev.senvios.com", color="6B7280",
                     size=11, align="center", space_after=1600))
    body.append(para("Contenido", bold=True, size=16, color="2563EB",
                     space_before=800, space_after=160, border_bottom="E5E7EB"))
    toc = [
        "1. Introducción",
        "2. Tecnologías y requisitos",
        "3. Roles y permisos",
        "4. Acceso y navegación (sidebar, riel y botón de doble flecha)",
        "5. Módulos (Inicio, Operación, Finanzas, Gestión, Administrador, Configuración)",
        "6. Reglas de negocio",
        "7. Arquitectura técnica",
        "8. Instalación y entorno local",
        "9. Despliegue en Hostinger",
        "10. Cambios recientes de interfaz y operación",
        "11. Mantenimiento y solución de problemas",
        "12. Glosario",
    ]
    for item in toc:
        body.append(para(item, size=11, space_after=80, indent=240))

    for block in BLOCKS:
        kind = block[0]
        if kind == "h1":
            body.append(para(block[1], style="Heading1"))
        elif kind == "h2":
            body.append(para(block[1], style="Heading2"))
        elif kind == "p":
            body.append(para(block[1], **block[2]))
        elif kind == "ul":
            for item in block[1]:
                body.append(bullet(item, num_id=1))
            body.append(para("", space_after=60))
        elif kind == "ol":
            for item in block[1]:
                body.append(bullet(item, num_id=2))
            body.append(para("", space_after=60))
        elif kind == "table":
            body.append(table(block[1], block[2], block[3]))
        elif kind == "code":
            body.append(code_block(block[1]))

    sect = (
        '<w:sectPr>'
        '<w:footerReference w:type="default" r:id="rId3"/>'
        '<w:pgSz w:w="11906" w:h="16838"/>'
        '<w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" '
        'w:header="708" w:footer="708" w:gutter="0"/>'
        '</w:sectPr>'
    )
    return (
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        '<w:document %s><w:body>%s%s</w:body></w:document>'
        % (W_NS, "".join(body), sect)
    )


STYLES_XML = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:docDefaults>
    <w:rPrDefault><w:rPr>
      <w:rFonts w:ascii="Calibri" w:hAnsi="Calibri" w:cs="Calibri"/>
      <w:sz w:val="22"/><w:szCs w:val="22"/>
      <w:lang w:val="es-MX"/>
    </w:rPr></w:rPrDefault>
    <w:pPrDefault><w:pPr><w:spacing w:after="120" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault>
  </w:docDefaults>
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
    <w:name w:val="Normal"/><w:qFormat/>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading1">
    <w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/>
    <w:qFormat/>
    <w:pPr><w:keepNext/><w:pageBreakBefore/>
      <w:spacing w:before="240" w:after="160"/>
      <w:pBdr><w:bottom w:val="single" w:sz="12" w:space="6" w:color="4F46E5"/></w:pBdr>
      <w:outlineLvl w:val="0"/>
    </w:pPr>
    <w:rPr><w:b/><w:color w:val="1F2937"/><w:sz w:val="34"/><w:szCs w:val="34"/>
      <w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading2">
    <w:name w:val="heading 2"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/>
    <w:qFormat/>
    <w:pPr><w:keepNext/><w:spacing w:before="240" w:after="100"/><w:outlineLvl w:val="1"/></w:pPr>
    <w:rPr><w:b/><w:color w:val="2563EB"/><w:sz w:val="26"/><w:szCs w:val="26"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="ListParagraph">
    <w:name w:val="List Paragraph"/><w:basedOn w:val="Normal"/>
    <w:pPr><w:spacing w:after="60"/><w:ind w:left="360"/></w:pPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="TableText">
    <w:name w:val="Table Text"/><w:basedOn w:val="Normal"/>
    <w:pPr><w:spacing w:before="0" w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>
    <w:rPr><w:sz w:val="19"/><w:szCs w:val="19"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="CodeBlock">
    <w:name w:val="Code Block"/><w:basedOn w:val="Normal"/>
    <w:pPr><w:spacing w:before="0" w:after="0"/></w:pPr>
    <w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/><w:sz w:val="17"/></w:rPr>
  </w:style>
</w:styles>
"""

NUMBERING_XML = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:numbering xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:abstractNum w:abstractNumId="0">
    <w:multiLevelType w:val="hybridMultilevel"/>
    <w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="bullet"/>
      <w:lvlText w:val="\u2022"/><w:lvlJc w:val="left"/>
      <w:pPr><w:ind w:left="420" w:hanging="240"/></w:pPr>
      <w:rPr><w:rFonts w:ascii="Symbol" w:hAnsi="Symbol" w:hint="default"/></w:rPr>
    </w:lvl>
  </w:abstractNum>
  <w:abstractNum w:abstractNumId="1">
    <w:multiLevelType w:val="hybridMultilevel"/>
    <w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="decimal"/>
      <w:lvlText w:val="%1."/><w:lvlJc w:val="left"/>
      <w:pPr><w:ind w:left="420" w:hanging="240"/></w:pPr>
    </w:lvl>
  </w:abstractNum>
  <w:num w:numId="1"><w:abstractNumId w:val="0"/></w:num>
  <w:num w:numId="2"><w:abstractNumId w:val="1"/></w:num>
</w:numbering>
"""

FOOTER_XML = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:p>
    <w:pPr><w:jc w:val="center"/>
      <w:pBdr><w:top w:val="single" w:sz="4" w:space="4" w:color="D1D5DB"/></w:pBdr>
    </w:pPr>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:t xml:space="preserve">Senvios · Documentación del sistema  |  Página </w:t></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="begin"/></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:instrText xml:space="preserve"> PAGE </w:instrText></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="separate"/></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr><w:t>1</w:t></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="end"/></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:t xml:space="preserve"> de </w:t></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="begin"/></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:instrText xml:space="preserve"> NUMPAGES </w:instrText></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="separate"/></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr><w:t>1</w:t></w:r>
    <w:r><w:rPr><w:color w:val="6B7280"/><w:sz w:val="16"/></w:rPr>
      <w:fldChar w:fldCharType="end"/></w:r>
  </w:p>
</w:ftr>
"""

CONTENT_TYPES = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
  <Override PartName="/word/numbering.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.numbering+xml"/>
  <Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>
"""

ROOT_RELS = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>
</Relationships>
"""

DOC_RELS = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/numbering" Target="numbering.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>
</Relationships>
"""

CORE_XML = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties"
  xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/"
  xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:title>Senvios — Documentación del sistema</dc:title>
  <dc:subject>Documentación funcional y técnica</dc:subject>
  <dc:creator>Senvios</dc:creator>
  <cp:keywords>Senvios, Laravel, documentación, SaaS, envíos</cp:keywords>
  <dc:description>Documentación del sistema Senvios: módulos, roles, arquitectura, despliegue y mantenimiento.</dc:description>
  <dcterms:created xsi:type="dcterms:W3CDTF">2026-12-23T12:00:00Z</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">2026-12-23T12:00:00Z</dcterms:modified>
</cp:coreProperties>
"""

APP_XML = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties"
  xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Microsoft Office Word</Application>
  <Company>Senvios</Company>
</Properties>
"""


def main():
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    doc = build_document()
    with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
        z.writestr("[Content_Types].xml", CONTENT_TYPES)
        z.writestr("_rels/.rels", ROOT_RELS)
        z.writestr("word/document.xml", doc)
        z.writestr("word/styles.xml", STYLES_XML)
        z.writestr("word/numbering.xml", NUMBERING_XML)
        z.writestr("word/footer1.xml", FOOTER_XML)
        z.writestr("word/_rels/document.xml.rels", DOC_RELS)
        z.writestr("docProps/core.xml", CORE_XML)
        z.writestr("docProps/app.xml", APP_XML)
    print("Generado:", OUT, os.path.getsize(OUT), "bytes")


if __name__ == "__main__":
    main()
