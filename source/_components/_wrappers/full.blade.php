@props([
    'page',
    'as' => 'div',
])

<{{ $as }} {{ $attributes->merge(['class' => 'w-full flex flex-col flex-auto -mx-4 -mt-24 lg:mt-0']) }}>
    {{ $slot }}
</{{ $as }}>