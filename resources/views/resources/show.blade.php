<x-app-layout>
    @section('tailwind')
        <script src="https://cdn.tailwindcss.com"></script>
    @endsection
    <div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
        <div class="py-est-80">
            <div class="text-est-blue mb-est-24">
                <a href="#">Resources</a>/{{ $resource->resource_category_id }}/{{ $resource->name }}
            </div>

            <div class="w-full mx-auto">
                <div x-data="{ openTab: 1 }" class="p-8">
                    <div class="w-full mx-auto">
                        <div class="items-end justify-between md:flex p-est-8 mb-est-8">
                            <div class="mb-est-16">
                                <h1 class="text-4xl text-est-light font-work mb-est-8">
                                    {{ $resource->name }}
                                </h1>
                                <p class="font-sans text-sm text-gray-300">
                                    {{ $resource->body }}
                                </p>
                            </div>
                            <div class="flex rounded-lg bg-est-dark-three">
                                <button x-on:click="openTab = 1" :class="{ 'bg-est-orange ': openTab === 1 }"
                                    class="flex flex-1 px-4 py-2 text-white transition-all duration-300 rounded-tr-none outline-none rounded-l-md focus:outline-none"><span
                                        class="mr-est-4"><svg class="flex-none w-5 h-5 stroke-est-light" fill="none"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M17.25 10c0 1-1.75 6.25-7.25 6.25S2.75 11 2.75 10 4.5 3.75 10 3.75 17.25 9 17.25 10Z">
                                            </path>
                                            <circle cx="10" cy="10" r="2.25"></circle>
                                        </svg></span> Preview</button>
                                <button x-on:click="openTab = 2" :class="{ 'bg-est-orange ': openTab === 2 }"
                                    class="flex flex-1 px-4 py-2 transition-all duration-300 rounded-l-none {{ $resource->js_code ? 'rounded-r-none' : 'rounded-r-md' }} text-est-light focus:outline-none"><span
                                        class="mr-est-4"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4">
                                            </path>
                                        </svg></span> HTML
                                </button>
                                @if ($resource->js_code)
                                    <button x-on:click="openTab = 3" :class="{ 'bg-est-orange ': openTab === 3 }"
                                        class="flex items-center flex-1 px-4 py-2 transition-all duration-300 rounded-l-none rounded-r-md text-est-light focus:outline-none"><i
                                            class="fab fa-js mr-est-4"></i> JS
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div x-show="openTab === 1"
                            class="p-4 transition-all duration-1000 border-est-0.5 border-gray-600 bg-est-dark-three w-full h-[750px] overflow-auto rounded-lg">
                            {!! $resource->html_code !!}
                        </div>

                        <div x-show="openTab === 2"
                            class="p-4 transition-all duration-300 border-est-0.5 border-gray-600 bg-est-dark-three rounded-lg ">
                            <div>
                                <pre class="overflow-y-scroll scrollbar-thin scrollbar-thumb-est-orange scrollbar-track-est-dark-three scrollbar-thumb-rounded-full scrollbar-track-rounded-full"
                                    data-language="HTML">
                                <code class=" language-html">
                                    {{ $resource->html_code }}
                                </code>
                            </pre>
                            </div>
                        </div>
                        <div x-show="openTab === 3"
                            class="p-4 transition-all duration-300 border-est-0.5 border-gray-600 bg-est-dark-three rounded-lg ">
                            <div>
                                <pre class="overflow-y-scroll scrollbar-thin scrollbar-thumb-est-orange scrollbar-track-est-dark-three scrollbar-thumb-rounded-full scrollbar-track-rounded-full"
                                    data-language="JS">
                                <code class="language-js">
                                    {{ $resource->js_code }}
                                </code>
                            </pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
