<div class="w-full px-3 mb-est-24">
    {!! Form::label('name', 'Nombre:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('name', null, [
        'class' =>
            'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
        'placeholder' => 'Escribe el titulo del recurso',
    ]) !!}
    @error('name')
        <small class="text-red-400">{{ $message }}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('slug', 'Slug:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('slug', null, [
        'class' =>
            'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
        'placeholder' => 'Slug del recurso',
    ]) !!}
    @error('slug')
        <small class="text-red-400">{{ $message }}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('resource_category_id', 'Categoría del Recurso:', [
        'class' => 'mb-3 block text-base font-medium text-est-dark',
    ]) !!}
    {!! Form::select('resource_category_id', $categories, null, [
        'class' =>
            'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
        'placeholder' => 'Seleccione una categoría',
    ]) !!}
    @error('resource_category_id')
        <small class="text-red-400">{{ $message }}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<p class="mb-3 block text-base font-medium text-est-dark px-3">Imagen Principal del Recurso</p>
<div class="grid grid-cols-2 gap-est-40 mb-est-24 px-3">
    <div class="image-wrapper">
        @isset($resource->image)
            <img id="picture" src="{{ Storage::url($resource->image->url) }}">
        @else
            <img id="picture" src="{{ asset('img/img-pred.png') }}">
            @endif
        </div>
        <div class="col">
            <div class="form-group">
                {!! Form::label('file', 'Imagen del recurso') !!}
                {!! Form::file('file', ['class' => 'form-control-file', 'accept' => 'image/*']) !!}
                @error('file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <p class="text-sm text-est-dark mt-est-16">
                En este espacio cargue la imagen, es recomendable que la imagen no tenga un peso mayor a 2mb y conserve una
                proporción de 5:4
            </p>
        </div>
    </div>
    <hr class="border-est-0.5 border-est-light my-est-16" />
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('body', 'Descripción del recurso:', [
            'class' => 'mb-3 block text-base font-medium text-est-dark ',
        ]) !!}
        {!! Form::textarea('body', null, [
            'class' =>
                'w-full body rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
            'placeholder' => 'Escribe la descripción del recurso',
        ]) !!}
        @error('body')
            <small class="text-red-400">{{ $message }}</small>
        @enderror
    </div>
    <hr class="border-est-0.5 border-est-light my-est-16" />
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('html_code', 'Inserte el codigo html:', [
            'class' => 'mb-3 block text-base font-medium text-est-dark ',
        ]) !!}
        {!! Form::textarea('html_code', null, [
            'class' =>
                'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
            'placeholder' => 'Escribe la descripción del recurso',
        ]) !!}
        @error('html_code')
            <small class="text-red-400">{{ $message }}</small>
        @enderror
    </div>
    <hr class="border-est-0.5 border-est-light my-est-16" />
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('js_code', 'Inserte el codigo JS:', [
            'class' => 'mb-3 block text-base font-medium text-est-dark ',
        ]) !!}
        {!! Form::textarea('js_code', null, [
            'class' =>
                'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300',
            'placeholder' => 'Escribe la descripción del recurso',
        ]) !!}
        @error('js_code')
            <small class="text-red-400">{{ $message }}</small>
        @enderror
    </div>
