@props(['page'])

<div
  class="layout-bg min-h-screen min-w-full flex flex-col flex-auto place-content-center items-center border-1"
  @if($page->bg_image) style="--bg-image: url('{{ $page->bg_image }}')" @endif
  {{ $attributes }}
>
  {{ $slot }}
</div>