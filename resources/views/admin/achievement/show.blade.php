<x-admin.layout header="Achievement Detail">
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">

        <!-- Add Achievement Button -->
        <div class="mb-6 flex justify-end">
            <button type="button" onclick="openAddModal()"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Achievement
            </button>
        </div>

        <!-- Achievements Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($competition->achievements as $achievement)
                <div
                    class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                    <!-- Achievement Image -->
                    <div class="w-full h-48 bg-gray-100 overflow-hidden">
                        <img src="{{ Storage::url($achievement->achievement_logo) }}"
                            alt="{{ $achievement->achievement_name }}" class="w-full h-full object-cover">
                    </div>

                    <!-- Achievement Content -->
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $achievement->achievement_name }}</h3>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-2 mt-2">
                            <button type="button" onclick="openEditModal({{ $achievement->achievement_id }})"
                                class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>

                            <form action="{{ route('achievements.destroy', $achievement->achievement_id) }}"
                                method="POST" class="inline-block"
                                onclick="event.preventDefault(); alertDeleteModal({{ $achievement->achievement_id }})">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No achievements yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new achievement.</p>
                    <div class="mt-6">
                        <button type="button" onclick="openAddModal()"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add Achievement
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination if needed -->
        @if (isset($achievements) && $achievements->hasPages())
            <div class="mt-6">
                {{ $achievements->links() }}
            </div>
        @endif
    </div>

    <!-- Add Achievement Modal -->
    <div id="addAchievementModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Add New Achievement</h3>
            </div>
            <form action="{{ route('achievements.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6">
                @csrf
                <input type="hidden" name="competition_id" value="{{ $competition->competition_id }}">

                <div class="mb-4">
                    <label for="achievement_name" class="block text-sm font-medium text-gray-700">Achievement
                        Name</label>
                    <input type="text" name="achievement_name" id="achievement_name"
                        class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                </div>

                <div class="mb-4">
                    <label for="achievement_logo" class="block text-sm font-medium text-gray-700">Achievement
                        Image</label>
                    <div class="mt-1 flex items-center">
                        <label
                            class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                            <span class="block px-4 py-2 border border-gray-300 rounded-md shadow-sm">Choose
                                file</span>
                            <input id="achievement_logo" name="achievement_logo" type="file" class="sr-only"
                                accept="image/*" required>
                        </label>
                        <span class="ml-3 text-sm text-gray-500" id="file-name-add">No file selected</span>
                    </div>
                    <div class="mt-2">
                        <img id="logo-preview-add" class="hidden h-32 w-auto object-contain border rounded-md"
                            alt="Image preview">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="achievement_price"
                        class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="achievement_price" id="achievement_price"
                        class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Achievement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Achievement Modal -->
    <div id="editAchievementModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Edit Achievement</h3>
            </div>
            <form id="editAchievementForm" action="" method="POST" enctype="multipart/form-data"
                class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="edit_achievement_name" class="block text-sm font-medium text-gray-700">Achievement
                        Name</label>
                    <input type="text" name="achievement_name" id="edit_achievement_name"
                        class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                </div>

                <div class="mb-4">
                    <label for="edit_achievement_logo" class="block text-sm font-medium text-gray-700">Achievement
                        Image</label>

                    <!-- Current Image Preview -->
                    <div class="mt-2 mb-3" id="current-logo-container">
                        <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                        <img id="current-logo" src="/placeholder.svg"
                            class="h-32 w-auto object-contain border rounded-md" alt="Current image">
                    </div>

                    <div class="mt-1 flex items-center">
                        <label
                            class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                            <span class="block px-4 py-2 border border-gray-300 rounded-md shadow-sm">Choose new
                                file</span>
                            <input id="edit_achievement_logo" name="achievement_logo" type="file" class="sr-only"
                                accept="image/*">
                        </label>
                        <span class="ml-3 text-sm text-gray-500" id="file-name-edit">No file selected</span>
                    </div>
                    <div class="mt-2">
                        <img id="logo-preview-edit" class="hidden h-32 w-auto object-contain border rounded-md"
                            alt="Image preview">
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Leave empty to keep the current image</p>
                </div>

                <div class="mb-4">
                    <label for="edit_achievement_price"
                        class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="achievement_price" id="edit_achievement_price"
                        class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update Achievement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Achievement Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Delete Achievement</h3>
            </div>
            <div id="deleteTimelineForm" class="p-6">
                <p class="text-gray-500">Are you sure you want to delete this achievement? This action cannot be undone.</p>
                <form id="deleteForm" class="flex justify-end space-x-3 mt-6" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Delete Achievement
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Add Achievement Modal Functions
        function openAddModal() {
            document.getElementById('addAchievementModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addAchievementModal').classList.add('hidden');
        }

        function alertDeleteModal(achievementId) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = "/achievements/" + achievementId;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Edit Achievement Modal Functions
        function openEditModal(achievementId) {
            // Fetch achievement data via AJAX
            fetch(`/achievements/${achievementId}/edit`)
                .then(response => response.json())
                .then(data => {
                    // Populate the form
                    document.getElementById('edit_achievement_name').value = data.achievement_name;
                    document.getElementById('edit_achievement_price').value = data.achievement_price;

                    // Set the current logo
                    document.getElementById('current-logo').src = `/storage/${data.achievement_logo}`;

                    // Set the form action URL
                    document.getElementById('editAchievementForm').action = `/achievements/${achievementId}`;

                    // Show the modal
                    document.getElementById('editAchievementModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching achievement data:', error);
                    alert('Failed to load achievement data. Please try again.');
                });
        }

        function closeEditModal() {
            document.getElementById('editAchievementModal').classList.add('hidden');
        }

        // Preview image before upload - Add form
        document.getElementById('achievement_logo').addEventListener('change', function(e) {
            const fileInput = e.target;
            const fileName = document.getElementById('file-name-add');
            const preview = document.getElementById('logo-preview-add');

            if (fileInput.files && fileInput.files[0]) {
                fileName.textContent = fileInput.files[0].name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                fileName.textContent = 'No file selected';
                preview.classList.add('hidden');
            }
        });

        // Preview image before upload - Edit form
        document.getElementById('edit_achievement_logo').addEventListener('change', function(e) {
            const fileInput = e.target;
            const fileName = document.getElementById('file-name-edit');
            const preview = document.getElementById('logo-preview-edit');

            if (fileInput.files && fileInput.files[0]) {
                fileName.textContent = fileInput.files[0].name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                fileName.textContent = 'No file selected';
                preview.classList.add('hidden');
            }
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addAchievementModal');
            const editModal = document.getElementById('editAchievementModal');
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
