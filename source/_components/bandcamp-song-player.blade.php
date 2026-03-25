{{-- Single track
<x-bandcamp-song-player
    album="3927837213"
    track="2151961144"
    url="https://theokaylakes.bandcamp.com/album/redshift-layers"
    title="Redshift (Layers) by The Okay Lakes"
/>

{{-- Full album player (omit track) 
<x-bandcamp-song-player
    album="3927837213"
    url="https://theokaylakes.bandcamp.com/album/redshift-layers"
    title="Redshift (Layers) by The Okay Lakes"
/> 
//////
//////
/////
--}}


@props([
    'album',
    'track' => null,
    'url' => '#',
    'title' => 'Listen on Bandcamp',
])

@php
    $src = "https://bandcamp.com/EmbeddedPlayer/album={$album}/size=large/bgcol=ffffff/linkcol=0687f5/tracklist=false/artwork=small/"
        . ($track ? "track={$track}/" : "")
        . "transparent=true/";
@endphp

<iframe
    style="border: 0; width: 100%; height: 120px;"
    src="{{ $src }}"
    seamless
><a href="{{ $url }}">{{ $title }}</a></iframe>