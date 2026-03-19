<nav class="hidden lg:flex text-lg tracking-wider gap-7 font-serif font-semibold">
    @foreach($page->nav as $item)
        
            <a title="{{ $page->siteName }} {{ $item['label'] }}"
            href="{{ $item['href'] }}"
            class="text-[var(--text)]/70 transition duration-300 hover:text-[var(--text)] {{ $page->isActive($item['href']) ? 'active text-[var(--text)]/100' : '' }}"
        >
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>