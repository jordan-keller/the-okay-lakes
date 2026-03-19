---
title: Lyrics Booklet
description: A one-page lyric booklet for Redshift by The Okay Lakes
---
@extends('_layouts.main')

@section('body')

{{-- <x-wrappers.full-bleed as="section">

<x-layout-full :page="$page"> --}}


<nav
    id="booklet-nav"
    class="hidden lg:flex flex-row items-center gap-6 sticky bottom-0 z-40 px-8 py-4 overflow-x-auto scrollbar-none"
    style="mask-image: linear-gradient(to right, transparent 0%, black 4%, black 96%, transparent 100%);
           -webkit-mask-image: linear-gradient(to right, transparent 0%, black 4%, black 96%, transparent 100%);"
    aria-label="Track navigation"
>
    @foreach($lyrics->sortBy('track') as $lyric)
    @php $song = $page->songs[$lyric->getFilename()] @endphp
        <a
            href="#track-{{ $song['track'] }}"
            data-track="{{ $song['track'] }}"
            class="booklet-nav-link flex-none"
        >
            <span class="nav-label text-[10px] font-title uppercase tracking-widest text-[var(--text)]/60 hover:text-[var(--text)] transition-colors duration-200 whitespace-nowrap">
                {{ $song['title'] }}
            </span>
        </a>
    @endforeach
</nav>

<div class="booklet-songs">

    @foreach($lyrics->sortBy('track') as $lyric)
    @php $song = $page->songs[$lyric->getFilename()] @endphp

    <section
        id="track-{{ $song['track'] }}"
        class="booklet-song relative flex flex-col lg:flex-row min-h-screen items-start"
        data-track="{{ $song['track'] }}"
    >

        {{-- ALBUM ART REGION --}}
        <div class="
    art-region
    lg:w-1/2 lg:flex-none
    lg:sticky lg:top-0 lg:h-screen lg:self-start
    flex items-start justify-start
    overflow-hidden
">
            <img
                src="{{ $song['image'] }}"
                alt="{{ $song['title'] }} album art"
                class="w-full h-64 sm:h-80 lg:h-screen object-contain"
                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
            />
        </div>

        {{-- LYRICS REGION --}}
        <div class="
            lyric-region
            lg:w-1/2 lg:flex-none
            flex flex-col justify-center
            px-8 py-12 lg:py-24 xl:px-16
            min-h-[60vh] lg:min-h-screen
        ">
            <div class="max-w-lg">

                <h2 class="text-3xl xl:text-4xl font-bold font-title uppercase tracking-wide text-[var(--text)] mb-8 text-balance">
                    {{ $song['title'] }}
                </h2>

                <div class="content prose max-w-none text-lg/8 text-[var(--text)]/80">
                    {!! $lyric->getContent() !!}
                </div>

            </div>
        </div>

    </section>

    @endforeach

</div>

{{-- </x-layout-full>

</x-wrappers.full-bleed> --}}

@endsection

@push('scripts')
<script>
(function () {
    const LG = 1024;

    function initScrollSpy() {
        if (window.innerWidth < LG) return;

        const sections = document.querySelectorAll('.booklet-song[data-track]');
        const links    = document.querySelectorAll('.booklet-nav-link[data-track]');

        if (!sections.length || !links.length) return;

        const nav = document.getElementById('booklet-nav');
        const NAV_PADDING = 32; // matches px-8 on the nav

        function snapToLeft(link) {
            if (!nav || !link) return;
            nav.scrollTo({ left: link.offsetLeft - NAV_PADDING, behavior: 'smooth' });
        }

        function setActive(track) {
            links.forEach(link => {
                const label = link.querySelector('.nav-label');
                const isActive = link.dataset.track === String(track);

                label.classList.toggle('text-[var(--text)]',    isActive);
                label.classList.toggle('text-[var(--text)]/60', !isActive);

                if (isActive) snapToLeft(link);
            });
        }

        nav.addEventListener('wheel', e => {
            if (e.deltaY === 0) return;
            e.preventDefault();
            nav.scrollBy({ left: e.deltaY * 1.5, behavior: 'smooth' });
        }, { passive: false });

        const observer = new IntersectionObserver(
            entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        setActive(entry.target.dataset.track);
                    }
                });
            },
            { rootMargin: '-40% 0px -40% 0px', threshold: 0 }
        );

        sections.forEach(section => observer.observe(section));

        links.forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const target = document.getElementById('track-' + link.dataset.track);
                if (target) {
                    setActive(link.dataset.track);
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        setActive(sections[0]?.dataset.track);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollSpy);
    } else {
        initScrollSpy();
    }
})();
</script>
@endpush