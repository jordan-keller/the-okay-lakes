<nav
  class="fixed bottom-0 left-0 right-0 z-20 border-t border-white/[0.06] bg-bg/85 backdrop-blur-sm"
  x-data="{ open: null }"
>
  <div class="flex">

    {{-- Watch --}}
    <div
      class="relative flex-1 border-r border-white/[0.06] transition-opacity duration-300"
      :class="open && open !== 'watch' ? 'opacity-30' : 'opacity-100'"
    >
      <div class="absolute bottom-full left-0 right-0" style="overflow: visible;">
        <div
          class="overflow-hidden border-white/[0.06] bg-black/95 transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)]"
          :style="open === 'watch' ? 'max-height: 300px; border-top-width: 1px;' : 'max-height: 0px; border-top-width: 0px;'"
        >
          <a href="#" class="redshift-nav-item">Album Art</a>
          <a href="#" class="redshift-nav-item">Album Art (Trailer / Gallery)</a>
          <a href="#" class="redshift-nav-item">Inside the Studio (Trailer)</a>
        </div>
      </div>
      <button
        class="flex h-11 w-full items-center justify-center gap-1.5 group"
        @click="open = open === 'watch' ? null : 'watch'"
      >
        <span class="text-[10px] uppercase tracking-[0.22em] text-white/35 transition-colors group-hover:text-white/70" :class="open === 'watch' ? '!text-white/70' : ''">Watch</span>
        <span class="text-[8px] text-white/15 transition-all duration-300 group-hover:text-white/40 inline-block" :class="open === 'watch' ? 'rotate-180 !text-white/40' : ''">▲</span>
      </button>
    </div>

    {{-- Read --}}
    <div
      class="relative flex-1 border-r border-white/[0.06] transition-opacity duration-300"
      :class="open && open !== 'read' ? 'opacity-30' : 'opacity-100'"
    >
      <div class="absolute bottom-full left-0 right-0" style="overflow: visible;">
        <div
          class="overflow-hidden border-white/[0.06] bg-black/95 transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)]"
          :style="open === 'read' ? 'max-height: 300px; border-top-width: 1px;' : 'max-height: 0px; border-top-width: 0px;'"
        >
          <a href="/about" class="redshift-nav-item">About</a>
          <a href="/lyrics" class="redshift-nav-item">Lyrics</a>
          <a href="/liner-notes" class="redshift-nav-item">Liner Notes</a>
          <a href="/newsletter" class="redshift-nav-item">Newsletter</a>
        </div>
      </div>
      <button
        class="flex h-11 w-full items-center justify-center gap-1.5 group"
        @click="open = open === 'read' ? null : 'read'"
      >
        <span class="text-[10px] uppercase tracking-[0.22em] text-white/35 transition-colors group-hover:text-white/70" :class="open === 'read' ? '!text-white/70' : ''">Read</span>
        <span class="text-[8px] text-white/15 transition-all duration-300 group-hover:text-white/40 inline-block" :class="open === 'read' ? 'rotate-180 !text-white/40' : ''">▲</span>
      </button>
    </div>

    {{-- Listen --}}
    <div
      class="relative flex-1 transition-opacity duration-300"
      :class="open && open !== 'listen' ? 'opacity-30' : 'opacity-100'"
    >
      <div class="absolute bottom-full left-0 right-0" style="overflow: visible;">
        <div
          class="overflow-hidden border-white/[0.06] bg-black/95 transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)]"
          :style="open === 'listen' ? 'max-height: 300px; border-top-width: 1px;' : 'max-height: 0px; border-top-width: 0px;'"
        >
          <a href="/listen#bandcamp" class="redshift-nav-item">Bandcamp</a>
          <a href="/listen#spotify" class="redshift-nav-item">Spotify</a>
          <a href="/listen#apple-music" class="redshift-nav-item">Apple Music</a>
          <a href="/listen#youtube-music" class="redshift-nav-item">YouTube Music</a>
        </div>
      </div>
      <button
        class="flex h-11 w-full items-center justify-center gap-1.5 group"
        @click="open = open === 'listen' ? null : 'listen'"
      >
        <span class="text-[10px] uppercase tracking-[0.22em] text-white/35 transition-colors group-hover:text-white/70" :class="open === 'listen' ? '!text-white/70' : ''">Listen</span>
        <span class="text-[8px] text-white/15 transition-all duration-300 group-hover:text-white/40 inline-block" :class="open === 'listen' ? 'rotate-180 !text-white/40' : ''">▲</span>
      </button>
    </div>

  </div>
</nav>

<style>
  .redshift-nav-item {
    display: block;
    padding: 10px 20px;
    font-size: 12px;
    font-family: monospace;
    color: rgb(255 255 255 / 0.25);
    border-bottom: 1px solid rgb(255 255 255 / 0.04);
    text-decoration: none;
    transition: color 0.15s, padding-left 0.2s;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .redshift-nav-item:last-child { border-bottom: none; }
  .redshift-nav-item:hover {
    color: rgb(255 255 255 / 0.85);
    padding-left: 26px;
  }
  .redshift-nav-item::before {
    content: '—';
    margin-right: 8px;
    font-size: 9px;
    color: transparent;
    transition: color 0.15s;
  }
  .redshift-nav-item:hover::before {
    color: #8c1a00;
  }
</style>