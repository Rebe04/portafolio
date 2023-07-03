<div class="w-full px-3 mb-est-24">
    {!! Form::label('client_name', 'Nombre del cliente:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('client_name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el nombre del cliente']) !!}
    @error('client_name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('title', 'Titulo del cliente:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('title', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el titulo o cargo del cliente']) !!}
    @error('title')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('content', 'Testimonio:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('content', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el Testimonio']) !!}
    @error('content')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<div class="grid grid-cols-2 gap-est-40 mb-est-24">
    <div class="image-wrapper">
        @isset ($testimonial->image)
            <img id="picture" src="{{Storage::url($testimonial->image->url)}}">
        @else
            <img id="picture" src="{{asset('img/img-pred.png')}}">
        @endif
    </div>
    <div class="col">
        <div class="form-group">
            {!! Form::label('file', 'Imagen del cliente') !!}
            {!! Form::file('file', ['class' => 'form-control-file', 'accept' => 'image/*']) !!}
            @error('file')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>

        <p class="text-sm text-est-dark mt-est-16">
            En este espacio cargue la imagen, es recomendable que la imagen no tenga un peso mayor a 2mb y conserve una proporción de 5:4 o 1:1
        </p>
    </div>
</div>
