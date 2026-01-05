    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">

            <title>@yield('title',"Unkown Page")</title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
                <style type="text/tailwindcss">
                @theme {
                    --color-clifford: #da373d;
                }
                </style>
            <!-- Fonts -->
            <link rel="preconnect" href="https://fonts.bunny.net">
            <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

            <!-- Styles / Scripts -->
            @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
                @vite(['resources/css/app.css', 'resources/js/app.js'])
            @else
                
            @endif
        </head>
        <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-white border-white">
            
            @include("layout.navbar")
                <div class="min-h-screen">
                    @yield("content")
                </div>
            @include("layout.footer")

            @if (Route::has('login'))
                <div class="h-14.5 hidden lg:block"></div>
            @endif
        </body>
    </html>
