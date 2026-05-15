@extends('_layouts.redshift')
    @section('body')
        @include('_partials.bg-music')
        @include('redshift.hero')
        @include('redshift.about')
        @include('redshift.lyrics', ['songs' => $page->songs])
        @include('redshift.jumpoff')
@endsection

