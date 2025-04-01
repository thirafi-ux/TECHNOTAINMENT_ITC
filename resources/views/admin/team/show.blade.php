<x-admin.layout>
    <!-- Competition Info -->
    <div class="mb-6 bg-indigo-50 p-4 rounded-xl">
        <h2 class="text-xl font-semibold text-indigo-800">{{ $team->competition->competition_name }}</h2>
        <p class="text-indigo-600">{{ $team->team_name }}</p>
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
                            <x-button.action icon="components.icons.edit"
                                href="{{ route('members.edit', $member->member_team_id) }}"
                                class="bg-blue-50 text-blue-700 ring-blue-700/10 hover:bg-blue-100">
                                Edit
                            </x-button.action>
                            <form action="{{ route('members.destroy', $member->member_team_id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button.action as="button" type="submit" icon="components.icons.delete"
                                    onclick="event.preventDefault(); alertDeleteModal({{ $member->member_team_id }})"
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
</x-admin.layout>
