<x-app-layout>
    <div class="py-est-80">
        <div class="text-center">
            <h1 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">
                Posts de {{ $tag->name }}
            </h1>
        </div>
    </div>
    <div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
        <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-est-32 md:gap-est-16">
            @foreach ($posts as $post)
                <div class="w-full">
                    <div class="relative">
                        <img src="{{ Storage::url($post->image->url) }}" alt="{{ $post->name }}">
                        <div class="w-11/12 h-est-48 flex left-0 m-auto right-0 absolute -bottom-est-24 bg-est-dark-two">
                            <div class="flex flex-nowrap p-est-16 items-center">
                                <i class="fa-solid fa-user-tie text-white text-est-16"></i> <span class="text-est-16 font-normal text-white ml-est-8">By {{ $post->user->name }} </span> <span class="text-est-16 font-normal text-gray-400 ml-est-4"> | {{ $post->postCategory->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="w-10/12 mt-est-40 mx-auto">
                        <a href="{{ route('posts.show', $post) }}" class="font-work text-white font-bold text-est-24  leading-tight hover:text-est-orange">{{ Str::limit($post->name , 30) }}</a>
                    </div>
                    <div class="w-10/12 mt-est-16 mx-auto">
                        <a class="uppercase font-normal text-est-orange text-est-14 tracking-wide" href="{{ route('posts.show', $post) }}"><i class="fa-solid fa-arrow-right-long mr-est-8"></i> Learn More</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
