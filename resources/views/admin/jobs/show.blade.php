<x-admin-layout>
    <article class="w-full bg-est-dark shadow-lg shadow-est-dark max-w-est-max mx-auto rounded-lg px-est-48">
        <div class="py-est-104">
            <div class="text-center">
                <p class="text-est-14 text-gray-400">
                    {{ $job->serviceCategory->name }}
                </p>
                <h1 class="text-est-36 text-white font-work font-bold">
                    {{ $job->project_name }}
                </h1>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-est-24 pb-est-80">
            <div class="md:col-span-8">
                <div class="glider-contain px-est-24 md:px-0">
                    <div class="glider mb-est-24">
                        @foreach ($job->images as $image)
                        <div>
                            <img class="object-cover rounded-md w-full h-est-400" src="{{ Storage::url($image->url) }}" alt="{{ $job->project_name }}">
                        </div>
                        @endforeach
                    </div>
    
                    <button aria-label="Previous" class="glider-prev ml-est-32 mt-est-40"><i class="fa-solid text-est-orange fa-circle-chevron-left"></i></button>
                    <button aria-label="Next" class="glider-next mr-est-32 mt-est-40"><i class="fa-solid text-est-orange fa-circle-chevron-right"></i></button>
                    <div role="tablist" class="dots"></div>
                </div>
                <div class="my-est-40 text-justify text-gray-400 text-est-16">
                    <p class="leading-relaxed">
                        {{ $job->description }}
                    </p>
                </div>
                <div class="my-est-40 grid grid-cols-1 md:grid-cols-2">
                    <div class="p-est-16">
                        <p class="text-center md:text-left">
                            <i class="fa-solid fa-magnifying-glass text-white"></i> <span class="ml-est-16 font-work font-bold text-est-20 text-white">{{ __('layout.research') }}</span>
                        </p>
                        <p class="leading-relaxed mt-est-16 text-gray-400 text-justify md:text-left">
                            {{ $job->research }}
                        </p>
                    </div>
                    <div class="p-est-16">
                        <p class="text-center md:text-left">
                            <i class="fa-regular fa-clone text-white"></i> <span class="ml-est-16 font-work font-bold text-est-20 text-white">{{ __('layout.wireframing') }}</span>
                        </p>
                        <p class="leading-relaxed mt-est-16 text-gray-400 text-justify md:text-left">
                            {{ $job->wireframing }}
                        </p>
                    </div>
                    <div class="p-est-16">
                        <p class="text-center md:text-left">
                            <i class="fa-solid fa-table-columns text-white"></i> <span class="ml-est-16 font-work font-bold text-est-20 text-white">{{ __('layout.design') }}</span>
                        </p>
                        <p class="leading-relaxed mt-est-16 text-gray-400 text-justify md:text-left">
                            {{ $job->design }}
                        </p>
                    </div>
                    <div class="p-est-16">
                        <p class="text-center md:text-left">
                            <i class="fa-solid fa-code text-white"></i> <span class="ml-est-16 font-work font-bold text-est-20 text-white">{{ __('layout.development') }}</span>
                        </p>
                        <p class="leading-relaxed mt-est-16 text-gray-400 text-justify md:text-left">
                            {{ $job->development }}
                        </p>
                    </div>
                    <div class="p-est-16 flex justify-center">
                        <div>
                            <img class="w-full h-est-248 object-cover" src="{{ Storage::url($job->images->random()->url) }}" alt="">
                        </div>
                    </div>
                    <div class="w-full p-est-16">
                        <p class="text-center md:text-left">
                            <i class="fa-solid fa-laptop-code text-white"></i> <span class="ml-est-16 font-work font-bold text-est-20 text-white">{{ __('layout.final-delivery') }}</span>
                        </p>
                        <p class="leading-relaxed mt-est-16 text-gray-400 text-justify md:text-left">
                            {{ $job->final_delivery }}
                        </p>
                    </div>
                </div>
            </div>
            <aside class="md:col-span-4 mx-auto">
                <div class="w-full overflow-hidden rounded-md bg-est-dark-two p-est-24">
                    <div class="w-full flex items-center gap-est-48 justify-between">
                        <p class="text-est-16 text-white uppercase">
                            {{ __('layout.created') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ date("jS F, Y", strtotime($job->created)) }}
                        </p>
                    </div>
                    <div class="w-full flex items-center gap-est-48 justify-between mt-est-32">
                        <p class="text-est-16 text-white uppercase">
                            {{ __('layout.budget') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ $job->budget }}
                        </p>
                    </div>
                    <div class="w-full flex items-center gap-est-48 justify-between mt-est-32">
                        <p class="text-est-16 text-white uppercase">
                            {{ __('layout.category') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ $job->serviceCategory->name }}
                        </p>
                    </div>
                    <div class="w-full flex items-center gap-est-48 justify-between mt-est-32">
                        <p class="text-est-16 text-white uppercase">
                            {{ __('layout.client_name') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ $job->client_name }}
                        </p>
                    </div>
                    <div class="w-full flex items-center gap-est-48 justify-between mt-est-32">
                        <p class="font-work font-bold text-est-16 text-white uppercase">
                            {{ __('layout.duration') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ $job->duration }}
                        </p>
                    </div>
                    <div class="w-full flex items-center gap-est-48 justify-between mt-est-32">
                        <p class="text-est-16 text-white uppercase">
                            {{ __('layout.technologies') }}:
                        </p>
                        <p class="text-est-12 font-bold text-white uppercase">
                            {{ $job->technologies }}
                        </p>
                    </div>
                    @if($job->demo_link != null)
                        <div class="w-full flex justify-end mt-est-48">
                            <a href="#" class="bg-est-orange font-normal text-est-18 px-est-16 py-est-8 rounded-sm border-est-0.5 border-transparent text-white hover:bg-transparent hover:border-gray-400">
                                {{ __('layout.demo_link') }}
                            </a>
                        </div>
                    @endif
                </div>
    
                <div class="bg-est-dark-two mt-est-48 p-est-32 rounded-md">
                    <p class="text-white font-work font-bold text-est-24 text-center">{{ __('layout.have-any-project') }}</p>
                    <div class="flex justify-center">
                        <a class="hover:bg-est-orange font-normal text-est-20 px-est-32 py-est-8 mt-est-24 rounded-sm hover:border-transparent text-white bg-transparent cursor-pointer border-est-0.5 border-gray-400" href="#">{{ __('layout.contact-me') }}</a>
                    </div>
                </div>
            </aside>
        </div>
    </article>
    @push('modals')
        <script>
            new Glider(document.querySelector('.glider'), {
                slidesToShow: 1,
                slidesToScroll: 1,
                draggable: true,
                dots: '.dots',
                arrows: {
                    prev: '.glider-prev',
                    next: '.glider-next'
                },
            });
        </script>
    @endpush
    </x-app-layout>
    