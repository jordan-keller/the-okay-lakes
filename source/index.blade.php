---

bg_image: /assets/img/layout_bg.jpg

---

@extends('_layouts.full')

@section('body')

<div class="relative flex items-center justify-center min-h-screen">
  
<img 
  src="/assets/img/redshift_album_art.webp" 
  title="Redshift by The Okay Lakes, an album for late night drives on Midwest backroads" 
  class="max-h-screen w-auto h-auto object-contain"
  alt="Redshift album art"
  style="mask-image: linear-gradient(to bottom, transparent 0%, black 10%, black 90%, transparent 100%), linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%); -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 10%, black 90%, transparent 100%), linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%); -webkit-mask-composite: source-in; mask-composite: intersect;"
>
<a href="/home">
<div class="absolute inset-0 z-10 flex items-center justify-center" style="animation: breathe 20s ease-in-out infinite;">  @include('_partials.lockup')
  </div>
  </a>

</div>

    @include('_partials.bg-music')

@endsection