<div class="w-full px-3 mb-est-24">
    {!! Form::label('client_name', 'Nombre del cliente:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('client_name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el nombre del cliente']) !!}
    @error('client_name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('project_name', 'Nombre del trabajo:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('project_name', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Escribe el nombre del trabajo']) !!}
    @error('project_name')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('slug', 'Slug:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('slug', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'readonly', 'placeholder' => 'Slug del trabajo']) !!}
    @error('slug')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('description', 'Descripción del trabajo:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('description', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Descripción amplia del proyecto']) !!}
    @error('description')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />

<div class="grid grid-cols-2 gap-est-16">
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('research', 'Investigación:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::textarea('research', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Proceso Investigativo']) !!}
        @error('research')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('wireframing', 'Prototipado:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::textarea('wireframing', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Proceso de prototipado']) !!}
        @error('wireframing')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('design', 'Diseño:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::textarea('design', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Proceso del diseño del trabajo']) !!}
        @error('design')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>
    <div class="w-full px-3 mb-est-24">
        {!! Form::label('development', 'Desarrollo:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::textarea('development', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Proceso de desarrollo']) !!}
        @error('development')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>
</div>

<hr class="border-est-0.5 border-est-light my-est-16" />

<div class="w-full px-3 mb-est-24">
    {!! Form::label('final_delivery', 'Entrega final:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::textarea('final_delivery', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Descripción de la entrega final']) !!}
    @error('final_delivery')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="grid grid-cols-2 gap-est-16">
    <div class="col-md-2 mb-3">
        {!! Form::label('created', 'Fecha del proyecto', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::date('created', \Carbon\Carbon::now(), ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300']) !!}

        @error('created')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>

    <div class="w-full px-3 mb-est-24">
        {!! Form::label('budget', 'Presupuesto:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
        {!! Form::number('budget', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Presupuesto del proyecto']) !!}
        @error('budget')
            <small class="text-red-400">{{$message}}</small>
        @enderror
    </div>
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('duration', 'Duración del proyecto:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('duration', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Ej: 10 meses, 30 días']) !!}
    @error('duration')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('technologies', 'Tecnologías Usadas:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('technologies', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Ej: Laravel, TailwindCSS...']) !!}
    @error('technologies')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('demo_link', 'Link Demo:', ['class' => 'mb-3 block text-base font-medium text-est-dark ']) !!}
    {!! Form::text('demo_link', null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Link de la demo o del proyecto en producción']) !!}
    @error('demo_link')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>
<hr class="border-est-0.5 border-est-light my-est-16" />
<div class="w-full px-3 mb-est-24">
    {!! Form::label('service_category_id', 'Categoría de Servicio:', ['class' => 'mb-3 block text-base font-medium text-est-dark']) !!}
    {!! Form::select('service_category_id', $categories, null, ['class' => 'w-full rounded-md outline-0 bg-white py-3 px-6 text-base font-medium border-est-dark-three text-est-dark ring-0 ring-inset ring-est-dark focus:ring-est-orange focus:border-est-orange focus:focus:ring-opacity-50 focus:shadow-lg placeholder-gray-300', 'placeholder' => 'Seleccione una categoría']) !!}
    @error('service_category_id')
        <small class="text-red-400">{{$message}}</small>
    @enderror
</div>

