<x-admin-layout>
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark">Dashboard</h1>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-est-16">
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $posts }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Posts creados</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $jobs }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Proyectos creados</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $services }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Servicios creados</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $contactRequest }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Solicitudes de contacto recibidas</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $emailAccounts }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Emails suscritos al newsletter</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $skills }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Skills creadas</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $testimonials }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Testimonios creados</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $postCategories }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Categorías de post creadas</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $serviceCategories }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Categorías de servicio creadas</p>
        </div>
        <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:rotate-1">
            <h2 class="font-work text-7xl font-bold text-est-blue">
                {{ $tags }}
            </h2>
            <p class="font-sans text-xl font-bold text-est-dark">Tags creadas</p>
        </div>
    </div>

    <div class="w-full flex justify-between items-center my-est-40">
        <h2 class="font-work text-2xl font-bold text-est-dark-two">Accesos directos</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-est-16">
        <a href="{{ route('admin.posts.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nuevo Post</p>
            </div>
        </a>
        <a href="{{ route('admin.post-categories.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nueva Categoría de Post</p>
            </div>
        </a>
        <a href="{{ route('admin.tags.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nueva Tag</p>
            </div>
        </a>
        <a href="{{ route('admin.skills.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nueva Skill</p>
            </div>
        </a>
        <a href="{{ route('admin.services.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nuevo Servicio</p>
            </div>
        </a>
        <a href="{{ route('admin.service-categories.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nueva Categoría de Servicio</p>
            </div>
        </a>
        <a href="{{ route('admin.testimonials.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nuevo Testimonio</p>
            </div>
        </a>
        <a href="{{ route('admin.posts.create') }}">
            <div class="shadow rounded-lg bg-est-dark hover:bg-est-orange border border-gray-200 w-full p-est-16 text-center duration-300 origin-center hover:scale-105">
                <h2 class="font-work text-7xl font-bold text-white">
                    +
                </h2>
                <p class="font-sans text-xl font-bold text-white">Nuevo Post</p>
            </div>
        </a>
    </div>
</x-admin-layout>
