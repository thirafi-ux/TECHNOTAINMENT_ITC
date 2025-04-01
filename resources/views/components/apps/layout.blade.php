<x-layout>
    <!-- Header -->
    @include('components.apps.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    {{-- @include('components.apps.footer') --}}
</x-layout>
