<x-layout>
    <section class="flex bg-neutral-100">
        <x-admin.sidebar />
        <main class="w-full h-screen bg-neutral-100 rounded-tl-3xl p-5">
            <x-admin.header header="Timeline" />
            <div class="w-full bg-white shadow-lg rounded-3xl p-5">
                <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
                    <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                                <th scope="col" class="px-6 py-4 font-medium text-gray-900">LOGO</th>
                                <th scope="col" class="px-6 py-4 font-medium text-gray-900">NAME</th>
                                <th scope="col" class="px-6 py-4 font-medium text-gray-900">SLUG</th>
                                <th scope="col" class="px-6 py-4 font-medium text-gray-900">STATUS</th>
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
                                        <img class="h-10 w-10 rounded-full" src="{{ $competition->logo }}"
                                            alt="logo">
                                    </td>
                                    <td class="px-6 py-4">{{ $competition->competition_name }}</td>
                                    <td class="px-6 py-4">{{ $competition->slug }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full bg-{{ $competition->status === 'active' ? 'green' : 'red' }}-50 px-2 py-1 text-xs font-semibold text-{{ $competition->status === 'active' ? 'green' : 'red' }}-600">
                                            <span
                                                class="h-1.5 w-1.5 rounded-full bg-{{ $competition->status === 'active' ? 'green' : 'red' }}-600"></span>
                                            {{ ucfirst($competition->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                                href="{{ route('achievements.show', $competition->competition_id) }}">
                                                detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No competitions found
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
            </div>
        </main>
    </section>
</x-layout>
