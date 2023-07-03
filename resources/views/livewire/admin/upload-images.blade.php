<div class="w-5/12 mb-est-16 shadow-md border shadow-est-light rounded-md p-est-16">
    @if ($job->images->count())
        <section>
            <h2 class="font-work text-2xl font-bold text-est-dark mb-est-24 text-center">Imagenes del proyecto</h2>

            <ul class="flex flex-wrap gap-est-8">
                @foreach ($job->images as $image)
                    <li class="relative" wire:key="image-{{ $image->id }}">
                        <img class="w-est-104 h-est-104 object-cover" src="{{ Storage::url($image->url) }}" alt="{{ $job->project_name }}">
                        <button wire:loading.attr="disabled" wire:target="deleteImage({{ $image->id }})" wire:click="deleteImage({{ $image->id }})" class="w-est-24 bg-red-400 text-white hover:bg-red-300 rounded-md absolute top-est-8 right-est-8 text-sm">X</button>
                    </li>
                @endforeach
            </ul>
        </section>
    @else
        <div class="flex justify-center items-center">
            <p class="font-work text-xl font-bold text-est-dark-three opacity-50 text-center">No hay imagenes aún</p>
        </div>
    @endif
</div>
