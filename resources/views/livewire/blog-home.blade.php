<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border-est-5.0 -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.blog-news') }}
            </p>
        </div>
        <h2 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">{{ __('layout.latest-article') }}</h2>
    </div>
    <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-est-32 md:gap-est-16">
        @foreach ($posts as $post)
            <div class="w-full">
                <div class="relative">
                    <img src="{{ Storage::url($post->image->url) }}" alt="{{ $post->name }}">
                    <div class="w-11/12 h-est-48 flex left-0 m-auto right-0 absolute -bottom-est-24 bg-est-dark">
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
    <div class="w-full flex flex-col md:flex-row justify-between items-center mt-est-128">
        <div class="w-10/12 md:w-6/12">
            <p class="font-work font-bold text-est-48 leading-none text-gray-400">
                {!! __('layout.Discover-all') !!}
            </p>
        </div>
        <div class="flex justify-end w-full mt-est-32 md:mt-0">
            <a href="{{ route('posts.index') }}" class="bg-est-orange font-normal text-est-20 px-est-32 py-est-16 rounded-sm border-est-0.5 border-transparent text-white hover:bg-transparent hover:border-gray-400">
                {{ __('layout.see-all-contents') }}
            </a>
        </div>
    </div>
</div>
