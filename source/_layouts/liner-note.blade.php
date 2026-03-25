@extends('_layouts.main')

@php $song = $page->songs[$page->getFilename()] @endphp
@section('bg_image', $song['bg'] ?? '')

@section('body')
@section('bg_image', $song['bg'] ?? '')
@php $song = $page->songs[$page->getFilename()] @endphp

<x-wrappers.contained>
<article class="liner-notes">

    <header class="liner-notes__header">
        <img
            src="{{ $song['image'] }}"
            alt="{{ $song['title'] }} album art"
            class="liner-notes__art max-w-1/2"
        >
        <div class="liner-notes__meta">
            <p class="liner-notes__album">{{ $song['album'] }}</p>
            <p class="liner-notes__track">Track {{ $song['track'] }}</p>
            <h1 class="liner-notes__title">{{ $song['title'] }}</h1>
        </div>
    </header>

    <div class="liner-notes__content">
        @yield('content')
    </div>

</article>
</x-contained>
@endsection