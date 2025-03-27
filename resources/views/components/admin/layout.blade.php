@props([
    'header' => null,
])

<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-neutral-100 md:rounded-tl-3xl p-5 flex flex-col">
            <x-admin.header :header="$header" />
            <div class="w-full bg-white shadow-lg rounded-3xl p-5">
                {{ $slot }}
            </div>
        </main>
    </section>
</x-layout>
