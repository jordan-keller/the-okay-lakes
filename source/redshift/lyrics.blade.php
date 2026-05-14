{{-- Lyric Booklet Component - Horizontal Scroll --}}
<div class="w-screen overflow-hidden h-screen">
    {{-- Scroll Container --}}
    <div 
        class="flex overflow-x-scroll snap-x snap-mandatory scroll-smooth"
        id="lyricsScroll"
        style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">
        
        {{-- Loop through all songs from config --}}
        @forelse($songs ?? [] as $slug => $song)
            {{-- Find the corresponding lyric page from the lyrics collection --}}
            @php
                $lyricPage = collect($lyrics ?? [])->first(function ($item) use ($slug) {
                    return $item->getFilename() === $slug;
                });
            @endphp

            {{-- Song Slide --}}
            <div class="flex-shrink-0 w-full snap-start snap-always py-16 lg:py-24 px-4 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 max-w-6xl mx-auto">
                    {{-- Song Art (Letterboxed) --}}
                    <div class="w-full lg:w-1/3 flex items-center justify-center flex-shrink-0">
                        <div class="w-full max-w-xs aspect-square bg-slate-100 dark:bg-slate-800 rounded-lg overflow-hidden shadow-xl">
                            <img 
                                src="{{ $song['image'] }}" 
                                alt="{{ $song['title'] }}"
                                class="w-full h-full object-cover"
                                loading="lazy"
                            >
                        </div>
                    </div>

                    {{-- Lyrics Section --}}
                    <div class="w-full lg:w-2/3">
                        <div class="mb-4">
                            <h2 class="font-heading text-3xl lg:text-4xl">{{ $song['title'] }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">{{ $song['duration'] }}</p>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 text-sm lg:text-base leading-relaxed max-h-96 overflow-y-auto">
                            {{-- Lyrics Content from collection --}}
                            @if($lyricPage)
                                <div class="prose prose-sm dark:prose-invert max-w-none">
                                    {!! $lyricPage->getContent() !!}
                                </div>
                            @else
                                <p class="text-slate-400">Lyrics coming soon</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex-shrink-0 w-full snap-start snap-always flex items-center justify-center py-24">
                <p class="text-center text-slate-500">No songs available</p>
            </div>
        @endforelse
    </div>

    {{-- Scroll Indicators/Dots --}}
    <div class="flex justify-center gap-2 py-6 px-4 bg-slate-50 dark:bg-slate-800">
        @php $index = 0; @endphp
        @forelse($songs ?? [] as $slug => $song)
            <button 
                class="w-2 h-2 rounded-full bg-slate-300 dark:bg-slate-600 transition-all duration-300 hover:bg-slate-400 dark:hover:bg-slate-500"
                onclick="document.getElementById('lyricsScroll').scrollTo({left: window.innerWidth * {{ $index }}, behavior: 'smooth'})"
                aria-label="Go to {{ $song['title'] }}"
                data-slide="{{ $index }}"
            ></button>
            @php $index++; @endphp
        @empty
            <p class="text-slate-500">No songs available</p>
        @endforelse
    </div>
</div>

<style>
    /* Smooth scrolling */
    #lyricsScroll {
        scroll-behavior: smooth;
    }

    /* Hide scrollbar while keeping functionality */
    #lyricsScroll::-webkit-scrollbar {
        display: none;
    }
    #lyricsScroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scrollContainer = document.getElementById('lyricsScroll');
    const dots = document.querySelectorAll('[data-slide]');

    // Update dots on scroll
    scrollContainer.addEventListener('scroll', function() {
        const scrollLeft = scrollContainer.scrollLeft;
        const slideWidth = scrollContainer.offsetWidth;
        const currentSlide = Math.round(scrollLeft / slideWidth);
        
        dots.forEach((dot, index) => {
            if (index === currentSlide) {
                dot.classList.add('bg-slate-500', 'dark:bg-slate-400', 'w-8');
                dot.classList.remove('bg-slate-300', 'dark:bg-slate-600', 'w-2');
            } else {
                dot.classList.remove('bg-slate-500', 'dark:bg-slate-400', 'w-8');
                dot.classList.add('bg-slate-300', 'dark:bg-slate-600', 'w-2');
            }
        });
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            scrollContainer.scrollBy({ left: -scrollContainer.offsetWidth, behavior: 'smooth' });
        } else if (e.key === 'ArrowRight') {
            scrollContainer.scrollBy({ left: scrollContainer.offsetWidth, behavior: 'smooth' });
        }
    });
});
</script>
