<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-neutral-100 md:rounded-tl-3xl p-5 flex flex-col">
            <x-admin.header header="Competition" />
            <div class="w-full bg-white shadow-lg rounded-3xl p-5">
                <div class="flex items-center justify-end mb-5">
                    <a href="{{ route('competitions.create') }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Create
                    </a>
                </div>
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
                                            <a href="{{ route('competitions.edit', $competition->slug) }}"
                                                class="inline-flex items-center rounded bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10 hover:bg-blue-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-4 h-4 mr-1">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('competitions.destroy', $competition->slug) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center rounded bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-700/10 hover:bg-red-100"
                                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-4 h-4 mr-1">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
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
