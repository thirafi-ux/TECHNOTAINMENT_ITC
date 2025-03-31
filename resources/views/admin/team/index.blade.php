<x-admin.layout header="Teams">
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">COMPETITION NAME</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">TEAM LOGO</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">TEAM NAME</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">TEAM EMAIL</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">TEAM CONTACT</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                @forelse($teams as $team)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="font-medium text-gray-900">{{ $team->team_id }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $team->competition->competition_name }}</td>
                        <td class="px-6 py-4">
                            <img class="h-28" src="{{ Storage::url($team->team_logo) }}" alt="logo">
                        </td>
                        <td class="px-6 py-4">{{ $team->team_name }}</td>
                        <td class="px-6 py-4">{{ $team->team_email }}</td>
                        <td class="px-6 py-4">{{ $team->team_contact }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <x-button.action icon="components.icons.info"
                                    href="{{ route('teams.show', $team->team_id) }}"
                                    class="bg-blue-50 text-blue-700 ring-blue-700/10 hover:bg-blue-100">
                                    Details
                                </x-button.action>
                                <x-button.action icon="components.icons.edit"
                                    href="{{ route('teams.edit', $team->team_id) }}"
                                    class="bg-indigo-50 text-indigo-700 ring-indigo-700/10 hover:bg-indigo-100">
                                    Edit
                                </x-button.action>
                                <form action="{{ route('teams.destroy', $team->team_id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this team?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button.action as="button" type="submit" icon="components.icons.delete"
                                        class="bg-red-50 text-red-700 ring-red-700/10 hover:bg-red-100 p-3">
                                        Delete
                                    </x-button.action>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No teams found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $teams->links() }}
    </div>
</x-admin.layout>
