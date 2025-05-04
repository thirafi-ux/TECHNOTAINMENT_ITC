<x-admin.layout>
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
        <h1 class="text-3xl font-semibold">Detail {{ $work->work_title }}</h1>
        <form id="createEventForm" action="{{ route('works.update', $work->work_id) }}" method="POST"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Work Title -->
            <x-form.input label="Work Title" id="work_title" name="work_title" type="text" disabled :default="$work->work_title" />
            
            <!-- Team Token -->
            <x-form.input label="Team Token" id="token" name="token" type="text" :default="$work->team->team_token" disabled />
            
            <!-- Work -->
            <p class="text-sm font-medium text-gray-700">Work</p>
            @if ($work->work)
                <a href="{{ Storage::url($work->work) }}" target="_blank"
                    class="text-indigo-600 hover:text-indigo-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    View Work
                </a>
            @else
                <span class="text-gray-400">No document</span>
            @endif

            @if($work->team->competition->slug == '7lTI2n5EDK')
            <!-- Work Abstract -->
            <p class="text-sm font-medium text-gray-700">Work Abstract</p>
            @if ($work->work_abstract)
                <a href="{{ Storage::url($work->work_abstract) }}" target="_blank"
                    class="text-indigo-600 hover:text-indigo-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    View Abstract
                </a>
            @else
                <span class="text-gray-400">No Abstract</span>
            @endif

            <!-- Work Proposal -->
            <p class="text-sm font-medium text-gray-700">Work Proposal</p>
            @if ($work->work_proposal)
                <a href="{{ Storage::url($work->work_proposal) }}" target="_blank"
                    class="text-indigo-600 hover:text-indigo-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    View Proposal
                </a>
            @else
                <span class="text-gray-400">No Proposal</span>
            @endif

            <!-- Work PPT -->
            <p class="text-sm font-medium text-gray-700">Work PPT</p>
            @if ($work->work_ppt)
                <a href="{{ Storage::url($work->work_ppt) }}" target="_blank"
                    class="text-indigo-600 hover:text-indigo-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    View PPT
                </a>
            @else
                <span class="text-gray-400">No PPT</span>
            @endif
            @endif

            <!-- Work Created at -->
            <p class="text-sm font-medium text-gray-700">Created At</p>
            <span class="text-gray-400">{{ $work->created_at->format('d M Y') }}</span>

            <div class="mb-6 flex justify-end">
                <a href="{{ route('works.index', ['status' => 'active']) }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Back
                </a>
            </div>
        </form>
    </div>
</x-admin.layout>
