<div class="w-full px-3 mb-est-24">
    {!! Form::label('name', 'Nombre:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el nombre del servicio']) !!}
    @error('name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<div class="w-full px-3 mb-est-24">
    {!! Form::label('slug', 'Slug:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('slug', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'readonly', 'placeholder' => 'Slug del servicio']) !!}
    @error('slug')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24 bg-gray-100 p-est-16 rounded-md">
    <p class="mb-3 block text-base font-medium text-est-dark">Ícono</p>

    <div class="grid grid-cols-3 gap-est-16">
        <div class="flex justify-start items-center">
            <label class="mr-est-16 cursor-pointer">
                {!! Form::radio('icon', 'fa-regular fa-circle-check', true, ['class' => 'cursor-pointer bg-white appearance-none ckeck-est hover:bg-est-orange']) !!}
                <i class="text-est-dark text-2xl ml-est-16 fa-regular fa-circle-check"></i>
            </label>
        </div>
        @foreach ($icons as $icon)
            <div class="flex justify-start items-center">
                <label class="mr-est-16 cursor-pointer">
                    {!! Form::radio('icon', $icon, false, ['class' => 'cursor-pointer bg-white appearance-none ckeck-est hover:bg-est-orange']) !!}
                    <i class="text-est-dark text-2xl ml-est-16 {{ $icon }}"></i>
                </label>
            </div>
        @endforeach
    </div>

    @error('icon')
        <br>
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('content', 'Contenido:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('content', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe una frase que represente tu post']) !!}
    @error('content')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('service_category_id', 'Categoría del Servicio:', ['class' => 'mb-3 block text-base font-medium text-est-dark']) !!}
    {!! Form::select('service_category_id', $categories, null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Seleccione una categoría']) !!}
    @error('service_category_id')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

