@extends('_layouts.main')

@section('body')
@php $song = $page->songs[$page->getFilename()] @endphp
<article class="liner-notes">

    <header class="liner-notes__header">
        <img
            src="{{ $song['image'] }}"
            alt="{{ $song['title'] }} album art"
            class="liner-notes__art"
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
@endsection