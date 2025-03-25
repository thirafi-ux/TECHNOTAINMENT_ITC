<x-layout>
    <section class="flex bg-neutral-700">
        <x-admin.sidebar />
        <main class="w-full h-screen bg-neutral-800 rounded-tl-3xl p-10">
            <h1 class="text-white text-3xl">Competition</h1>
            {{ $competitions->links() }}
        </main>
    </section>
</x-layout>
