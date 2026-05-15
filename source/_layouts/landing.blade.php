<!DOCTYPE html>
<html lang="en">

<x-head :page="$page" />

<body 
  class="min-h-screen w-full layout-bg items-center justify-center {{ $page->body_class ?? '' }}"
  @if($page->bg_image) style="--bg-image: url('{{ $page->bg_image }}')" @endif
>
  @yield('body')

  @stack('scripts')
</body>
</html>