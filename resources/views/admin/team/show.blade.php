<x-admin.layout>
    <!-- Competition Info -->
    <div class="mb-6 bg-indigo-50 p-4 rounded-xl">
        <div>
            <h2 class="text-xl font-semibold text-indigo-800">{{ $team->competition->competition_name }}</h2>
            <p class="text-indigo-600">{{ $team->team_name }}</p>
        </div>
        <div class="flex items-center justify-end mb-5">
            <a href="/members/create?id={{ $team->team_id }}"
            class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2 pr-4 pl-2 rounded-lg shadow-sm transition-all duration-200 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                    clip-rule="evenodd" />
            </svg>
            Create
        </a>
        </div>
    </div>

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
                            <div class="font-medium text-gray-900">{{ $member->member_team_id }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $member->member_team_name }}</td>
                    <td class="px-6 py-4">{{ $member->member_team_identity }}</td>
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
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- edit modal -->
    <div id="editModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-indigo-600">
                <h3 class="text-lg font-medium text-white">Edit Member Team</h3>
            </div>
            <form id="editModalMember" action="" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- member name -->
                <x-form.input class="mb-4" label="Member Name" id="edit_member_name" name="member_name" type="text"
                    required />

                <!-- member identity -->
                <x-form.textarea class="mb-4" label="Member Identity" id="edit_member_identity" name="member_identity"
                    required />

                <!-- member role  -->
                <x-form.select label="Member Role" id="member_team_role" name="member_team_role" required>
                    <option value="Leader">Leader</option>
                    <option value="Member">Member</option>
                    <option value="backup">Backup</option>
                </x-form.select>

                <!-- Submit button -->
                <x-form.submit as="button" onclick="closeEditModal()" class="flex justify-end space-x-3 mt-6">
                    Update Member
                </x-form.submit>
            </form>
        </div>
    </div>

    <!-- delete modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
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

                    document.getElementById('edit_member_name').value = data.member_name;
                    document.getElementById('edit_member_identity').value = data.member_identity;
                    document.getElementById('member_team_role').value = data.member_team_role;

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
