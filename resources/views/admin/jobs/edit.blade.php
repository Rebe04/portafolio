<x-admin-layout>
    <div class="w-full flex justify-between items-center mb-est-40">
        <h1 class="font-work text-4xl font-bold text-est-dark">Nuevo Trabajo</h1>
    </div>
    <div class="shadow rounded-lg bg-white border border-gray-200 w-full p-est-16">
        <div class="overflow-x-scroll overflow-hidden lg:overflow-x-hidden rounded-lg m-5 flex flex-col justify-center items-center w-full">
            <div class="overflow-x-scroll overflow-hidden lg:overflow-x-hidden rounded-lg m-5 flex flex-col justify-center items-center w-full">
                <div class="w-5/12 mb-est-16 border shadow-md shadow-est-light rounded-md p-est-16">
                    <h2 class="font-work text-2xl font-bold text-est-dark mb-est-24 text-center">Cargue de imagenes del proyecto</h2>
                    <form action="{{ route('admin.jobs.files', $job) }}"
                    method="POST"
                    class="dropzone"
                    id="my-awesome-dropzone"></form>
                </div>

                <hr class="border border-est-light my-est-16" />

                @livewire('admin.upload-images', ['job' => $job])
            </div>
            {!! Form::model($job, ['route' => ['admin.jobs.update', $job], 'autocomplete' => 'off', 'class' => 'w-5/12 mx-auto', 'files' => true, 'method' => 'put']) !!}

            @include('admin.jobs.partials.form')

            <div class="w-full px-3 flex justify-center">
                {!! Form::submit('Actualizar trabajo', ['class' => 'w-full text-center py-est-8 cursor-pointer mt-est-8 bg-est-dark rounded-md text-white hover:bg-est-dark-three']) !!}
            </div>

            {!! Form::close() !!}
        </div>
    </div>
    @section('css')
        <style>
            .image-wrapper{
                position: relative;
                padding-bottom: 56.25%;
            }

            .image-wrapper img{
                position: absolute;
                object-fit: cover;
                width: 100%;
                height: 100%;
            }
        </style>
    @endsection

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

        Dropzone.options.myAwesomeDropzone = {
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            dictDefaultMessage: "Arrastra o elige una imagen del ordenador una imagen",
            acceptedFiles: 'image/*',
            paramName: "file",
            maxFilesize: 2,
            complete: function(file){
                this.removeFile(file);
            },
            queuecomplete: function(){
                Livewire.emit('refreshJob');
            },
        };

    </script>

    @endsection
</x-admin-layout>

