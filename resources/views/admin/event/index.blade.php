<x-admin.layout header="Events">
    <div class="flex items-center justify-end mb-5">
        <a href="{{ route('events.create') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Create
        </a>
    </div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">EVENT LOGO</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">EVENT NAME</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">EVENT YEAR</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">EVENT STATUS</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                @forelse($events as $event)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="font-medium text-gray-900">{{ $event->event_id }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <img class="h-28" src="{{ Storage::url($event->event_logo) }}" alt="logo">
                        </td>
                        <td class="px-6 py-4">{{ $event->event_name }}</td>
                        <td class="px-6 py-4">{{ $event->event_year }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center gap-1 rounded-full {{ $event->event_status === 'active' ? 'bg-green-50' : 'bg-red-50' }} px-2 py-1 text-xs font-semibold {{ $event->event_status === 'active' ? 'text-green-600' : 'text-red-600' }}">
                                <span
                                    class="h-1.5 w-1.5 rounded-full {{ $event->event_status === 'active' ? 'bg-green-600' : 'bg-red-600' }}">

                                </span>
                                {{ ucfirst($event->event_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <x-button.action icon="components.icons.edit"
                                    href="{{ route('events.edit', $event->event_id) }}"
                                    class="bg-blue-50 text-blue-700 ring-blue-700/10 hover:bg-blue-100">
                                    Edit
                                </x-button.action>
                                <form action="{{ route('events.destroy', $event->event_id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button.action as="button" type="submit" icon="components.icons.delete"
                                        class="bg-red-50 text-red-700 ring-red-700/10 hover:bg-red-100">
                                        Delete
                                    </x-button.action>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No events found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $events->links() }}
    </div>

    <!-- Delete Event Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Delete Event</h3>
            </div>
            <div id="editTimelineForm" class="p-6">
                <p class="text-gray-500">Are you sure you want to delete this event? This action cannot be undone.</p>
                <form id="deleteForm" class="flex justify-end space-x-3 mt-6" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit" onclick="document.getElementById('deleteEventData').submit()"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Delete Event
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Delete Event Modal Functions
        function alertDeleteModal(eventId) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = "/events/" + eventId;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const deleteModal = document.getElementById('deleteModal');
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        }
    </script>
</x-admin.layout>
