<div class="w-full px-3 mb-est-24">
    {!! Form::label('name', 'Nombre:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el titulo del post']) !!}
    @error('name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('slug', 'Slug:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('slug', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Slug del post']) !!}
    @error('slug')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('post_category_id', 'Categoría del Post:', ['class' => 'mb-3 block text-base font-medium text-est-dark']) !!}
    {!! Form::select('post_category_id', $categories, null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Seleccione una categoría']) !!}
    @error('post_category_id')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    <p class="mb-3 block text-base font-medium text-est-dark">Etiquetas</p>
    <div class="grid grid-cols-2">
        @foreach ($tags as $tag)
        <label class="mr-2 text-est-dark cursor-pointer">
            {!! Form::checkbox('tags[]', $tag->id, null, ['class' => 'cursor-pointer bg-white appearance-none ckeck-est hover:bg-est-orange']) !!}
            {{$tag->name}}
        </label>
    @endforeach
    </div>

    @error('tags')
        <br>
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<p class="mb-3 block text-base font-medium text-est-dark px-3">Imagen Principal del Post</p>
<div class="grid grid-cols-2 gap-est-40 mb-est-24 px-3">
    <div class="image-wrapper">
        @isset ($post->image)
            <img id="picture" src="{{Storage::url($post->image->url)}}">
        @else
            <img id="picture" src="{{asset('img/img-pred.png')}}">
        @endif
    </div>
    <div class="col">
        <div class="form-group">
            {!! Form::label('file', 'Imagen del post') !!}
            {!! Form::file('file', ['class' => 'form-control-file', 'accept' => 'image/*']) !!}
            @error('file')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>

        <p class="text-sm text-est-dark mt-est-16">
            En este espacio cargue la imagen, es recomendable que la imagen no tenga un peso mayor a 2mb y conserve una proporción de 5:4
        </p>
    </div>
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('principal_idea', 'Idea Principal:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('principal_idea', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe una frase que represente tu post']) !!}
    @error('principal_idea')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('extract', 'Extracto:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('extract', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe un breve resumen de tu post']) !!}
    @error('extract')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('content', 'Contenido del Post:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('content', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe todo el contenido del post']) !!}
    @error('content')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    <p class="mb-3 block text-base font-medium text-est-dark">Estado</p>
    <label class="mr-2 cursor-pointer">
        {!! Form::radio('status', 1, true, ['class' => 'cursor-pointer bg-white appearance-none ckeck-est hover:bg-est-orange']) !!}
        Borrador
    </label>

    <label class="cursor-pointer">
        {!! Form::radio('status', 2, null, ['class' => 'cursor-pointer bg-white appearance-none ckeck-est hover:bg-est-orange']) !!}
        Publicado
    </label>

    @error('status')
        <br>
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

