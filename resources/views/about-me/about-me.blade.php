<div class="grid grid-cols-1 md:grid-cols-8 mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max pt-est-160 pb-est-160 bg-est-dark-two">
    <div>
        <div class="flex items-center justify-center md:justify-start gap-est-8">
            <hr class="w-est-24 border border-white -mt-est-8">
            <p class="font-bold font-work text-est-28 text-white">
                {{ __('layout.myself') }}
            </p>
        </div>
    </div>
    <div class="col-span-3 mx-est-24">
        <p class="text-normal text-est-20 text-justify md:text-left leading-normal text-gray-400">
            {!! __('layout.miself-content') !!}
        </p>
    </div>

    <div class="mt-est-56 md:mt-0">
        <div class="flex items-center justify-center md:justify-start gap-est-8">
            <hr class="w-est-24 border border-white -mt-est-8">
            <p class="font-bold font-work text-est-28 text-white">
                {{ __('layout.skills') }}
            </p>
        </div>
    </div>

    <div class="col-span-3 mx-est-24 md:mx-0 md:ml-est-24">
        <p class="text-normal text-est-20 text-justify md:text-left leading-normal text-gray-400">
            {!! __('layout.skill-content') !!}
        </p>
        <ul class="mt-est-24">
            <li class="text-est-20">
                <i class="fa-solid fa-check text-est-orange mr-est-8"></i> <span class="text-est-18 text-gray-400">{{ __('layout.web-design') }}</span><span class="text-white"> - HTML/CSS</span>
            </li>
            <li class="text-est-20">
                <i class="fa-solid fa-check text-est-orange mr-est-8"></i> <span class="text-est-18 text-gray-400">{{ __('layout.graphic-design') }}</span><span class="text-white"> - UI/UX</span>
            </li>
            <li class="text-est-20">
                <i class="fa-solid fa-check text-est-orange mr-est-8"></i> <span class="text-est-18 text-gray-400">{{ __('layout.web-development') }}</span><span class="text-white"> - WORDPRESS/PHP</span>
            </li>
            <li class="text-est-20">
                <i class="fa-solid fa-check text-est-orange mr-est-8"></i> <a href="#skills" class="text-est-18 text-white hover:text-est-orange">{{ __('layout.see-more') }}</a>
            </li>
        </ul>
    </div>
</div>
