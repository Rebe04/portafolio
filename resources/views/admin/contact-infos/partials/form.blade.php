<div class="w-full px-3 mb-est-24">
    {!! Form::label('facebook', 'Facebook link:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('facebook', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Facebook link']) !!}
    @error('facebook')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('instagram', 'Instagram link:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('instagram', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Instagram link']) !!}
    @error('instagram')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('twitter', 'Twitter link:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('twitter', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Twitter link']) !!}
    @error('twitter')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('linkedin', 'LinkedIn link:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('linkedin', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'LinkedIn link']) !!}
    @error('linkedin')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('github', 'GitHub link:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('github', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'GitHub link']) !!}
    @error('github')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('telefono', 'Teléfono:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('telefono', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Teléfono']) !!}
    @error('telefono')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<div class="w-full px-3 mb-est-24">
    {!! Form::label('whatsapp', 'Whatsapp:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('whatsapp', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Whatsapp']) !!}
    @error('whatsapp')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
