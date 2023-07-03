<x-admin-layout>
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark capitalize">Solicitud de contacto de {{ $contactRequest->name }}</h1>
    </div>
    <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
        <div class="overflow-x-scroll overflow-hidden lg:overflow-x-hidden rounded-lg m-5 flex flex-col justify-start items-start p-est-16 w-full border border-est-dark-three lg:w-2/5 lg:mx-auto">
            <p class="text-est-dark mb-est-16"><strong class="font-work">Email: </strong>{{ $contactRequest->email }}</p>
            <p class="text-est-dark mb-est-16"><strong class="font-work">Sujeto: </strong>{{ $contactRequest->subject }}</p>
            <p class="text-est-dark"><strong class="font-work">Mensaje: </strong>{{ $contactRequest->message }}</p>
        </div>
    </div>
</x-admin-layout>
