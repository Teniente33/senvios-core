<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="manifest" href="/manifest.webmanifest">
        <meta name="theme-color" content="#2563eb">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Senvios">
        <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
        <link rel="icon" type="image/png" href="/favicon.png">

        <title>{{ config('app.name', 'Senvios') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            html, body { max-width: 100%; overflow-x: hidden; overflow-x: clip; }
            body { font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif; }
            h1, h2, h3 { font-family: "Sora", system-ui, sans-serif; }
            a { color: #2563eb; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0"
             style="background:
                radial-gradient(900px 420px at 10% 0%, rgba(37, 99, 235, .14), transparent 60%),
                radial-gradient(900px 420px at 90% 100%, rgba(236, 72, 153, .12), transparent 60%),
                linear-gradient(160deg, #f8fafc 0%, #f1f0ff 100%);">
            <div>
                <a href="/" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                    <span style="width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#2563eb,#7c3aed 55%,#ec4899);display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:20px;box-shadow:0 10px 24px rgba(124,58,237,.3);">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </span>
                    <span style="font-family:'Sora',sans-serif;font-weight:800;font-size:20px;color:#0f172a;">Senvios</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-lg"
                 style="border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 18px 40px rgba(15,23,42,.08);">
                {{ $slot }}
            </div>
        </div>
        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
        <meta http-equiv="Pragma" content="no-cache">
        <meta http-equiv="Expires" content="0">
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/sw.js').catch(function () {});
                });
            }
            // Evita tokens CSRF obsoletos al restaurar la página desde bfcache (móvil).
            window.addEventListener('pageshow', function (e) {
                if (e.persisted) window.location.reload();
            });
        </script>
        @include('partials.password-ui')
        @include('partials.ui-feedback')
    </body>
</html>
