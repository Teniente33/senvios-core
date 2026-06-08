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
            ${{ number_format((float) optional(auth()->user()?->wallet)->balance, 2) }}
        </span>

        @auth
            @php
                $unreadNotifications = auth()->user()
                    ->unreadNotifications()
                    ->latest()
                    ->limit(6)
                    ->get();

                $unreadCount = auth()->user()
                    ->unreadNotifications()
                    ->count();
            @endphp

            <div class="notification-wrapper" style="position:relative;">

                <button
                    type="button"
                    onclick="document.getElementById('notificationsDropdown').classList.toggle('show')"
                    style="
                height:48px;
                width:48px;
                border-radius:16px;
                border:1px solid #dbe5f0;
                background:#fff;
                position:relative;
                font-weight:900;
            "
                >
                    🔔

                    @if($unreadCount > 0)
                        <span style="
                    position:absolute;
                    top:-6px;
                    right:-6px;
                    min-width:22px;
                    height:22px;
                    background:#ef4444;
                    color:#fff;
                    border-radius:999px;
                    font-size:12px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-weight:900;
                ">
                    {{ $unreadCount }}
                </span>
                    @endif
                </button>

                <div
                    id="notificationsDropdown"
                    style="
                display:none;
                position:absolute;
                right:0;
                top:58px;
                width:360px;
                background:#fff;
                border:1px solid #e7edf5;
                border-radius:20px;
                box-shadow:0 18px 40px rgba(15,23,42,.16);
                z-index:9999;
                overflow:hidden;
            "
                >
                    <div style="
                padding:16px 18px;
                border-bottom:1px solid #edf2f7;
                display:flex;
                justify-content:space-between;
                align-items:center;
            ">
                        <strong style="color:#081c3a;">
                            Notificaciones
                        </strong>

                        @if($unreadCount > 0)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button
                                    type="submit"
                                    style="
                                border:none;
                                background:transparent;
                                color:#ff6b00;
                                font-size:12px;
                                font-weight:900;
                            "
                                >
                                    Marcar todas
                                </button>
                            </form>
                        @endif
                    </div>

                    @forelse($unreadNotifications as $notification)
                        <form
                            method="POST"
                            action="{{ route('notifications.read', $notification->id) }}"
                            style="margin:0;"
                        >
                            @csrf

                            <button
                                type="submit"
                                style="
                            width:100%;
                            text-align:left;
                            padding:15px 18px;
                            border:none;
                            background:#fff;
                            border-bottom:1px solid #f1f5f9;
                        "
                            >
                                <div style="
                            font-weight:900;
                            color:#081c3a;
                            margin-bottom:4px;
                        ">
                                    {{ $notification->data['title'] ?? 'Notificación' }}
                                </div>

                                <div style="
                            color:#64748b;
                            font-size:13px;
                            line-height:1.4;
                        ">
                                    {{ $notification->data['message'] ?? '' }}
                                </div>

                                <div style="
                            color:#94a3b8;
                            font-size:12px;
                            margin-top:6px;
                        ">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </div>
                            </button>
                        </form>
                    @empty
                        <div style="
                    padding:24px;
                    text-align:center;
                    color:#64748b;
                ">
                            No tienes notificaciones nuevas.
                        </div>
                    @endforelse
                </div>
            </div>

            <style>
                #notificationsDropdown.show{
                    display:block !important;
                }
            </style>
        @endauth

        <button class="top-icon-btn" onclick="toggleFullScreen()" title="Pantalla completa">
            <i class="fas fa-expand-arrows-alt"></i>
        </button>

        <div class="user-dropdown">

            <button
                type="button"
                class="user-pill"
                onclick="toggleUserMenu()">

        <span class="user-icon">
            <i class="fas fa-user"></i>
        </span>

                <span class="user-name">
            {{ auth()->user()->name }}
        </span>

                <i class="fa-solid fa-chevron-down"></i>

            </button>

            <div class="user-menu" id="userMenu">

                <a href="{{ route('profile.edit') }}">
                    <i class="fa-solid fa-user"></i>
                    Mi Perfil
                </a>

                <a href="#">
                    <i class="fa-solid fa-gear"></i>
                    Configuración
                </a>

                <a href="#">
                    <i class="fa-solid fa-bell"></i>
                    Notificaciones
                </a>

                <a href="#">
                    <i class="fa-solid fa-ticket"></i>
                    Soporte
                </a>

                <hr>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="logout-link">

                        <i class="fa-solid fa-power-off"></i>
                        Cerrar sesión

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>

<style>

    .user-dropdown{
        position:relative;
    }

    .user-menu{
        position:absolute;
        right:0;
        top:58px;
        width:240px;
        background:white;
        border:1px solid #e5e7eb;
        border-radius:18px;
        box-shadow:0 20px 45px rgba(0,0,0,.12);
        display:none;
        overflow:hidden;
        z-index:999;
    }

    .user-menu.show{
        display:block;
    }

    .user-menu a,
    .user-dropdown{
        position:relative;
    }

    .user-menu{
        position:absolute;
        right:0;
        top:58px;
        width:240px;
        background:white;
        border:1px solid #e5e7eb;
        border-radius:18px;
        box-shadow:0 20px 45px rgba(0,0,0,.12);
        display:none;
        overflow:hidden;
        z-index:999;
    }

    .user-menu.show{
        display:block;
    }

    .user-menu a,
    .logout-link{
        width:100%;
        display:flex;
        align-items:center;
        gap:10px;
        padding:14px 18px;
        border:none;
        background:white;
        color:#081c3a;
        text-decoration:none;
        cursor:pointer;
    }
    .logout-link:hover{
        background:#fef2f2;
        color:#b91c1c;
    }


    .user-menu a:hover,


    .user-menu hr{
        border:none;
        border-top:1px solid #eef2f7;
        margin:0;
    }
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
            const res  = await fetch('/api/fx/usd-mxn');
            const data = await res.json();

            const fx = data.data ?? data;
            const value = fx.value ?? fx.venta;

            if (value) {
                fxValue.textContent = parseFloat(value).toFixed(2);
                fxPill.title = `Fuente: ${fx.source ?? 'N/D'}\nActualizado: ${fx.date ?? fx.fecha ?? '—'}`;
            } else {
                fxValue.textContent = 'N/D';
            }
        } catch {
            fxValue.textContent = 'error';
        } finally {
            fxPill.classList.remove('loading');
        }
    }

    fetchFx();                          // al cargar la página
    setInterval(fetchFx, 5 * 60 * 1000); // refresca cada 5 min





    function toggleUserMenu() {

        document
            .getElementById('userMenu')
            .classList
            .toggle('show');
    }

    document.addEventListener('click', function (e) {

        const dropdown =
            document.querySelector('.user-dropdown');

        if (
            dropdown &&
            !dropdown.contains(e.target)
        ) {
            document
                .getElementById('userMenu')
                ?.classList
                .remove('show');
        }

    });
</script>
