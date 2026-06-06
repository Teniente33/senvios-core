<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Senvios · 123Vuela</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --celery: #98c250;
            --bay-of-many: #2d3f92;
            --casper: #afb8d3;
            --blue-zodiac: #111d48;
            --deco: #c6df9a;
            --loafer: #eff5e7;
            --waikawa-gray: #596699;
            --sushi: #77a33f;
            --atlantis: #92c832;
            --orange: #ff6b00;
            --bg: #f5f7fb;
            --border: #dfe6f1;
            --text: #071b3a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .app-main {
            flex: 1;
            min-width: 0;
            margin-left: 250px;
        }

        .app-content {
            padding: 28px 34px;
        }

        @media(max-width: 992px) {
            .app-main {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
    @vite([
       'resources/css/app.css',
       'resources/js/app.js'
   ])

    @livewireStyles

</head>

<body>

<div class="app-shell">

    @include('components.sidebar')

    <div class="app-main">
        @include('components.topbar')

        <main class="app-content">
            @yield('content')
        </main>
    </div>

</div>

@stack('scripts')


<script>
    document.addEventListener(
        'fullscreenchange',
        () => {

            if (!document.fullscreenElement) {

                sessionStorage.removeItem(
                    'senvios_fullscreen'
                );

            }

        }
    );
</script>


</body>
</html>
