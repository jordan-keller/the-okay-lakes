{{-- Video Embed Component --}}
<div class="w-full flex justify-center py-8 lg:py-12">
    <div class="w-full px-4 lg:px-0 lg:w-2/3">
        <div class="aspect-video rounded-lg overflow-hidden shadow-lg">
            <iframe 
                class="w-full h-full"
                src="https://www.youtube.com/embed/{{ $youtube_id }}"
                title="{{ $title ?? 'Video' }}"
                loading="lazy"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>
