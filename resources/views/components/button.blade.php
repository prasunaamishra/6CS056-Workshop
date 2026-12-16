<!-- 
@props([
    'type' => 'button',
    'color' => 'blue'
])

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'rounded-md px-4 py-2 text-sm font-medium text-white transition',
        'bg-blue-600 hover:bg-blue-700' => $color === 'blue',
        'bg-green-600 hover:bg-green-700' => $color === 'green',
        'bg-red-600 hover:bg-red-700' => $color === 'red',
        'bg-gray-600 hover:bg-gray-700' => $color === 'gray',
    ]) }}
>
    {{ $slot }}
</button> -->
