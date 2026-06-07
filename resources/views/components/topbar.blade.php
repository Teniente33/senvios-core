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
            USD/MXN: <strong id="fx-value">...</strong>
        </span>

        <span class="credits-pill">
            <i class="fas fa-coins"></i>
            $0.00
        </span>

        <button class="top-icon-btn" onclick="toggleFullScreen()" title="Pantalla completa">
            <i class="fas fa-expand-arrows-alt"></i>
        </button>

        <div class="user-pill">
            <span class="user-icon">
                <i class="fas fa-user"></i>
            </span>

            <span class="user-name">
                {{ auth()->user()->name ?? 'Administrator' }}
            </span>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button class="logout-btn" title="Cerrar sesión">
                    <i class="fa-solid fa-power-off"></i>
                </button>
            </form>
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
    function toggleFullScreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }

    // ── FX USD/MXN ────────────────────────────────────────────────
    const fxPill  = document.getElementById('fx-pill');
    const fxValue = document.getElementById('fx-value');

    async function fetchFx() {

        fxPill.classList.add('loading');

        try {

            const response = await fetch('/api/fx/usd-mxn');
            const json = await response.json();

            if (json.success && json.data) {

                fxValue.textContent =
                    parseFloat(json.data.value).toFixed(4);

                fxPill.title =
                    `Fuente: ${json.data.source}
Fecha: ${json.data.date}`;

            } else {

                fxValue.textContent = 'N/D';

            }

        } catch (error) {

            console.error(error);
            fxValue.textContent = 'error';

        } finally {

            fxPill.classList.remove('loading');

        }

    }

    fetchFx();                          // al cargar la página
    setInterval(fetchFx, 5 * 60 * 1000); // refresca cada 5 min
</script>
