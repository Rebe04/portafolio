<x-admin-layout>
    <div class="flex items-center justify-between w-full mb-est-40">
        <h1 class="text-4xl font-bold font-work text-est-dark">Editar post {{ $post->name }}</h1>
    </div>
    <div class="w-full bg-white border border-gray-200 rounded-lg shadow p-est-16">
        <div
            class="flex flex-col items-center justify-center w-full m-5 overflow-hidden overflow-x-scroll rounded-lg lg:overflow-x-hidden">
            {!! Form::model($post, [
                'route' => ['admin.posts.update', $post],
                'autocomplete' => 'off',
                'class' => 'w-5/12 mx-auto',
                'files' => true,
                'method' => 'put',
            ]) !!}

            @include('admin.posts.partials.form')

            <div class="flex justify-center w-full px-3">
                {!! Form::submit('Actualizar Post', [
                    'class' =>
                        'w-full text-center py-est-8 cursor-pointer mt-est-8 bg-est-dark rounded-md text-white hover:bg-est-dark-three',
                ]) !!}
            </div>

            {!! Form::close() !!}
        </div>
    </div>

    @section('css')
        <style>
            .image-wrapper {
                position: relative;
                padding-bottom: 56.25%;
            }

            .image-wrapper img {
                position: absolute;
                object-fit: cover;
                width: 100%;
                height: 100%;
            }
        </style>
    @endsection

    @section('js')
        <script src="{{ asset('js/ckeditor/build/ckeditor.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/prism.min.js"></script>

        <script src="{{ asset('vendor/jQuery-Plugin-stringToSlug-1.3/jquery.stringToSlug.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                $("#name").stringToSlug({
                    setEvents: 'keyup keydown blur',
                    getPut: '#slug',
                    space: '-'
                });
            });

            ClassicEditor
                .create(document.querySelector('#extract'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#content'), {
                    link: {
                        decorators: {
                            openInNewTab: {
                                mode: 'manual', // Modo manual para permitir la selección del usuario
                                label: 'Open in new tab', // Texto que aparece en el editor
                                attributes: {
                                    target: '_blank', // Atributo que queremos añadir
                                    rel: 'noopener noreferrer' // Seguridad adicional
                                }
                            }
                        }
                    },
                    codeBlock: {
                        languages: [{
                                language: 'css',
                                label: 'CSS'
                            },
                            {
                                language: 'html',
                                label: 'HTML'
                            },
                            {
                                language: 'js',
                                label: 'JS'
                            }
                        ]
                    },
                    toolbar: [...ClassicEditor.defaultConfig.toolbar.items, 'codeBlock']
                })
                .catch(error => {
                    console.error(error);
                });

            //Cambiar imagen
            document.getElementById("file").addEventListener('change', cambiarImagen);

            function cambiarImagen(event) {
                var file = event.target.files[0];

                var reader = new FileReader();
                reader.onload = (event) => {
                    document.getElementById("picture").setAttribute('src', event.target.result);
                };

                reader.readAsDataURL(file);
            }
        </script>
    @endsection
</x-admin-layout>
