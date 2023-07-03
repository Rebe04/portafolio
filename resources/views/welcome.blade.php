<x-app-layout>
    <section id="home" class="pb-est-144 mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max grid grid-cols-1 lg:grid-cols-5 mt-est-136">
        <div class="lg:col-span-2 mx-auto lg:mx-0">
            <div id="banner-image" class="px-est-8 h-est-440 md:h-est-608">
                <img class="w-full h-full object-cover" src="{{ asset('img/img-banner.JPG') }}" alt="Esteban Benitez">
            </div>
        </div>
        <div class="flex lg:col-span-3 flex-col justify-center items-center lg:items-start lg:ml-est-64 mt-est-56 mx-auto relative">
            <span class="text-est-60 md:text-est-120 font-bold text-white opacity-5 absolute top-[23%] md:top-[34%]">Benitez</span>
            <div class="flex items-center gap-est-8">
                <hr class="w-est-24 border -mt-est-8 border-est-orange">
                <p class="font-normal text-est-24 text-est-orange">
                    {{ __('layout.web-developer') }}
                </p>
            </div>
            <h1 class="font-work font-bold text-est-48 md:text-est-95 leading-none tracking-tight text-white mt-est-24">
                Esteban <br> Benitez.
            </h1>
            <p class="font-medium text-est-20 text-gray-400 mt-est-24 w-4/5">
                Ingeniero de Sistemas, Desarrollador y Diseñador Web Full Stack, Laravel, MERN. Enamorado de la web, del código y de mi trabajo
            </p>

            <a class="mt-est-48 border-est-0.5 capitalize border-gray-500 px-est-40 py-est-8 text-est-20 rounded-sm text-white hover:bg-est-orange hover:border-transparent" href="#about-me">
                {{ __('layout.about') }}
            </a>
        </div>
    </section>
    <section class="bg-est-dark-two" id="about-me">
        @include('about-me.about-me')
    </section>

    <section class="bg-est-dark-two pb-est-80" id="skills">
        @livewire('skill-component')
    </section>

    <section class="bg-est-dark-two py-est-80" id="services">
        @livewire('services')
    </section>

    <section class="py-est-80" id="portfolio">
        @livewire('portfolio-slider')
    </section>

    <section class="py-est-80 bg-est-dark-two" id="testimonials">
        @livewire('testimonials')
    </section>

    <section class="py-est-80 bg-est-dark-two" id="blog">
        @livewire('blog-home')
    </section>

    <section class="py-est-80" id="contact">
        @livewire('contact-home')
    </section>

</x-app-layout>
