@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-b-est-0.5 border-transparent border-b-gray-400 bg-est-dark text-white placeholder:text-gray-400 hover:border-b-est-orange focus:border-b-est-orange focus:border-transparent ckeck-input']) !!}>
