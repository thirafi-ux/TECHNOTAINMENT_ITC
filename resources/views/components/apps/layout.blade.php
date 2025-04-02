<x-layout>
    <!-- Header -->
    <x-apps.navbar />

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    {{-- @include('components.apps.footer') --}}
</x-layout>
