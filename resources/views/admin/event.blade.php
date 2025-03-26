<x-layout>
    <section class="flex bg-neutral-100">
        <x-admin.sidebar />
        <main class="w-full h-screen bg-neutral-100 rounded-tl-3xl p-5 flex flex-col gap-5">
            <x-admin.header header="Event" />
            <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white h-12 rounded-lg overflow-hidden">
                            <th class="text-black border border-neutral-700">NO</th>
                            <th class="text-black border border-neutral-700">LOGO</th>
                            <th class="text-black border border-neutral-700">NAME</th>
                            <th class="text-black border border-neutral-700">YEAR</th>
                            <th class="text-black border border-neutral-700">STATUS</th>
                            <th class="text-black border border-neutral-700">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr class="text-center h-12">
                                <td class="text-black bg-white">{{ $event->event_id }}</td>
                                <td class="text-black bg-white">
                                    <img src="{{ $event->logo }}" alt="logo" class="w-10 h-10">
                                </td>
                                <td class="text-black bg-white">
                                    {{ $event->event_name }}
                                </td>
                                <td class="text-black bg-white">
                                    {{ $event->event_year }}
                                </td>
                                <td class="text-black bg-white">
                                    {{ $event->event_status }}
                                </td>
                                <td class="text-black bg-white">
                                    <div class="flex gap-2 items-center justify-center">
                                        <a class="px-2 py-1 bg-green-600 rounded-lg" href="{{ route('events.update', $event->event_id) }}" class="">
                                            Edit
                                        </a>
                                        <a class="px-2 py-1 bg-red-600 rounded-lg" href="{{ route('events.destroy', $event->event_id) }}" class="">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <nav class="text-center mt-4">

                </nav>
            </div>
        </main>
    </section>
</x-layout>
