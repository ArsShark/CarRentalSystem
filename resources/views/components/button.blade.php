<button {{ $attributes->merge(['type' => 'submit', 'class' => 'rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700']) }}>
    {{ $slot }}
</button>