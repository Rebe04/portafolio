@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal leading-5 text-est-orange focus:outline-none focus:border-indigo-700 transition'
            : 'inline-flex items-center font-sans px-1 pt-1 text-est-18 font-normal leading-5 text-white hover:text-gray-300 focus:text-gray-300 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
