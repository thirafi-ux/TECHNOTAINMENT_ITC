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
            <x-form.input label="Team Token" id="token" name="token" type="text" :default="$work->token" />
            @if(!$work->token)
                <a id="createTeamToken"
                    class="cursor-pointer text-sm bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2 pr-4 pl-2 rounded-lg shadow-sm transition-all duration-200 flex w-fit items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                            clip-rule="evenodd" />
                    </svg>
                    Create Token
                </a>
            @endif
            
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

            <!-- Work Created at -->
            <p class="text-sm font-medium text-gray-700">Created At</p>
            <span class="text-gray-400">{{ $work->created_at->format('d M Y') }}</span>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <a href="{{ route('works.index', ['status' => 'active']) }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Cancel
                </a>
                <button type="submit" id="submitButton" disabled
                    class="cursor-not-allowed inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update Event
                </button>
            </div>
        </form>
    </div>

    <script>
        const tokenInput = document.getElementById('token');
        if(tokenInput) {
            tokenInput.disabled = true;
        }
        const createTeamTokenButton = document.getElementById('createTeamToken');
        const submitButton = document.getElementById('submitButton');
        createTeamTokenButton.addEventListener('click', function() {
            tokenInput.value = generateUUID();
            submitButton.disabled = false;
            submitButton.classList.remove('cursor-not-allowed');
            submitButton.classList.add('hover:bg-indigo-700')
        });
        function generateUUID() {
            return ([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g, c =>
                (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
            );
        }
        // // Preview image before upload
        // document.getElementById('event_logo').addEventListener('change', function(e) {
        //     const fileInput = e.target;
        //     const fileName = document.getElementById('file-name');
        //     const preview = document.getElementById('logo-preview');

        //     if (fileInput.files && fileInput.files[0]) {
        //         fileName.textContent = fileInput.files[0].name;

        //         const reader = new FileReader();
        //         reader.onload = function(e) {
        //             preview.src = e.target.result;
        //             preview.classList.remove('hidden');
        //         }
        //         reader.readAsDataURL(fileInput.files[0]);
        //     } else {
        //         fileName.textContent = 'No file selected';
        //         preview.classList.add('hidden');
        //     }
        // });

        // document.addEventListener('DOMContentLoaded', function() {
        //     const editorEventDescription = createEditor('#editor_event_description');

        //     const eventDescriptionField = document.querySelector('#event_description');

        //     if (eventDescriptionField.value) {
        //         editorEventDescription.insertText(eventDescriptionField.value);
        //     }

        //     console.log(document.getElementById('event_about').value + 'p')

        //     document.querySelector('#createEventForm').addEventListener('submit', function(e) {
        //         e.preventDefault();
        //         eventDescriptionField.value = editorEventDescription
        //             .getMarkdown();
        //         e.target.submit();
        //     });
        // });
    </script>
</x-admin.layout>
