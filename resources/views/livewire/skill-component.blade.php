<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max pt-est-80 bg-est-dark-two">
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.skills-set') }}
            </p>
        </div>
        <h2 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">{{ __('layout.expertice') }}</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 mx-est-24 md:mx-0 gap-est-48">
        @foreach ($skills as $skill)
            <div class="w-full">
                <div class="flex justify-between w-full items-end">
                        <p class="text-est-75 p-0 text-white">
                            {{ $skill->percentage }}%
                        </p>

                        <p class="text-est-20 p-0 text-white">
                            {{ $skill->name }}
                        </p>
                </div>
                <div class="w-full rounded-full bg-gray-500 h-est-8 mt-est-8">
                    <div style="width: {{ $skill->percentage }}%" class="bg-est-orange rounded-full h-est-8">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
