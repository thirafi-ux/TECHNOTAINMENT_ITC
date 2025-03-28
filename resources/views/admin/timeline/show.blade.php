<x-admin.layout header="Timeline Detail">
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">

        <!-- Competition Info -->
        <div class="mb-6 bg-indigo-50 p-4 rounded-xl">
            <h2 class="text-xl font-semibold text-indigo-800">{{ $competition->competition_name }}</h2>
            <p class="text-indigo-600">{{ $competition->competition_description }}</p>
        </div>

        <!-- Add Timeline Button -->
        <div class="mb-6 flex justify-end">
            <button type="button"
                   onclick="openAddModal()"
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Timeline
            </button>
        </div>

        <!-- Timeline Display -->
        <div class="relative">
            <!-- Vertical Line -->
            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-indigo-200"></div>

            @forelse($competition->timelines as $timeline)
                <div class="relative pl-20 pb-8">
                    <!-- Timeline Dot -->
                    <div class="absolute left-[2.1rem] top-14 w-5 h-5 rounded-full bg-indigo-600 transform -translate-x-1/2 border-4 border-indigo-100"></div>

                    <!-- Timeline Content -->
                    <div class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex items-start space-x-4">

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $timeline->timeline_name }}</h3>
                                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($timeline->timeline)->format('F d, Y') }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button type="button"
                                        onclick="openEditModal({{ $timeline->timeline_id }})"
                                        class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span class="ml-1">Edit</span>
                                </button>

                                <form action="{{ route('timelines.destroy', $timeline->timeline_id) }}"
                                      method="POST"
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="event.preventDefault(); alertDeleteModal({{ $timeline->timeline_id }})"
                                            class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span class="ml-1">Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="mt-3 text-gray-700">
                            <p>{{ $timeline->timeline_description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No timelines yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new timeline.</p>
                    <div class="mt-6">
                        <button type="button"
                                onclick="openAddModal()"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add Timeline
                        </button>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Add Timeline Modal -->
    <div id="addTimelineModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Add New Timeline</h3>
            </div>
            <form action="{{ route('timelines.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="competition_id" value="{{ $competition->competition_id }}">

                <div class="mb-4">
                    <label for="timeline_name" class="block text-sm font-medium text-gray-700">Timeline Name</label>
                    <input type="text" name="timeline_name" id="timeline_name"
                           class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="timeline" class="block text-sm font-medium text-gray-700">Timeline Date</label>
                    <input type="date" name="timeline" id="timeline"
                           class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="timeline_description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="timeline_description" id="timeline_description" rows="3"
                              class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              required></textarea>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button"
                            onclick="closeAddModal()"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Timeline
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Timeline Modal -->
    <div id="editTimelineModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Edit Timeline</h3>
            </div>
            <form id="editTimelineForm" action="" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="edit_timeline_name" class="block text-sm font-medium text-gray-700">Timeline Name</label>
                    <input type="text" name="timeline_name" id="edit_timeline_name"
                           class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="edit_timeline" class="block text-sm font-medium text-gray-700">Timeline Date</label>
                    <input type="date" name="timeline" id="edit_timeline"
                           class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="edit_timeline_description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="timeline_description" id="edit_timeline_description" rows="3"
                              class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              required></textarea>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update Timeline
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Timeline Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Delete Timeline</h3>
            </div>
            <div id="deleteTimelineForm" class="p-6">
                <p class="text-gray-500">Are you sure you want to delete this timeline? This action cannot be undone.</p>
                <form id="deleteForm" class="flex justify-end space-x-3 mt-6" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            onclick="closeDeleteModal()"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancel
                    </button>
                    <button type="submit"
                            onclick="document.getElementById('deleteEventData').submit()"
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Delete Timeline
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Add Timeline Modal Functions
        function openAddModal() {
            document.getElementById('addTimelineModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addTimelineModal').classList.add('hidden');
        }

        function alertDeleteModal(timelineId) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = "/timelines/" + timelineId;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Edit Timeline Modal Functions
        function openEditModal(timelineId) {
            // Fetch timeline data via AJAX
            fetch(`/timelines/${timelineId}/edit`)
                .then(response => response.json())
                .then(data => {
                    // Populate the form
                    document.getElementById('edit_timeline_name').value = data.timeline_name;
                    document.getElementById('edit_timeline').value = data.timeline;
                    document.getElementById('edit_timeline_description').value = data.timeline_description;

                    // Set the form action URL
                    document.getElementById('editTimelineForm').action = `/timelines/${timelineId}`;

                    // Show the modal
                    document.getElementById('editTimelineModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching timeline data:', error);
                    alert('Failed to load timeline data. Please try again.');
                });
        }

        function closeEditModal() {
            document.getElementById('editTimelineModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addTimelineModal');
            const editModal = document.getElementById('editTimelineModal');
            const deleteModal = document.getElementById('deleteModal');

            if (event.target === addModal) {
                closeAddModal();
            }

            if (event.target === editModal) {
                closeEditModal();
            }

            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        }
    </script>
</x-admin.layout>
