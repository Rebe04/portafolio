<div>
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border-est-5.0 -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.works') }}
            </p>
        </div>
        <h2 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">{{ __('layout.portfolio') }}</h2>

    </div>
    <div class="glider-contain px-est-24 md:px-0">
        <div class="glider mb-est-24">
            @foreach ($jobs as $job)
            <div class="ml-[2px]">
                <a class="relative" href="{{ route('job.show', $job) }}">
                    <div class="absolute bottom-0 w-full h-full bg-est-orange flex justify-center items-center opacity-0 hover:opacity-80 transition duration-300 ease-out hover:ease-in top-0"><p class="text-est-105 font-extralight text-est-dark">+</p></div>
                    <img class="object-cover h-est-352 w-full" src="{{ Storage::url($job->images()->first()->url) }}" alt="{{ $job->name }}">
                </a>
                <p class="text-center text-est-20 p-0 mt-est-16 text-white font-work font-bold">
                    {{ $job->client_name }}
                </p>
                <p class="text-center text-est-14 p-0 mt-est-8 text-gray-400 uppercase font-normal">
                    {{ $job->serviceCategory($job->service_category)->first()->name }}
                </p>
            </div>
            @endforeach
        </div>

        <button aria-label="Previous" class="glider-prev ml-est-32"><i class="fa-solid text-est-orange fa-circle-chevron-left"></i></button>
        <button aria-label="Next" class="glider-next mr-est-32"><i class="fa-solid text-est-orange fa-circle-chevron-right"></i></button>
        <div role="tablist" class="dots"></div>
    </div>
</div>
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
            responsive: [
                {
                    breakpoint: 640,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                    }
                },
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3.5,
                        slidesToScroll: 1,
                    }
                },
                {
                    breakpoint: 1280,
                    settings: {
                        slidesToShow: 4,
                        slidesToScroll: 2,
                    }
                },
            ]
        });
    </script>
@endpush
