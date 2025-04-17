
<x-admin.layout>
    {{-- <!-- Competition Info -->
    <div class="mb-6 bg-indigo-50 p-4 rounded-xl">
        <h2 class="text-xl font-semibold text-indigo-800">{{ $team->competition->competition_name }}</h2>
        <p class="text-indigo-600">{{ $team->team_name }}</p>
    </div> --}}

    <!-- Add Member Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Member</h3>

        <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Hidden team_id field -->
            <input type="hidden" name="team_id" value="{{ $team->team_id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Member Name -->
                <div>
                    <x-form.input label="Member Name" name="member_team_name" type="text" required />
                </div>

                <!-- Member Role -->
                <div>
                    <x-form.select label="Member Role" name="member_team_role" required>
                        <option value="Leader">Leader</option>
                        <option value="Member">Member</option>
                        <option value="backup">Backup</option>
                    </x-form.select>
                </div>
            </div>

            <!-- Member Identity (File Upload) -->
            <div class="mt-4">
                <label for="member_team_identity" class="block text-sm font-medium text-gray-700 mb-1">
                    Member Identity Document
                </label>
                <div class="flex items-center space-x-2">
                    <input type="file" id="member_team_identity" name="member_team_identity"
                        class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-indigo-50 file:text-indigo-700
                        hover:file:bg-indigo-100"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" required />
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    Accepted formats: PDF, DOC, DOCX, PPT, PPTX, JPG, JPEG, PNG (Max 5MB)
                </p>
                @error('member_identity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <a href="{{ route('teams.show', $team->team_id) }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Member
                </button>
            </div>
        </form>
    </div>

    <!-- Members Table -->
    <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                <th scope="col" class="px-6 py-4 font-medium text-gray-900">MEMBER NAME</th>
                <th scope="col" class="px-6 py-4 font-medium text-gray-900">MEMBER IDENTITY</th>
                <th scope="col" class="px-6 py-4 font-medium text-gray-900">MEMBER ROLE</th>
                <th scope="col" class="px-6 py-4 font-medium text-gray-900">ACTIONS</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 border-t border-gray-100">
            @forelse($team->members as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="font-medium text-gray-900">{{ $member->member_team_id }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $member->member_team_name }}</td>
                    <td class="px-6 py-4">
                        @if ($member->member_team_identity)
                            <a href="{{ Storage::url($member->member_team_identity) }}" target="_blank"
                                class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                View Document
                            </a>
                        @else
                            <span class="text-gray-400">No document</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $member->member_team_role }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <x-button.action as="button" type="button"
                                onclick="openEditModal({{ $member->member_team_id }})" icon="components.icons.edit"
                                class="bg-blue-50 text-blue-700 ring-blue-700/10 hover:bg-blue-100">
                                Edit
                            </x-button.action>
                            <form id="deleteForm{{ $member->member_team_id }}"
                                action="{{ route('members.destroy', $member->member_team_id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button.action as="button" type="button" icon="components.icons.delete"
                                    onclick="alertDeleteModal({{ $member->member_team_id }})"
                                    class="bg-red-50 text-red-700 ring-red-700/10 hover:bg-red-100">
                                    Delete
                                </x-button.action>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No members found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Edit Member Team</h3>
            </div>
            <form id="editModalMember" action="" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <!-- Member Name -->
                <x-form.input class="mb-4" label="Member Name" id="edit_member_name" name="member_team_name" type="text"
                    required />

                <!-- Member Identity (File Upload) -->
                <div class="mb-4">
                    <label for="edit_member_identity" class="block text-sm font-medium text-gray-700 mb-1">
                        Member Identity Document
                    </label>
                    <div class="flex items-center space-x-2">
                        <input type="file" id="edit_member_identity" name="member_team_identity"
                            class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100"
                            accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" />
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Leave empty to keep current document. Accepted formats: PDF, DOC, DOCX, PPT, PPTX, JPG, JPEG,
                        PNG (Max 5MB)
                    </p>
                    <div id="current_document_container" class="mt-2 hidden">
                        <p class="text-sm text-gray-600">Current document:</p>
                        <a id="current_document_link" href="#" target="_blank"
                            class="text-indigo-600 hover:text-indigo-900 text-sm flex items-center mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span id="current_document_name">View Document</span>
                        </a>
                    </div>
                </div>

                <!-- Member Role -->
                <x-form.select label="Member Role" id="member_team_role" name="member_team_role" required>
                    <option value="Leader">Leader</option>
                    <option value="Member">Member</option>
                    <option value="Backup">Backup</option>
                </x-form.select>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        Cancel
                    </button>
                    <x-form.submit>
                        Update Member
                    </x-form.submit>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Delete Member</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-500">Are you sure you want to delete this member? This action cannot be undone.</p>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="button" onclick="submitDeleteForm()"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Delete Member
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentMemberId = null;

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        function alertDeleteModal(memberId) {
            currentMemberId = memberId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function submitDeleteForm() {
            if (currentMemberId) {
                document.getElementById(`deleteForm${currentMemberId}`).submit();
            }
        }

        function openEditModal(memberId) {
            fetch(`/members/${memberId}/edit`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received data:', data); // Debug log

                    document.getElementById('edit_member_name').value = data.member_team_name;
                    document.getElementById('member_team_role').value = data.member_team_role;

                    // Handle document display
                    const documentContainer = document.getElementById('current_document_container');
                    const documentLink = document.getElementById('current_document_link');
                    const documentName = document.getElementById('current_document_name');

                    if (data.document_url) {
                        documentContainer.classList.remove('hidden');
                        documentLink.href = data.document_url;

                        // Extract filename from path
                        const filename = data.member_identity.split('/').pop();
                        documentName.textContent = filename || 'View Document';
                    } else {
                        documentContainer.classList.add('hidden');
                    }

                    document.getElementById('editModalMember').action = `/members/${memberId}`;
                    document.getElementById('editModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching member data:', error);
                    alert('Failed to load member data. Please try again.');
                });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const editModal = document.getElementById('editModal');
            const deleteModal = document.getElementById('deleteModal');

            if (event.target === deleteModal) {
                closeDeleteModal();
            }

            if (event.target === editModal) {
                closeEditModal();
            }
        }
    </script>
</x-admin.layout>
