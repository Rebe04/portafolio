<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('/img/Icon.png') }}">
    <link rel="shortcut icon" sizes="192x192" href="{{ asset('/img/Icon.png') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Styles -->
    @yield('css')
    @livewireStyles
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glider-js/1.7.8/glider.min.css"
        integrity="sha512-YM6sLXVMZqkCspZoZeIPGXrhD9wxlxEF7MzniuvegURqrTGV2xTfqq1v9FJnczH+5OGFl5V78RgHZGaK34ylVg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/themes/prism-okaidia.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Dropzone Styles --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css"
        integrity="sha512-jU/7UFiaW5UBGODEopEqnbIAHOI8fO6T99m7Tsmqs2gkdujByJfkCbbfPSN4Wlqlb9TGnsuC0YgUgWkRBK7B9A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/ea2e5d7271.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/glider-js/1.7.8/glider.min.js"
        integrity="sha512-AZURF+lGBgrV0WM7dsCFwaQEltUV5964wxMv+TSzbb6G1/Poa9sFxaCed8l8CcFRTiP7FsCgCyOm/kf1LARyxA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- Dropzone CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"
        integrity="sha512-U2WE1ktpMTuRBPoCFDzomoIorbOyUv0sP8B+INA3EzNAhehbzED1rOJg6bCqPf/Tuposxb5ja/MAUnC8THSbLQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</head>

