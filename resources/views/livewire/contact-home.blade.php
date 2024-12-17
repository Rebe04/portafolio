<div class="mx-est-16 sm:mx-est-72 md:mx-est-104 lg:mx-est-84 xl:mx-auto max-w-est-max pb-est-80">
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border-est-0.5 -mt-est-8 border-est-orange">
            <p class="font-normal tracking-wider text-est-16 text-est-orange">
                {{ __('layout.contact') }}
            </p>
        </div>
        <h2 class="font-bold text-center text-white text-est-48 md:text-est-75 font-work">{{ __('layout.contact-text') }}
        </h2>
        @if (session('info'))
            <div class="mx-auto w-est-304 mb-est-24" x-data="{ open: true }">

                <div :class="{ 'block': open, 'hidden': !open }" id="toast-default"
                    class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-est-dark"
                    role="alert">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-500 bg-blue-100 rounded-lg dark:bg-est-dark-three dark:text-blue-200">
                        <i class="fa-solid fa-circle-check text-est-orange"></i>
                    </div>
                    <div class="ml-3 text-sm font-normal">{{ session('info') }}</div>
                    <button x-on:click="open = !open" type="button"
                        class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                        data-collapse-toggle="toast-default" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
    <script>
        function onSubmitForm(event) {
            event.preventDefault(); // Evita el envío automático del formulario
            grecaptcha.enterprise.ready(function() {
                grecaptcha.enterprise.execute('{{ config('services.recaptcha.site_key') }}', {
                    action: 'submit'
                }).then(function(token) {
                    // Inserta el token en el input oculto
                    document.getElementById('g-recaptcha-response').value = token;
                    // Envía el formulario manualmente
                    document.getElementById('contact-form').submit();
                });
            });
        }
        setInterval(function() {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {
                    action: 'refresh'
                })
                .then(function(token) {
                    document.getElementById('g-recaptcha-response').value = token;
                });
        }, 110000);
    </script>
    <div class="w-full lg:px-est-160">
        {!! Form::open(['route' => 'contact.create', 'autocomplete' => 'off', 'id' => 'contact-form']) !!}
        <div class="grid grid-cols-2 gap-est-16">
            <div class="flex flex-col col-span-1">
                {!! Form::text('name', null, [
                    'placeholder' => 'Tu nombre',
                    'class' =>
                        'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                ]) !!}
                @error('name')
                    <small class="text-red-400">{{ $message }}</small>
                @enderror
            </div>
            <div class="flex flex-col col-span-1">
                {!! Form::text('email', null, [
                    'placeholder' => 'Tu Email',
                    'class' =>
                        'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                ]) !!}
                @error('email')
                    <small class="text-red-400">{{ $message }}</small>
                @enderror
            </div>
            <div class="flex flex-col col-span-2 mt-est-48">
                {!! Form::text('subject', null, [
                    'placeholder' => 'Sujeto',
                    'class' =>
                        'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                ]) !!}
                @error('subject')
                    <small class="text-red-400">{{ $message }}</small>
                @enderror
            </div>
            <div class="flex flex-col col-span-2 mt-est-48">
                {!! Form::textarea('message', null, [
                    'placeholder' => 'Mensaje',
                    'class' =>
                        'h-est-200 border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input',
                ]) !!}
                @error('message')
                    <small class="text-red-400">{{ $message }}</small>
                @enderror
            </div>
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
            <div class="flex justify-center col-span-2">
                {!! Form::button('Enviar Mensaje', [
                    'class' =>
                        'bg-est-orange font-normal text-est-20 px-est-32 py-est-16 mt-est-48 rounded-sm border-transparent text-white hover:bg-transparent cursor-pointer hover:border-est-0.5 hover:border-gray-400',
                    'onclick' => 'onSubmitForm(event)',
                ]) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>
    @push('modals')
        <!-- Replace the variables below. -->
        {{-- {!! NoCaptcha::renderJs() !!} --}}
        {{-- {!! NoCaptcha::display() !!} --}}
    @endpush
</div>
