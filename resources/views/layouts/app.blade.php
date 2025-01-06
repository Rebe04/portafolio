<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="Author" lang="es" content="Esteban Benitez">
    <meta name="keywords"
        content="HTML, Desarrollo Web, CSS, JavaScript, Laravel, PHP, Web Developer, Livewire, React, MERN">
    <meta name="description" content="@yield('meta_description', 'Ingeniero de Sistemas, Desarrollador y Diseñador Web Full Stack, Laravel, MERN. Enamorado de la web, del código y de mi trabajo')" <meta name="robots" content="index, follow">
    <meta property="og:image" content="{{ asset('/img/Icon.png') }}" />
    <title>@yield('title', config('app.name'))</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('/img/Icon.png') }}">
    <link rel="shortcut icon" sizes="192x192" href="{{ asset('/img/Icon.png') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    @yield('tailwind')

    <!-- Styles -->
    @livewireStyles
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glider-js/1.7.8/glider.min.css"
        integrity="sha512-YM6sLXVMZqkCspZoZeIPGXrhD9wxlxEF7MzniuvegURqrTGV2xTfqq1v9FJnczH+5OGFl5V78RgHZGaK34ylVg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/themes/prism-okaidia.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">


    <!-- Scripts -->
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://kit.fontawesome.com/ea2e5d7271.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/glider-js/1.7.8/glider.min.js"
        integrity="sha512-AZURF+lGBgrV0WM7dsCFwaQEltUV5964wxMv+TSzbb6G1/Poa9sFxaCed8l8CcFRTiP7FsCgCyOm/kf1LARyxA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://www.google.com/recaptcha/enterprise.js?render=6Lecg54qAAAAAAoMy9PhEojhV8WegAavbzu20tMS"></script>
</head>

<body
    class="relative overflow-y-scroll font-sans antialiased scrollbar-thin scrollbar-thumb-est-orange scrollbar-track-est-dark-three scrollbar-thumb-rounded-full scrollbar-track-rounded-full">
    {{-- <x-jet-banner /> --}}

    <div class="min-h-screen bg-est-dark ">
        @livewire('navigation-menu')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="shadow bg-est-dark">
                <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
        @livewire('footer')
    </div>

    @stack('modals')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/prism.min.js"></script>
    @livewireScripts
</body>

</html>
