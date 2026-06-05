<header class="topbar-vuela">

    <div class="top-left">
        <button class="top-icon-btn" onclick="document.body.classList.toggle('sidebar-hidden')">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="/admin" class="system-name">
            123<span>VUELA</span>
        </a>
    </div>

    <div class="top-right">

        <span class="date-pill">
            <i class="fa-regular fa-calendar"></i>
            {{ now()->toDateString() }}
        </span>


        <span class="fx-pill" id="fx-pill" title="Tipo de cambio USD/MXN">
            <i class="fa-solid fa-dollar-sign"></i>
            USD/MXN <strong id="fx-value">$0.0000</strong>
        </span>




        <span class="credits-pill">
            <i class="fas fa-coins"></i>
            $0.00
        </span>

        <button class="top-icon-btn" onclick="toggleFullScreen()" title="Pantalla completa">
            <i class="fas fa-expand-arrows-alt"></i>
        </button>

        <div class="user-dropdown">

            <button class="user-pill-btn" onclick="toggleUserMenu()" type="button">
                <span class="user-icon">
                    <i class="fas fa-user"></i>
                </span>
                <span class="user-name">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </span>
                <i class="fa-solid fa-chevron-down" style="font-size:11px;opacity:.6"></i>
            </button>

            <div class="user-menu" id="userMenu">

                <a href="{{ route('profile.edit') }}">
                    <i class="fa-regular fa-user"></i>
                    Mi perfil
                </a>

                <a href="{{ route('profile.edit') }}">
                    <i class="fa-solid fa-gear"></i>
                    Configuración
                </a>

                <div class="menu-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="menu-logout" type="submit">
                        <i class="fa-solid fa-power-off"></i>
                        Cerrar sesión
                    </button>
                </form>

            </div>

        </div>

    </div>

</header>

<style>
    .topbar-vuela {
        height: 66px;
        background: white;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 28px;
        position: sticky;
        top: 0;
        z-index: 30;
    }

    .top-left,
    .top-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .system-name {
        font-size: 24px;
        font-weight: 900;
        color: var(--blue-zodiac);
        text-decoration: none;
        letter-spacing: 1px;
    }

    .system-name span {
        color: var(--atlantis);
    }

    .top-icon-btn {
        border: none;
        background: #f1f5f9;
        color: var(--blue-zodiac);
        width: 40px;
        height: 40px;
        border-radius: 12px;
        cursor: pointer;
    }

    .credits-pill,
    .fx-pill,
    .date-pill {
        background: linear-gradient(135deg, rgba(146,200,50,.15), rgba(146,200,50,.05));
        color: var(--atlantis);
        padding: 9px 16px;
        border-radius: 22px;
        font-weight: 800;
        border: 1.5px solid rgba(146,200,50,.3);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .date-pill,
    .fx-pill {
        background: #f8fafc;
        color: var(--blue-zodiac);
        border-color: var(--border);
    }

    /* Parpadeo suave mientras carga */
    .fx-pill.loading strong {
        opacity: 0.4;
        animation: fx-blink 1s ease-in-out infinite;
    }

    @keyframes fx-blink {
        0%, 100% { opacity: 0.4; }
        50%       { opacity: 1;   }
    }

    .user-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--loafer);
        border: 1px solid var(--deco);
        padding: 6px 10px;
        border-radius: 24px;
        font-weight: 800;
        color: var(--blue-zodiac);
    }

    .user-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--atlantis);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logout-btn {
        border: none;
        background: transparent;
        color: #e11d48;
        cursor: pointer;
        font-size: 15px;
    }

    body.sidebar-hidden .senvios-sidebar {
        display: none;
    }

    .user-dropdown{
        position:relative;
    }

    .user-pill-btn{
        display:flex;
        align-items:center;
        gap:10px;
        border:none;
        background:var(--loafer);
        border:1px solid var(--deco);
        padding:6px 12px;
        border-radius:24px;
        cursor:pointer;
        font-weight:800;
        color:var(--blue-zodiac);
    }

    .user-menu{
        position:absolute;
        top:60px;
        right:0;
        width:240px;
        background:white;
        border-radius:18px;
        box-shadow:0 15px 40px rgba(0,0,0,.12);
        border:1px solid #e2e8f0;
        display:none;
        overflow:hidden;
        z-index:999;
    }

    .user-menu.show{
        display:block;
    }

    .user-menu a,
    .menu-logout{
        display:flex;
        align-items:center;
        gap:12px;
        width:100%;
        padding:14px 18px;
        text-decoration:none;
        color:#334155;
        background:white;
        border:none;
        cursor:pointer;
        font-size:14px;
    }

    .user-menu a:hover,
    .menu-logout:hover{
        background:#f8fafc;
    }

    .menu-divider{
        height:1px;
        background:#e2e8f0;
    }

    .menu-logout{
        color:#dc2626;
    }

    body.sidebar-hidden .app-main {
        margin-left: 0;
    }

    @media(max-width: 1200px) {
        .date-pill,
        .fx-pill {
            display: none;
        }
    }

    @media(max-width: 768px) {
        .credits-pill,
        .user-name {
            display: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        // =====================================================
        // Pantalla completa
        // =====================================================
        window.toggleFullScreen = function () {

            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }

        };

        // =====================================================
        // Menú usuario
        // =====================================================
        window.toggleUserMenu = function () {

            document
                .getElementById('userMenu')
                .classList
                .toggle('show');

        };

        document.addEventListener('click', function (e) {

            const dropdown = document.querySelector('.user-dropdown');

            if (dropdown && !dropdown.contains(e.target)) {

                document
                    .getElementById('userMenu')
                    ?.classList
                    .remove('show');

            }

        });

        // =====================================================
        // Tipo de cambio Banxico USD/MXN
        // =====================================================
        const fxPill  = document.getElementById('fx-pill');
        const fxValue = document.getElementById('fx-value');

        async function fetchFx() {

            if (!fxPill || !fxValue) {
                return;
            }

            fxPill.classList.add('loading');

            try {

                const response = await fetch('/fx/usd-mxn?t=' + Date.now());

                if (!response.ok) {
                    throw new Error('No se pudo consultar Banxico');
                }

                const json = await response.json();

                if (json.success && json.data) {

                    const rate = Number(json.data.value);
                    const updateDate = json.data.date;

                    fxValue.textContent =
                        '$' + rate.toFixed(4);

                    fxPill.style.borderColor = '#92c832';
                    fxPill.title =
                        'Fuente: ' + json.data.source +
                        '\nFecha FIX Banxico: ' + updateDate +
                        '\nActualización automática cada 5 minutos';
                } else {

                    fxValue.textContent = 'N/D';

                }

            } catch (error) {

                console.error('Error FX:', error);
                fxPill.style.borderColor = '#dc2626';
                fxValue.textContent = 'Error';

            } finally {

                fxPill.classList.remove('loading');

            }

        }

        // Primera carga
        fetchFx();

        // Actualización cada 5 minutos
        setInterval(fetchFx, 300000);

    });
</script>
