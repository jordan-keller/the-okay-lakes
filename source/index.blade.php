@extends('_layouts.redshift')

@include('_partials.bg-music')

@section('body')
    {{-- Hero Section --}}
    @include('redshift.hero')

    {{-- About Section (includes gallery, quotes, videos) --}}
    @include('redshift.about')

    {{-- Lyric Booklet Section --}}
    <section class="py-16 lg:py-24">
        @include('redshift.lyrics', [
            'songs' => $page->songs,
            'lyrics' => $lyrics ?? []
        ])
    </section>

    {{-- Credits Section --}}
    @include('redshift.credits', [
        'credits' => [
            ['role' => 'Recording & Production', 'names' => ['The Okay Lakes']],
            ['role' => 'Mixing & Mastering', 'names' => ['Engineer Name']],
            ['role' => 'Artwork & Design', 'names' => ['Designer Name']],
            ['role' => 'Special Thanks', 'names' => ['Makena Hartlin', 'Additional Artist']],
        ],
        'creditsText' => 'Recorded in Michigan. Copyright © 2024 The Okay Lakes. All rights reserved.'
    ])
@endsection
