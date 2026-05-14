@props(['author' => null, 'work' => null])

<figure class="quote-block" {{ $attributes }}>
  <blockquote class="quote">
    {{ $slot }}
  </blockquote>
  
  @if($author || $work)
    <figcaption class="quote-attribution text-right mr-20">
      @if($author)
        <span class="quote-author">{{ $author }}</span>
      @endif
      
      @if($work)
        <span class="quote-work">"{{ $work }}"</span>
      @endif
    </figcaption>
  @endif
</figure>