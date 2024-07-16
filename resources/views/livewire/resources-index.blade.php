<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
    <div class="grid w-full grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-est-32 md:gap-est-16">
        @foreach ($resources as $resource)
            <div class="w-full">
                <div class="relative">
                    <img class="object-cover object-center w-96 h-80" src="{{ Storage::url($resource->image->url) }}"
                        alt="{{ $resource->name }}">
                    <div class="absolute left-0 right-0 flex w-11/12 m-auto h-est-48 -bottom-est-24 bg-est-dark-two">
                        <div class="flex items-center flex-nowrap p-est-16">

                            <p class="text-white text-est-16 font-work ml-est-8">Category: <span
                                    class="font-sans text-gray-400 text-est-16 ml-est-8">{{ $resource->resourceCategory->name }}
                                </span></p>

                        </div>
                    </div>
                </div>
                <div class="w-10/12 mx-auto mt-est-40">
                    <a href="{{ route('resources.show', $resource) }}"
                        class="font-bold leading-tight text-white font-work text-est-24 hover:text-est-orange">{{ Str::limit($resource->name, 30) }}</a>
                </div>
                <div class="w-10/12 mx-auto mt-est-16">
                    <a class="font-normal tracking-wide uppercase text-est-orange text-est-14"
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
