<div class="w-full px-3 mb-est-24">
    {!! Form::label('name', 'Nombre:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el nombre de la skill']) !!}
    @error('name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('percentage', 'Porcentaje:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('percentage', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el porcentaje de la skill']) !!}
    @error('percentage')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
