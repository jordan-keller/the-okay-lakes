{{-- Song Art Gallery Component --}}
<div class="w-full py-12">
    <div class="grid grid-cols-3 md:grid-cols-4 gap-4 md:gap-6">
        @foreach($songs ?? [] as $slug => $song)
            <div class="aspect-square overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 group">
                <img 
                    src="{{ $song['image'] }}" 
                    alt="{{ $song['title'] }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                    loading="lazy"
                >
            </div>
        @endforeach
    </div>
</div>
