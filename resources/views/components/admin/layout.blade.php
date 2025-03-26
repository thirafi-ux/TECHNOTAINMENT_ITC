<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-neutral-100 md:rounded-tl-3xl p-5 flex flex-col">
            <x-admin.header header="Competition" />
            <div class="w-full bg-white shadow-lg rounded-3xl p-5">
                <div class="overflow-x-auto rounded-lg p-5 border border-gray-200 shadow-md">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </section>
</x-layout>
