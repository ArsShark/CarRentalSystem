<select {{ $attributes->merge(['class' => 'mt-1 block w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none']) }}>
    {{ $slot }}
</select>