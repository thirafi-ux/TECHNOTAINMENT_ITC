<x-layout>
    <section class="flex bg-neutral-100">
        <x-admin.sidebar />
        <main class="w-full h-screen bg-neutral-100 md:rounded-tl-3xl p-5">
            <x-admin.header header="Competition" />
            {{ $competitions->links() }}
        </main>
    </section>
</x-layout>
