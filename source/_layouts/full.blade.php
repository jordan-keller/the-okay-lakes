<!DOCTYPE html>
<html lang="en">

<x-head :page="$page" />

<body
  class="flex min-h-screen w-full layout-bg items-center justify-center"
  @if($page->bg_image) style="--bg-image: url('{{ $page->bg_image }}')" @endif
>
  @yield('body')

  @stack('scripts')
</body>
</html>