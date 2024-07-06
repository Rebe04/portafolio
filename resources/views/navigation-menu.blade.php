<div class="sticky top-0 z-30 w-full z-100">
    <nav x-data="{ open: false }" class="bg-est-dark">
        <!-- Primary Navigation Menu -->
        <div class="sticky mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max py-est-16">
            <div class="flex justify-between h-16">
                <div class="flex flex-1">
                    <!-- Logo -->
                    <div class="flex items-center shrink-0">
                        <a href="{{ route('inicio') }}">
                            <x-jet-application-mark class="block w-auto h-9" />
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div
                        class="hidden lg:w-full md:space-x-est-16 space-x-est-24 md:ml-10 md:flex md:justify-center menu">
                        @if (request()->routeIs('inicio'))
                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 selected hover:text-orange-300 focus:text-gray-300"
                                href="#home">
                                {{ __('layout.home') }}
                            </a>
                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="#about-me">
                                {{ __('layout.about') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="#skills">
                                {{ __('layout.skills') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="#services">
                                {{ __('layout.services') }}
                            </a>

                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('job.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="#portfolio">
                                {{ __('layout.portfolio') }}
                            </a>

                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('posts.show') || request()->routeIs('posts.index') || request()->routeIs('post-categories.show') || request()->routeIs('tags.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="#blog">
                                {{ __('layout.blog') }}
                            </a>

                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('resources.show') || request()->routeIs('resources.index') || request()->routeIs('post-categories.show') || request()->routeIs('tags.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="{{ route('resources.index') }}">
                                {{ __('layout.resources') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="#contact">
                                {{ __('layout.contact') }}
                            </a>
                        @else
                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="{{ route('inicio') }}">
                                {{ __('layout.home') }}
                            </a>
                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="{{ env('APP_URL') . '#about-me' }}">
                                {{ __('layout.about') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="{{ env('APP_URL') . '#skills' }}">
                                {{ __('layout.skills') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="{{ env('APP_URL') . '#services' }}">
                                {{ __('layout.services') }}
                            </a>

                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('job.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="{{ env('APP_URL') . '#portfolio' }}">
                                {{ __('layout.portfolio') }}
                            </a>

                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('posts.show') || request()->routeIs('posts.index') || request()->routeIs('post-categories.show') || request()->routeIs('tags.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="{{ env('APP_URL') . '#blog' }}">
                                {{ __('layout.blog') }}
                            </a>
                            <a class="inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal {{ request()->routeIs('resources.show') || request()->routeIs('resources.index') || request()->routeIs('post-categories.show') || request()->routeIs('tags.show') ? 'selected' : '' }} leading-5 text-white hover:text-orange-300 focus:text-gray-300 transition"
                                href="{{ route('resources.index') }}">
                                {{ __('layout.resources') }}
                            </a>

                            <a class="inline-flex items-center px-1 pt-1 font-sans font-normal leading-5 text-white transition text-est-18 hover:text-orange-300 focus:text-gray-300"
                                href="#contact">
                                {{ __('layout.contact') }}
                            </a>
                        @endif


                    </div>
                </div>
                <div class="items-center justify-end hidden w-1/6 lg:flex space-x-est-16">
                    <a href="{{ env('FACEBOOK_LINK') }}" target="_blank">
                        <i class="text-gray-400 fa-brands fa-facebook hover:text-gray-200 text-est-28"></i>
                    </a>
                    <a href="{{ env('TWITTER_LINK') }}" target="_blank">
                        <i class="text-gray-400 fa-brands fa-twitter hover:text-gray-200 text-est-28"></i>
                    </a>
                    <a href="{{ env('INSTAGRAM_LINK') }}" target="_blank">
                        <i class="text-gray-400 fa-brands fa-instagram hover:text-gray-200 text-est-28"></i>
                    </a>
                </div>



                <!-- Hamburger -->
                <div class="flex items-center -mr-2 md:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 text-gray-400 transition rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                        <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{ 'block': open, 'hidden': !open }" class="hidden md:hidden">
            <div class="pt-2 pb-3 space-y-1">
                @if (request()->routeIs('inicio'))
                    <x-jet-responsive-nav-link href="#home">
                        {{ __('layout.home') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#about-me">
                        {{ __('layout.about') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#skills">
                        {{ __('layout.skills') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#services">
                        {{ __('layout.services') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#portfolio">
                        {{ __('layout.portfolio') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#blog">
                        {{ __('layout.blog') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ route('resources.index') }}">
                        {{ __('layout.resources') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#contact">
                        {{ __('layout.contact') }}
                    </x-jet-responsive-nav-link>
                @else
                    <x-jet-responsive-nav-link href="{{ route('inicio') }}">
                        {{ __('layout.home') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ env('APP_URL') . '#about-me' }}">
                        {{ __('layout.about') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ env('APP_URL') . '#skills' }}">
                        {{ __('layout.skills') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ env('APP_URL') . '#services' }}">
                        {{ __('layout.services') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ env('APP_URL') . '#portfolio' }}">
                        {{ __('layout.portfolio') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ env('APP_URL') . '#blog' }}">
                        {{ __('layout.blog') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="{{ route('resources.index') }}">
                        {{ __('layout.resources') }}
                    </x-jet-responsive-nav-link>
                    <x-jet-responsive-nav-link href="#contact">
                        {{ __('layout.contact') }}
                    </x-jet-responsive-nav-link>
                @endif
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                @auth
                    <div class="flex items-center px-4">
                        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <div class="mr-3 shrink-0">
                                <img class="object-cover w-10 h-10 rounded-full"
                                    src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                            </div>
                        @endif

                        <div>
                            <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <!-- Account Management -->
                        <x-jet-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                            {{ __('Profile') }}
                        </x-jet-responsive-nav-link>

                        @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                            <x-jet-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                                {{ __('API Tokens') }}
                            </x-jet-responsive-nav-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf

                            <x-jet-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                {{ __('Log Out') }}
                            </x-jet-responsive-nav-link>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

</div>

@push('modals')
    <script>
        const menuLinks = document.querySelectorAll('.menu a[href^="#"]')
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const id = entry.target.getAttribute('id');
                const menuLink = document.querySelector(`.menu a[href="#${id}"]`)


                if (entry.isIntersecting) {
                    document.querySelector(".menu a.selected").classList.remove('selected');
                    menuLink.classList.add("selected");
                }
            })
        }, {
            rootMargin: "-30% 0px -70% 0px"
        })

        menuLinks.forEach(menuLink => {
            const hash = menuLink.getAttribute("href");
            const target = document.querySelector(hash);

            if (target) {
                observer.observe(target);
            }
        })
    </script>
@endpush
