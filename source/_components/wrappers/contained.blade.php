@props([
    'page',
    'as' => 'div',
])

<{{ $as }} {{ $attributes->merge(['class' => 'max-w-3xl flex flex-col mx-auto flex-auto lg:mt-0']) }}>
    {{ $slot }}
</{{ $as }}>