<!DOCTYPE html>
<html lang="en">

<x-head :page="$page" />

<body class="flex flex-col min-h-screen">

    @include('_partials.header')
    @include('_nav.menu-responsive')

    <main role="main" class="flex-auto w-full">
        @yield('body')
    </main>

    @include('_partials.footer')

    @stack('scripts')
</body>
</html>