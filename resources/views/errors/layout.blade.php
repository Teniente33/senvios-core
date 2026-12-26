<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Error') · Senvios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: #0f172a;
            background:
                radial-gradient(640px 440px at 8% 0%, rgba(37, 99, 235, .12), transparent 62%),
                radial-gradient(620px 480px at 96% 100%, rgba(124, 58, 237, .12), transparent 62%),
                #f8fafc;
        }
        .sv-error-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 34px 30px;
            text-align: center;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .10);
        }
        .sv-error-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            box-shadow: 0 10px 24px rgba(124, 58, 237, .28);
        }
        .sv-error-code {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #7c3aed;
            margin-bottom: 6px;
        }
        h1 { font-size: 24px; font-weight: 800; margin: 0 0 8px; }
        p { font-size: 14.5px; line-height: 1.55; color: #64748b; margin: 0 0 22px; }
        .sv-error-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .sv-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 20px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            color: #fff;
            box-shadow: 0 6px 16px rgba(124, 58, 237, .28);
        }
        .sv-btn.secondary {
            background: #f5f3ff;
            color: #5b21b6;
            border: 1px solid #ddd6fe;
            box-shadow: none;
        }
        .sv-btn:hover { filter: brightness(.97); }
    </style>
</head>
<body>
    <main class="sv-error-card" role="main">
        <div class="sv-error-icon"><i class="@yield('icon', 'fa-solid fa-triangle-exclamation')" aria-hidden="true"></i></div>
        <div class="sv-error-code">@yield('code', 'Error')</div>
        <h1>@yield('heading', 'Algo salió mal')</h1>
        <p>@yield('message', 'Intenta de nuevo en unos momentos.')</p>
        <div class="sv-error-actions">
            <a class="sv-btn" href="{{ url('/') }}"><i class="fa-solid fa-house" aria-hidden="true"></i> Ir al inicio</a>
            <button type="button" class="sv-btn secondary" onclick="window.location.reload()"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Reintentar</button>
        </div>
    </main>
</body>
</html>
