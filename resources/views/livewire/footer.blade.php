<div class="py-est-80 border-t-est-0.5 border-t-gray-500 border-opacity-10">
    <div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max">
        <div class="w-full grid grid-cols-1 md:grid-cols-12">
            <div class="col-span-2 flex justify-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('inicio') }}">
                        <x-jet-application-mark class="block h-9 w-auto" />
                    </a>
                </div>
            </div>
            <div class="col-span-5 md:ml-est-24 lg:ml-0 flex justify-center md:block mt-est-24 md:mt-0">
                <div class="flex justify-start space-x-est-16 md:w-1/6 items-center">
                    @isset($info->facebook)
                    <a href="{{ $info->facebook }}">
                        <i class="fa-brands fa-facebook text-gray-400 hover:text-gray-200 text-est-28"></i>
                    </a>
                    @endisset
                    @isset($info->twitter)
                    <a href="{{ $info->twitter }}">
                        <i class="fa-brands fa-twitter text-gray-400 hover:text-gray-200 text-est-28"></i>
                    </a>
                    @endisset
                    @isset($info->instagram)
                    <a href="{{ $info->instagram }}">
                        <i class="fa-brands fa-instagram text-gray-400 hover:text-gray-200 text-est-28"></i>
                    </a>
                    @endisset
                </div>
            </div>
            <div class="col-span-5 flex justify-center mt-est-24 md:mt-0">
                <p class="text-est-20 text-center md:text-left text-gray-400">
                    {!! __('layout.right-reserved') !!}
                </p>
            </div>
        </div>
    </div>
</div>
