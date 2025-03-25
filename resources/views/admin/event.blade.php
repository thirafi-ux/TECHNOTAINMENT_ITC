<x-layout>
    <section class="flex bg-neutral-700">
        <x-admin.sidebar />
        <main class="w-full h-screen bg-neutral-800 rounded-tl-3xl p-10 flex flex-col gap-5">
            <div class="w-full h-20 bg-neutral-700 p-5 rounded-3xl flex items-center justify-between">
                <h1 class="text-white text-3xl">Event</h1>
                <div class="w-10 h-10 rounded-full bg-white"></div>
            </div>
            <div class="w-full h-full bg-neutral-700 rounded-3xl p-5">
                <table class="w-full">
                    <thead>
                        <tr class="bg-neutral-800 h-12 rounded-lg overflow-hidden">
                            <th class="text-white border border-neutral-700">NO</th>
                            <th class="text-white border border-neutral-700">LOGO</th>
                            <th class="text-white border border-neutral-700">NAME</th>
                            <th class="text-white border border-neutral-700">YEAR</th>
                            <th class="text-white border border-neutral-700">STATUS</th>
                            <th class="text-white border border-neutral-700">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr class="text-center h-12">
                                <td class="text-white bg-neutral-600">{{ $event->event_id }}</td>
                                <td class="text-white bg-neutral-600">
                                    <img src="{{ $event->logo }}" alt="logo" class="w-10 h-10">
                                </td>
                                <td class="text-white bg-neutral-600">
                                    {{ $event->event_name }}
                                </td>
                                <td class="text-white bg-neutral-600">
                                    {{ $event->event_year }}
                                </td>
                                <td class="text-white bg-neutral-600">
                                    {{ $event->event_status }}
                                </td>
                                <td class="text-white bg-neutral-600">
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
