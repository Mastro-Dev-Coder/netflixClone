<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-netflix-red hover:bg-netflix-red-hover text-white font-bold rounded-lg transition-colors duration-200']) }}>
    {{ $slot }}
</button>
