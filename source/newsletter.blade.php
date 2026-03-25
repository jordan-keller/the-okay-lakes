---
title: About
description: A little bit about the site
---
@extends('_layouts.main')

@section('body')


    @foreach ($posts->where('featured', true) as $featuredPost)
        <div class="max-w-4xl mb-6 mx-auto">
            @if ($featuredPost->cover_image)
                <img src="{{ $featuredPost->cover_image }}" alt="{{ $featuredPost->title }} cover image" class="mb-6">
            @endif

            @component('_components.backdrop-overlay')
            <div class="p-6">

            <p class="text-sm my-2 tracking-widest uppercase">
                {{ $featuredPost->getDate()->format('M d, Y') }}
            </p>

            <div class="text-3xl mt-0 mb-1 text-[var(--text)]">
                <a href="{{ $featuredPost->getUrl() }}" title="Read {{ $featuredPost->title }}" class="font-normal capitalize">
                    {{ $featuredPost->title }}
                </a>
            </div>

            <p class="mt-0 mb-1">{!! $featuredPost->getExcerpt() !!}</p>

            <a href="{{ $featuredPost->getUrl() }}" title="Read - {{ $featuredPost->title }}" class="text-sm uppercase tracking-wide mb-4 text-[var(--text)] decoration-[var(--link)] underline underline-offset-7 hover:text-[var(--link)] hover:no-underline">
                Read
            </a>
        </div>

        @if (! $loop->last)
            <hr class="border-b my-6">
        @endif
        </div>
    @endcomponent
    @endforeach
    @endsection

     @include('_components.newsletter-signup')

    @foreach ($posts->where('featured', false)->take(6)->chunk(2) as $row)
        <div class="flex flex-col md:flex-row md:-mx-6">
            @foreach ($row as $post)
                <div class="w-full md:w-1/2 md:mx-6">
                    @include('_components.post-preview-inline')
                </div>

                @if (! $loop->last)
                    <hr class="block md:hidden w-full border-b mt-2 mb-6">
                @endif
            @endforeach
        </div>

        @if (! $loop->last)
            <hr class="w-full border-b mt-2 mb-6">
        @endif
    @endforeach