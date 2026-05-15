<!DOCTYPE html>
<html lang="en" class="h-full">
    <x-head :page="$page" />

    <body
        class="relative min-h-full w-full flex flex-col layout-bg {{ $page->body_class ?? '' }}"
        @if($page->bg_image) style="--bg-image: url('{{ $page->bg_image }}')" @endif
    >
        <header class="relative z-10 bg-gradient-to-b to-transparent from-[var(--bg)]/60">
            @include('_partials.header')
            @include('_nav.menu-responsive')
        </header>

        <main class="relative z-10 flex-1 w-full mt-[2.5rem]">
            @yield('body')
        </main>

        @include('_partials.footer')

        @stack('scripts')
    </body>
</html>