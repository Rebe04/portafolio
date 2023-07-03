<button {{ $attributes->merge(['type' => 'button', 'class' => 'border-est-0.5 capitalize border-gray-500 px-est-16 py-est-4 text-est-16 rounded-sm text-white hover:bg-est-orange hover:border-transparent']) }}>
    {{ $slot }}
</button>
