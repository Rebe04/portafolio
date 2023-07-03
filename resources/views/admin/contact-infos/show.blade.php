<x-admin-layout>
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark capitalize">Información de Contacto</h1>
    </div>
    <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
        <div class="overflow-x-scroll overflow-hidden lg:overflow-x-hidden rounded-lg m-5 flex flex-col justify-start items-start p-est-16 w-full border border-est-dark-three lg:w-2/5 lg:mx-auto">
            <p class="text-est-dark mb-est-16"><strong class="font-work">Facebook: </strong>{{ $contactInfo->facebook }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">Instagram: </strong>{{ $contactInfo->instagram }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">Twitter: </strong>{{ $contactInfo->twitter }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">LinkedIn: </strong>{{ $contactInfo->linkedin }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">GitHub: </strong>{{ $contactInfo->github }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">Telefono: </strong>{{ $contactInfo->telefono }}</p>
            <p class="text-est-dark"><strong class="font-work">Whatsapp: </strong>{{ $contactInfo->whatsapp }}</p>
        </div>
    </div>
</x-admin-layout>
