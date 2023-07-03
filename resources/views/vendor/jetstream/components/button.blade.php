<button {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-est-orange font-normal text-est-16 px-est-16 py-est-4 rounded-sm border-est-0.5 border-transparent text-white hover:bg-transparent hover:border-gray-400']) }}>
    {{ $slot }}
</button>
