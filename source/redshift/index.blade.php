---
bg_image: /assets/img/layout_bg.jpg
---

@extends('_layouts.redshift')

@section('body')

<div class="relative flex items-center justify-center min-h-screen w-screen">
    <div class="absolute inset-0 z-10 flex items-start justify-center pt-5 w-screen h-screen">
            <a href="./home">
                @include('_partials.lockup')
            </a>
    </div>
    
    <img
        src="/assets/img/redshift_album_art.webp"
        alt="Redshift album art"
        class="absolute inset-0 w-full h-full lg:w-auto lg:h-auto lg:max-h-screen lg:relative object-cover lg:object-contain mx-auto scale-110 p-8 lg:object-contain mx-auto scale-90 lg:object-contain mx-auto"
        style="
  -webkit-mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 85%);
  mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 85%);
"
    >

    {{-- vignette overlay --}}
    <div class="absolute inset-0 z-[5] pointer-events-none"
         style="background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,0.45) 85%, rgba(0,0,0,0.65) 100%);"
    ></div>



    {{-- nav --}}
    <div class="absolute inset-0 z-10 flex items-end justify-center pb-10">
        <x-wrappers.contained>
            @include('redshift._nav')
        </x-wrappers.contained>
    </div>

    @include('_partials.bg-music')

</div>

<div>
    @include('redshift.about')
</div>

@endsection