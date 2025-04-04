<x-admin.layout header="Timeline">
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">COMPETITION LOGO</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">COMPETITION NAME</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">COMPETITION TYPE</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">COMPETITION STATUS</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                @forelse($competitions as $competition)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="font-medium text-gray-900">{{ $competition->competition_id }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <img class="h-28 w-28 md:w-fit object-cover md:object-contain" src="{{ Storage::url($competition->competition_logo) }}"
                                alt="logo">
                        </td>
                        <td class="px-6 py-4">{{ $competition->competition_name }}</td>
                        <td class="px-6 py-4">{{ $competition->competition_type }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center gap-1 rounded-full {{ $competition->competition_status === 'active' ? 'bg-green-50' : 'bg-red-50' }} px-2 py-1 text-xs font-semibold {{ $competition->competition_status === 'active' ? 'text-green-600' : 'text-red-600' }}">
                                <span
                                    class="h-1.5 w-1.5 rounded-full {{ $competition->competition_status === 'active' ? 'bg-green-600' : 'bg-red-600' }}">

                                </span>
                                {{ ucfirst($competition->competition_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <x-button.action icon="components.icons.info"
                                    href="{{ route('timelines.show', $competition->competition_id) }}"
                                    class="bg-blue-50 text-blue-700 ring-blue-700/10 hover:bg-blue-100">
                                    Details
                                </x-button.action>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No competitions found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $competitions->links() }}
    </div>
</x-admin.layout>
