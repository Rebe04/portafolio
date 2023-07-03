<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
    <div class="mb-est-48">
        <div class="flex items-center justify-center md:justify-start uppercase gap-est-8">
            <hr class="w-est-24 border-est-5.0 -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.testimonials') }}
            </p>
        </div>
        <h2 class="text-est-48 md:text-est-75 leading-normal text-white font-work text-center md:text-left font-bold">{{ __('layout.testimonial-title') }}</h2>
    </div>
    <div class="w-full overflow-y-hidden gap-est-16 flex lg:py-est-56 flex-nowrap justify-between scrollbar-thin scrollbar-thumb-est-orange scrollbar-track-est-dark-three overflow-y-scroll scrollbar-thumb-rounded-full scrollbar-track-rounded-full">
        @foreach ($testimonials as $testimonial)
            <div class="flex flex-col lg:flex-row w-full items-center p-est-16">
                <div class="flex w-2/12 items-start justify-center">
                    <i class="fa-solid fa-quote-left text-est-105 text-center lg:text-left text-gray-400"></i>
                </div>
                <div class="flex-1 w-[320px] lg:w-[1120px]">
                    <div class="text-gray-300 font-normal text-center lg:text-left text-est-20">
                        {{ $testimonial->content }}
                    </div>
                    <div class="flex w-full mt-est-32 justify-center items-center">
                            <img class="object-cover mx-est-16 rounded-full w-est-64 h-est-64 border-2 border-est-blue" src="{{ Storage::url($testimonial->image->url) }}" alt="{{ $testimonial->client_name }}">
                        <div class="lg:pl-est-32 flex-1">
                            <p class="font-work text-white font-bold text-est-24">{{ $testimonial->client_name }}</p>
                            <p class="font-normal text-gray-400 text-est-16">{{ $testimonial->title }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
