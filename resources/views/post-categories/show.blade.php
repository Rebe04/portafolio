<x-app-layout>
    <div class="py-est-80">
        <div class="text-center">
            <h1 class="text-est-48 md:text-est-75 text-white font-work text-center font-bold">
                Posts de {{ $postCategory->name }}
            </h1>
        </div>
    </div>
    @livewire('post-categories', ['postCategory' => $postCategory])
</x-app-layout>
