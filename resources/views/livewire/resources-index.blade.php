<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
    <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-est-32 md:gap-est-16">
        @foreach ($resources as $resource)
            <div class="w-full">
                <div class="relative">
                    <img src="{{ Storage::url($resource->image->url) }}" alt="{{ $resource->name }}">
                    <div class="w-11/12 h-est-48 flex left-0 m-auto right-0 absolute -bottom-est-24 bg-est-dark-two">
                        <div class="flex flex-nowrap p-est-16 items-center">

                            <p class="text-est-16 font-work text-white ml-est-8">Category: <span
                                    class="text-est-16 font-sans text-gray-400 ml-est-8">{{ $resource->resourceCategory->name }}
                                </span></p>

                        </div>
                    </div>
                </div>
                <div class="w-10/12 mt-est-40 mx-auto">
                    <a href="{{ route('resources.show', $resource) }}"
                        class="font-work text-white font-bold text-est-24  leading-tight hover:text-est-orange">{{ Str::limit($resource->name, 30) }}</a>
                </div>
                <div class="w-10/12 mt-est-16 mx-auto">
                    <a class="uppercase font-normal text-est-orange text-est-14 tracking-wide"
                        href="{{ route('resources.show', $resource) }}"><i
                            class="fa-solid fa-arrow-right-long mr-est-8"></i>See resource</a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="bg-est-dark my-est-50">
        {{ $resources->links() }}
    </div>
</div>
