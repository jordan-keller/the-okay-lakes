<div class="relative flex items-center justify-center min-h-screen w-screen">
    <div class="inset-0 z-10 flex items-start justify-center pt-5 w-screen h-screen">
            <a href="./home">
                @include('_partials.lockup')
            </a>
    </div>
    
    <img
        src="/assets/img/redshift_album_art.webp"
        alt="Redshift album art"
        class="inset-0 w-full h-full lg:w-auto lg:h-auto lg:max-h-screen lg:relative object-cover lg:object-contain mx-auto scale-110 p-8 lg:object-contain mx-auto scale-90 lg:object-contain mx-auto"
        style="
  -webkit-mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 85%);
  mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 85%);
"
    >

    {{-- vignette overlay --}}
    <div class="inset-0 z-[5] pointer-events-none"
         style="background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,0.45) 85%, rgba(0,0,0,0.65) 100%);"
    ></div>