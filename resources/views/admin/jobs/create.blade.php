<x-admin-layout>
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark">Nuevo Trabajo</h1>
    </div>
    <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
        <div class="overflow-x-scroll overflow-hidden lg:overflow-x-hidden rounded-lg m-5 flex flex-col justify-center items-center w-full">
            {!! Form::open(['route' => 'admin.jobs.store', 'autocomplete' => 'off', 'class' => 'w-5/12 mx-auto', 'files' => true]) !!}

            @include('admin.jobs.partials.form')

            <div class="w-full px-3 flex justify-center">
                {!! Form::submit('Continuar', ['class' => 'w-full text-center py-est-8 cursor-pointer mt-est-8 bg-est-dark rounded-md text-white hover:bg-est-dark-three']) !!}
            </div>

            {!! Form::close() !!}
        </div>
    </div>

    @section('js')

    <script src="https://cdn.ckeditor.com/ckeditor5/29.1.0/classic/ckeditor.js"></script>

    <script src="{{ asset('vendor/jQuery-Plugin-stringToSlug-1.3/jquery.stringToSlug.min.js') }}"></script>
    <script>

        ClassicEditor
            .create( document.querySelector( '#description' ) )
            .catch( error => {
                console.error( error );
            } );

        $(document).ready(function() {
            $("#project_name").stringToSlug({
                setEvents: 'keyup keydown blur',
                getPut: '#slug',
                space: '-'
            });
        });

    </script>

    @endsection
</x-admin-layout>

