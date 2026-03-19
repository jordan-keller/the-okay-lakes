---
title: Liner Notes
description: Liner notes for the album Redshift by The Okay Lakes
---

@extends('_layouts.main')

@section('body')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 p-3">
        @foreach($liner_notes->sortBy('track') as $note)
            @php $song = $page->songs[$note->getFilename()] @endphp
            <a href="{{ $note->getUrl() }}" class="block group">
                <div class="text-center overflow-hidden shadow-sm hover:shadow-md text-[var(--text)]/70 hover:text-[var(--text)] transition-shadow">
                    <div class="aspect-square overflow-hidden">
                        <img
                            class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-300"
                            src="{{ $song['image'] }}"
                            alt="{{ $song['title'] }}"
                            loading="lazy"
                        />
                    </div>
                    <div class="p-3">
                        <div class="text-base font-medium line-clamp-2 font-title uppercase tracking-wide">{{ $song['title'] }}</div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection