<x-app-layout>
    @section('title', $post->name)
    @section('meta_description', $post->extract)
    <article class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
        <div class="py-est-104">
            <div class="text-center">
                <p class="text-gray-400 text-est-14">
                    {{ $post->postCategory->name }}
                </p>
                <h1 class="font-bold text-white text-est-36 font-work">
                    {{ $post->name }}
                </h1>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-est-24 pb-est-80">
            <div class="md:col-span-8">
                <div class="w-full overflow-hidden">
                    <img class="object-cover w-full rounded-md h-est-400" src="{{ Storage::url($post->image->url) }}"
                        alt="">
                </div>
                <div class="text-justify text-gray-300 my-est-40 text-est-16">
                    <p class="leading-relaxed">
                        {!! $post->content !!}
                    </p>
                </div>

                <div class="rounded-md bg-est-dark-two p-est-32">
                    <p class="text-gray-300 text-est-20"><i
                            class="fa-solid fa-quote-left mr-est-8"></i>{!! $post->principal_idea !!}</p>
                </div>
                <div class="w-full p-est-16 mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24 mb-est-24">
                        {{ __('layout.social-links') }}</p>
                    <div class="flex flex-wrap justify-center gap-est-16 md:justify-start">
                        @isset($post->user->facebook)
                            <a href="{{ $post->user->facebook }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#3b5998]">
                                Facebook
                            </a>
                        @endisset
                        @isset($post->user->instagram)
                            <a href="{{ $post->user->instagram }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#bc2a8d]">
                                Instagram
                            </a>
                        @endisset
                        @isset($post->user->twitter)
                            <a href="{{ $post->user->twitter }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#00aced]">
                                Twitter
                            </a>
                        @endisset
                        @isset($post->user->linkedin)
                            <a href="{{ $post->user->linkedin }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#0A66C2]">
                                LinkedIn
                            </a>
                        @endisset
                        @isset($post->user->github)
                            <a href="{{ $post->user->github }}" class="px-est-24 py-est-8 text-white rounded-sm bg-[#333]">
                                GitHub
                            </a>
                        @endisset
                        @isset($post->user->telefono)
                            <a href="{{ $post->user->telefono }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#5FD46C]">
                                Telefono
                            </a>
                        @endisset
                        @isset($post->user->whatsapp)
                            <a href="{{ $post->user->whatsapp }}"
                                class="px-est-24 py-est-8 text-white rounded-sm bg-[#128C7E]">
                                Whatsapp
                            </a>
                        @endisset
                    </div>
                </div>
                <div class="w-full bg-est-dark-two p-est-32 mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24">{{ __('layout.reviews') }}</p>
                    {!! Form::open(['route' => ['reviews.store', $post], 'autocomplete' => 'off']) !!}
                    <div class="flex flex-col col-span-1 mt-est-24">
                        {!! Form::text('name', null, [
                            'placeholder' => 'Your Name',
                            'class' =>
                                'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark-two text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                        ]) !!}
                        @error('name')
                            <small class="text-red-400">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="flex flex-col col-span-1 mt-est-48">
                        {!! Form::email('email', null, [
                            'placeholder' => 'Your Email',
                            'class' =>
                                'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark-two text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                        ]) !!}
                        @error('email')
                            <small class="text-red-400">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="flex flex-col col-span-2 mt-est-48">
                        {!! Form::textarea('comment', null, [
                            'placeholder' => 'Your comment',
                            'class' =>
                                'h-est-200 border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark-two text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                        ]) !!}
                        @error('comment')
                            <small class="text-red-400">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="flex justify-center col-span-2">
                        {!! Form::submit('Comment', [
                            'class' =>
                                'bg-est-orange font-normal text-est-20 px-est-32 py-est-16 mt-est-48 rounded-sm border-transparent text-est-dark-two hover:bg-transparent hover:text-white cursor-pointer hover:border-est-0.5 hover:border-gray-400',
                        ]) !!}
                    </div>
                    {!! Form::close() !!}

                    @if (session('info'))
                        <div class="mx-auto w-est-304 my-est-24" x-data="{ open: true }">

                            <div :class="{ 'block': open, 'hidden': !open }" id="toast-default"
                                class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-est-dark"
                                role="alert">
                                <div
                                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-500 bg-blue-100 rounded-lg dark:bg-est-dark-three dark:text-blue-200">
                                    <i class="fa-solid fa-circle-check text-est-orange"></i>
                                </div>
                                <div class="ml-3 text-sm font-normal">{{ session('info') }}</div>
                                <button x-on:click="open = !open" type="button"
                                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                                    data-collapse-toggle="toast-default" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="w-full mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24">{{ __('layout.comments') }}</p>
                    @if ($post->reviews->count())
                        @foreach ($post->reviews as $review)
                            <div class="p-est-24 border-b-est-0.5 border-b-gray-400 border-opacity-50">
                                <p class="text-white font-work text-est-20">
                                    {{ $review->name }}
                                </p>
                                <p class="font-light text-gray-400 text-est-18 mt-est-16">
                                    {{ $review->comment }}
                                </p>
                            </div>
                        @endforeach
                    @else
                        <p class="font-light text-center text-gray-400 text-est-18 mt-est-16">
                            {{ __('layout.no-comments') }}
                        </p>
                    @endif

                </div>
            </div>
            <aside class="mx-auto md:col-span-4">
                <div class="w-full overflow-hidden rounded-md bg-est-dark-two">
                    <img class="object-cover w-full rounded-md h-est-304" src="{{ $post->user->profile_photo_url }}"
                        alt="">
                    <div class="text-center py-est-40 px-est-16">
                        <p class="capitalize text-est-blue text-est-24 mb-est-16">
                            {{ $post->user->name }}
                        </p>
                        <p class="font-bold text-white font-work text-est-24">{{ __('layout.about') }}</p>
                        <p class="text-gray-400 text-est-20">
                            {{ $post->user->title }}
                        </p>
                        <p class="text-gray-400 text-est-16 mt-est-24">
                            {{ $post->user->about_me }}
                        </p>
                    </div>
                </div>
                <div class="mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24">{{ __('layout.latest-posts') }}
                    </p>
                    @foreach ($related as $relatedPost)
                        @if ($relatedPost->id != $post->id)
                            <div class="px-est-16 py-est-8 hover:bg-est-dark-three">
                                <a href="{{ route('posts.show', $relatedPost) }}">
                                    <p class="text-white hover:text-est-orange text-16 mt-est-16">
                                        {{ $relatedPost->name }}</p>
                                    <p class="text-gray-400 text-14 mt-est-8">
                                        {{ $relatedPost->created_at->format('d-M-Y') }}</p>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="rounded-md bg-est-dark-two mt-est-48 p-est-32">
                    <p class="font-bold text-center text-white font-work text-est-24">
                        {{ __('layout.latest-posts-subscribe') }}</p>
                    {!! Form::open(['route' => 'newsletter', 'autocomplete' => 'off']) !!}
                    <div class="flex flex-col mt-est-24">
                        {!! Form::email('email_account', null, [
                            'placeholder' => 'Your email',
                            'class' =>
                                'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark-two text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                        ]) !!}
                        @error('email_account')
                            <small class="text-red-400">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="flex justify-center">
                        {!! Form::submit('Subscribe', [
                            'class' =>
                                'hover:bg-est-orange font-normal text-est-20 px-est-32 py-est-8 mt-est-24 rounded-sm hover:border-transparent text-white bg-transparent cursor-pointer border-est-0.5 border-gray-400',
                        ]) !!}
                    </div>
                    {!! Form::close() !!}
                    @if (session('info-news'))
                        <div class="mx-auto w-est-304 my-est-24" x-data="{ open: true }">

                            <div :class="{ 'block': open, 'hidden': !open }" id="toast-default"
                                class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-est-dark"
                                role="alert">
                                <div
                                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-500 bg-blue-100 rounded-lg dark:bg-est-dark-three dark:text-blue-200">
                                    <i class="fa-solid fa-circle-check text-est-orange"></i>
                                </div>
                                <div class="ml-3 text-sm font-normal">{{ session('info-news') }}</div>
                                <button x-on:click="open = !open" type="button"
                                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                                    data-collapse-toggle="toast-default" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24 mb-est-24">
                        {{ __('layout.categories') }}</p>
                    @foreach ($postCategories as $postCategory)
                        <div class="py-est-16 border-t-est-0.5 flex items-center border-gray-700">
                            <a href="{{ route('post-categories.show', $postCategory) }}"
                                class="text-white hover:text-est-orange text-16"><i
                                    class="fa-solid fa-angle-right mr-est-8"></i> {{ $postCategory->name }}</a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-est-48">
                    <p class="font-bold text-center text-white font-work text-est-24 mb-est-24">
                        {{ __('layout.tags') }}</p>
                    <div class="flex flex-wrap gap-est-8">
                        @foreach ($post->tags as $tag)
                            <div
                                class="p-est-8 border-est-0.5 border-gray-700 hover:border-est-orange hover:bg-est-orange">
                                <a href="{{ route('tags.show', $tag) }}" class="text-white text-16">
                                    {{ $tag->name }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </article>
</x-app-layout>