<body id="body"
    class="transition-all  bg-est-light duration-700 font-sans antialiased relative scrollbar-thin scrollbar-thumb-est-orange scrollbar-track-est-dark-three overflow-y-scroll scrollbar-thumb-rounded-full scrollbar-track-rounded-full ml-est-80 mt-est-80">
    {{-- <x-jet-banner /> --}}

    <div class="max-h-screen text-decoration-none">

        <header class="w-full h-est-80 bg-est-dark-three flex items-center fixed top-0 z-50 text-right">
            <div class="w-est-50 h-full flex justify-center items-center translate-x-est-8">
                <i id="btn_open" class="fas fa-bars text-est-20 cursor-pointer absolute text-white"></i>
            </div>
            <div class="lex justify-end pr-est-80 fixed right-0 top-est-24">
                <div class="ml-3 relative">
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button
                                    class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                        {{ Auth::user()->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-jet-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-jet-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-jet-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-jet-dropdown-link>
                            @endif

                            <div class="border-t border-gray-100"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-jet-dropdown-link>
                            </form>
                        </x-slot>
                    </x-jet-dropdown>
                </div>
            </div>
        </header>

        <div id="menu_side"
            class="transition-all duration-700 menu_side w-est-80 z-50 h-full bg-est-dark overflow-hidden border-r-[25px] overflow-y-scroll scrollbar-none border-est-dark fixed top-0 left-0 text-white text-est-18">
            <a href="/" target="_blank"
                class="name_page pl-est-24 pr-est-16 py-est-16 flex items-center mt-est-8">
                <img class="w-auto h-est-40 absolute top-est-16 left-2 mr-est-16" src="{{ asset('img/logo.png') }}"
                    alt="logo">

                <h4 class="font-bold text-sm font-work ml-est-64">Esteban Benitez</h4>
            </a>
            <div class="options_menu px-est-24 py-est-16 absolute top-est-80">

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.index') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-home mr-est-16 w-est-16" title="Inicio"></i>
                        <h3 class="font-light font-sans">Inicio</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.posts.index') || request()->routeIs('admin.posts.edit') || request()->routeIs('admin.posts.create') || request()->routeIs('admin.posts.show') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.posts.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-th-large mr-est-16 w-est-16" title="Posts"></i>
                        <h3 class="font-light font-sans">Posts</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.post-categories.index') || request()->routeIs('admin.post-categories.edit') || request()->routeIs('admin.post-categories.create') || request()->routeIs('admin.post-categories.show') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.post-categories.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fa-solid fa-list-ul mr-est-16 w-est-16" title="Categorías de Posts"></i>
                        <h3 class="font-light font-sans">Categorías de Posts</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.tags.index') || request()->routeIs('admin.tags.show') || request()->routeIs('admin.tags.create') || request()->routeIs('admin.tags.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.tags.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fa-solid fa-tags mr-est-16 w-est-16" title="Tags"></i>
                        <h3 class="font-light font-sans">Tags</h3>
                    </div>
                </a>

                <a href="{{ route('admin.skills.index') }}"
                    class="block relative hover:text-est-orange {{ request()->routeIs('admin.skills.index') || request()->routeIs('admin.skills.show') || request()->routeIs('admin.skills.create') || request()->routeIs('admin.skills.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-tasks mr-est-16 w-est-16" title="Skills"></i>
                        <h3 class="font-light font-sans">Skills</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.services.index') || request()->routeIs('admin.services.show') || request()->routeIs('admin.services.create') || request()->routeIs('admin.services.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.services.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-layer-group mr-est-16 w-est-16" title="Servicios"></i>
                        <h3 class="font-light font-sans">Servicios</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.service-categories.index') || request()->routeIs('admin.service-categories.show') || request()->routeIs('admin.service-categories.create') || request()->routeIs('admin.service-categories.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.service-categories.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-th-list mr-est-16 w-est-16" title="Categorías de Servicio"></i>
                        <h3 class="font-light font-sans">Categorías de Servicio</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.jobs.index') || request()->routeIs('admin.jobs.show') || request()->routeIs('admin.jobs.create') || request()->routeIs('admin.jobs.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.jobs.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-briefcase mr-est-16 w-est-16" title="Trabajos"></i>
                        <h3 class="font-light font-sans">Trabajos</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.resources.index') || request()->routeIs('admin.resources.show') || request()->routeIs('admin.resources.create') || request()->routeIs('admin.resources.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.resources.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-book mr-est-16 w-est-16" title="Recursos"></i>
                        <h3 class="font-light font-sans">Recursos</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.resource-categories.index') || request()->routeIs('admin.resource-categories.show') || request()->routeIs('admin.resource-categories.create') || request()->routeIs('admin.resource-categories.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.resource-categories.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-stream mr-est-16 w-est-16" title="Categorías de Recursos"></i>
                        <h3 class="font-light font-sans">Categorías de Recursos</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.testimonials.index') || request()->routeIs('admin.testimonials.show') || request()->routeIs('admin.testimonials.create') || request()->routeIs('admin.testimonials.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.testimonials.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fas fa-users mr-est-16 w-est-16" title="Testimonios"></i>
                        <h3 class="font-light font-sans">Testimonios</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.contact-requests.index') || request()->routeIs('admin.contact-requests.show') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.contact-requests.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fa-solid fa-address-book mr-est-16 w-est-16" title="Solicitudes de Contacto"></i>
                        <h3 class="font-light font-sans">Solicitudes de Contacto</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.contact-infos.index') || request()->routeIs('admin.contact-infos.show') || request()->routeIs('admin.contact-infos.create') || request()->routeIs('admin.contact-infos.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.contact-infos.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fa-regular fa-id-card mr-est-16 w-est-16" title="Información de Contacto"></i>
                        <h3 class="font-light font-sans">Información de contacto</h3>
                    </div>
                </a>

                <a class="block relative hover:text-est-orange {{ request()->routeIs('admin.email-accounts.index') || request()->routeIs('admin.email-accounts.show') || request()->routeIs('admin.email-accounts.create') || request()->routeIs('admin.email-accounts.edit') ? "text-est-orange before:content-[''] before:w-[3px] before:bg-est-orange before:absolute before:h-5/6 before:top-[10%] before:-left-est-24" : '' }} transition-colors duration-300"
                    href="{{ route('admin.email-accounts.index') }}">
                    <div class="option py-est-16 flex items-center relative">
                        <i class="fa-solid fa-at mr-est-16 w-est-16" title="Información de Contacto"></i>
                        <h3 class="font-light font-sans">Newsletter</h3>
                    </div>
                </a>

            </div>
        </div>
        <!-- Page Content -->
        <main class="p-est-32 overflow-hidden flex-1">
            {{ $slot }}
        </main>
    </div>

    @stack('modals')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/prism.min.js"></script>
    @yield('js')

    @livewireScripts
</body>

</html>
