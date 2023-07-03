<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max bg-est-dark-two">
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border-est-0.5 -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.what-i-do') }}
            </p>
        </div>
        <h2 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">{{ __('layout.services') }}</h2>
    </div>
    <div class="grid grid-cols-1 mx-est-24 md:mx-0 md:grid-cols-3 gap-est-4">
        @foreach ($services as $service)
            <div x-data="{ hover{{ $service->id }}: false }" x-on:mouseover="hover{{ $service->id }} = true" x-on:mouseout="hover{{ $service->id }} = false" class="p-est-56 md:p-est-32 bg-est-dark-three h-auto hover:bg-transparent hover:border-b-est-0.5 border-transparent hover:border-est-orange transition duration-300 ease-out hover:ease-in">
                <div class="flex justify-start mb-est-32">
                    <i class="{{ $service->icon }} text-est-48 text-gray-400 opacity-30"></i>
                </div>
                <div class="text-white">
                    <h3 x-bind:class="{'text-est-orange': hover{{ $service->id }}}" class="text-est-28 font-work font-bold leading-8">{{ $service->name }}</h3>
                </div>
                <div class="text-est-20 text-gray-400 mt-est-16">
                   {!!$service->content!!}
                </div>
            </div>
        @endforeach
    </div>
    <div class="w-full flex flex-col md:flex-row justify-between items-center mt-est-128">
        <div class="w-10/12 md:w-6/12">
            <p class="font-work font-bold text-est-48 leading-none text-gray-400">
                {!! __('layout.work-together') !!}
            </p>
        </div>
        <div class="flex justify-end w-full mt-est-32 md:mt-0">
            <a href="#contact" class="bg-est-orange font-normal text-est-20 px-est-32 py-est-16 rounded-sm border-est-0.5 border-transparent text-white hover:bg-transparent hover:border-gray-400">
                {{ __('layout.hire-me') }}
            </a>
        </div>
    </div>
</div>
