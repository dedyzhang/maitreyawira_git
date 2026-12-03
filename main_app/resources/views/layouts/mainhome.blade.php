<!DOCTYPE html>
<html lang="id">
    <head>
        @include('layouts.headhome')
    </head>
    <body class="site-public font-jakarta text-mw-navy bg-white antialiased" id="body-place">
        @include('layouts.navbarhome')
        @yield('container')
        {{-- Footer --}}
        @include('layouts.foothome')
    </body>
</html>
