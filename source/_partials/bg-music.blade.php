<div x-data="bgMusic" x-init="init()" x-on:destroy="destroy()">
    <button 
        @click="toggle()"
        class="fixed bottom-6 right-6 z-50 p-3 bg-black/50 backdrop-blur-sm rounded-full text-white hover:bg-black/70 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white/50"
        :aria-label="isPlaying ? 'Mute background music' : 'Play background music'"
    >
        <!-- Sound On Icon -->
        <svg x-show="isPlaying" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9H7L12 4V20L7 15H3V9Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 8C17.5 9.5 18 11 18 12C18 13 17.5 14.5 16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M19 5C21.5 7.5 22 10 22 12C22 14 21.5 16.5 19 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        
        <!-- Sound Off Icon -->
        <svg x-show="!isPlaying" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9H7L12 4V20L7 15H3V9Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <line x1="18" y1="6" x2="22" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="22" y1="6" x2="18" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </button>
</div>