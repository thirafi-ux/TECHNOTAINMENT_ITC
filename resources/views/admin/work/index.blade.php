<x-admin.layout header="Works">
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
            <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">NO.</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">TEAM NAME</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">ABSTRACT</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">PROPOSAL</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">PPT</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900">ACTION</th>
                        <th scope="col" class="px-6 py-4 font-medium text-gray-900"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @php
                        $no = 1;
                    @endphp
                    @forelse ($works as $work)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $no }}</td>
                            @php
                                $no++;
                            @endphp
                            <td class="px-6 py-4">{{ $work->team->team_name }}</td>
                            <td class="px-6 py-4">
                                @if ($work->work_abstract)
                                    <a href="{{ Storage::url($work->work_abstract) }}" target="_blank"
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
                            <td class="px-6 py-4">
                                @if ($work->work_proposal)
                                    <a href="{{ Storage::url($work->work_proposal) }}" target="_blank"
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
                            <td class="px-6 py-4">
                                @if ($work->work_ppt)
                                    <a href="{{ Storage::url($work->work_ppt) }}" target="_blank"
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
                            <td class="px-6 py-4">
                                <form action="{{ route('works.destroy', $work->work_id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button.action as="button" type="submit" icon="components.icons.delete"
                                        onclick="event.preventDefault(); alertDeleteModal({{ $work->work_id }});"
                                        class="bg-red-50 text-red-700 ring-red-700/10 hover:bg-red-100">
                                        Delete
                                    </x-button.action>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No work found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

        <!-- Delete Event Modal -->
        <div id="deleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 overflow-hidden">
                <div class="px-6 py-4 bg-indigo-600">
                    <h3 class="text-lg font-medium text-white">Delete Work</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-500">Are you sure you want to delete this work? This action cannot be undone.</p>
                    <!-- Submit button -->
                    <x-form.submit as="button" onclick="closeDeleteModal()" mode="delete" formId="deleteForm"
                        class="flex justify-end space-x-3 mt-6">
                        Delete Work
                    </x-form.submit>
                </div>
            </div>
        </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $works->links() }}
    </div>

    <script>
        // Delete Event Modal Functions
        function alertDeleteModal(workId) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = "/works/" + workId;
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
