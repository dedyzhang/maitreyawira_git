<!DOCTYPE html>
<html lang="id">
    <head>
        @include('layouts.head')
    </head>
    <body class="admin-shell font-jakarta antialiased w-full overflow-x-hidden">
        {{-- Sidebar --}}
        @include('layouts.sidebar')
        {{-- Top bar --}}
        @include('layouts.navbar')

        {{-- Main Content --}}
        <main class="admin-main lg:ml-64">
            <div class="mx-auto max-w-[1400px] px-4 pt-20 pb-10 sm:px-6 lg:px-8 lg:pt-24">
                @yield('container')
            </div>
        </main>
    </body>
</html>
