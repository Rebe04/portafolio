<div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
    <div class="overflow-x-scroll scrollbar-thin scrollbar-track-est-light scrollbar-thumb-est-dark rounded-lg m-5">
        <div class="w-full my-est-16">
            <input wire:model="search"
                class="w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300"
                placeholder="Ingrese el nombre de un post">
        </div>
        @if ($resources->count())
            <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Id</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Nombre</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark">Categoría</th>
                        <th scope="col" class="px-6 py-4 font-bold font-sans text-est-dark" colspan="3">Acciones
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @foreach ($resources as $resource)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-normal text-est-dark">{{ $resource->id }}</td>
                            <td class="px-6 py-4 font-normal text-est-dark">{{ $resource->name }}</td>
                            <td class="px-6 py-4 font-normal text-est-dark">
                                {{ $resource->resourceCategory->name }}
                            </td>
                            <td class="px-6 py-4 font-normal text-est-dark" width= "10px">
                                <a class="bg-est-dark hover:bg-est-dark-three text-white py-[6px] px-est-16 rounded-md"
                                    href="{{ route('resources.show', $resource) }}" target="_blank">Ver</a>
                            </td>
                            <td class="px-6 py-4 font-normal text-est-dark" width= "10px">
                                <a class="bg-est-orange hover:bg-est-orange-h text-white py-[6px] px-est-8 rounded-md"
                                    href="{{ route('admin.resources.edit', $resource) }}">Editar</a>
                            </td>
                            <td class="px-6 py-4 font-normal text-est-dark" width= "10px">
                                <form class="form-resources" action="{{ route('admin.resources.destroy', $resource) }}"
                                    method="POST">
                                    @method('delete')
                                    @csrf
                                    <button class="bg-red-500 hover:bg-red-400 text-white py-est-4 px-est-8 rounded-md"
                                        type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="w-full bg-est-light">
                {{ $resources->links() }}
            </div>
        @else
            <div class="w-full bg-white">
                <strong>No hay ningun registro</strong>
            </div>
        @endif
    </div>
</div>
