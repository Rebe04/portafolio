<x-admin-layout>
    @if (session('info'))
    <div class="w-est-304 float-right mb-est-24" x-data="{ open: true }">

        <div :class="{'block': open, 'hidden': !open}" id="toast-default" class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-est-dark" role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-500 bg-blue-100 rounded-lg dark:bg-est-dark-three dark:text-blue-200">
                <i class="fa-solid fa-circle-check text-est-orange"></i>
            </div>
            <div class="ml-3 text-sm font-normal">{{session('info')}}</div>
            <button x-on:click="open = !open" type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700" data-collapse-toggle="toast-default" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    @endif
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark">Testimonios</h1>
        <a class="px-est-8 py-est-4 bg-est-dark hover:bg-est-dark-three text-white rounded-md" href="{{ route('admin.testimonials.create') }}">Nuevo Testimonio</a>
    </div>
    <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
        <div class="overflow-x-scroll scrollbar-thin scrollbar-track-est-light scrollbar-thumb-est-dark rounded-lg m-5">
            <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Imagen</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Nombre</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Cargo/Titulo</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Contenido</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark" colspan="2">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse ($testimonials as $testimonial)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-normal text-est-dark">
                                <div class="w-est-50 h-est-50 rounded-full">
                                    <img class="w-est-50 h-est-50 rounded-full object-cover object-center" src="{{ Storage::url($testimonial->image->url) }}" alt="{{ $testimonial->name }}">
                                </div>
                            </td>
                            <td class="px-6 py-4 font-normal text-est-dark">{{ $testimonial->client_name }}</td>
                            <td class="px-6 py-4 font-normal text-est-dark">{{ $testimonial->title }}</td>
                            <td class="px-6 py-4 font-normal text-est-dark">{{ $testimonial->content }}</td>
                            <td class="px-6 py-4 font-normal text-est-dark" width= "10px">
                                <a class="bg-est-orange hover:bg-est-orange-h text-white py-[6px] px-est-8 rounded-md" href="{{ route('admin.testimonials.edit', $testimonial) }}">Editar</a>
                            </td>
                            <td class="px-6 py-4 font-normal text-est-dark" width= "10px">
                                <form class="form-testimonials" action="{{route('admin.testimonials.destroy', $testimonial)}}" method="POST">
                                    @method('delete')
                                    @csrf
                                    <button class="bg-red-500 hover:bg-red-400 text-white py-est-4 px-est-8 rounded-md" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>

        $('.form-testimonials').submit(function(e){
            e.preventDefault();
            Swal.fire({
                title: '¿Seguro que quieres eliminar este testimonio?',
                text: "No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#fba200',
                cancelButtonColor: '#2D3253',
                confirmButtonText: 'Si, Bórralo'
                }).then((result) => {
                if (result.isConfirmed) {
                    // Swal.fire(
                    // 'Deleted!',
                    // 'Your file has been deleted.',
                    // 'success'
                    // )
                    this.submit();
                }
            })
        })

    </script>
</x-admin-layout>

