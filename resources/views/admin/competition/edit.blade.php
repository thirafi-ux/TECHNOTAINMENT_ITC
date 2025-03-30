<x-admin.layout header="Add Competition">
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
        <form action="{{ route('competitions.update', $competition->competition_id) }}" method="POST"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- competition Name -->
            <div>
                <label for="competition_name" class="block text-sm font-medium text-gray-700">Competition Name</label>
                <input type="text" name="competition_name" id="competition_name"
                    value="{{ old('competition_name', $competition->competition_name) }}"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
                @error('competition_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image Preview -->
            @if ($competition->competition_logo)
                <div class="mt-2 mb-3">
                    <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                    <img src="{{ Storage::url($competition->competition_logo) }}"
                        class="h-32 w-auto object-contain rounded-md"
                        alt="{{ $competition->competition_name }} logo">
                </div>
            @endif

            <!-- competition Logo -->
            <div>
                <label for="competition_logo" class="block text-sm font-medium text-gray-700">Competition Logo</label>
                <div class="mt-1 flex items-center">
                    <label
                        class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                        <span class="block px-4 py-2 border border-gray-300 rounded-md shadow-sm">Choose
                            file</span>
                        <input id="competition_logo" name="competition_logo" type="file" class="sr-only"
                            accept="image/*">
                    </label>
                    <span class="ml-3 text-sm text-gray-500" id="file-name">No file selected</span>
                </div>
                <div class="mt-2">
                    <img id="logo-preview" class="hidden h-32 w-auto object-contain border rounded-md"
                        alt="Logo preview">
                </div>
                @error('competition_logo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- competition description -->
            <div>
                <label for="competition_description" class="block text-sm font-medium text-gray-700">Competition
                    Description</label>
                <input type="text" name="competition_description" id="competition_description"
                    value="{{ old('competition_description', $competition->competition_description) }}"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
                @error('competition_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- competition information -->
            <div>
                <label for="competition_information" class="block text-sm font-medium text-gray-700">Competition
                    Information</label>
                <textarea name="competition_information" id="competition_information" rows="4"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>{{ old('competition_information', $competition->competition_information) }}</textarea>
                @error('competition_information')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- competition Status -->
            <div>
                <label for="competition_status" class="block text-sm font-medium text-gray-700">Competition
                    Status</label>
                <select name="competition_status" id="competition_status"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="nonactive"
                        {{ old('competition_status', $competition->competition_status) == 'nonactive' ? 'selected' : '' }}>
                        Non-Active</option>
                    <option value="active"
                        {{ old('competition_status', $competition->competition_status) == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                </select>
                @error('competition_status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- competition type -->
            <div>
                <label for="competition_type" class="block text-sm font-medium text-gray-700">Competition Type</label>
                <select name="competition_type" id="competition_type"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="Non-E-Sports" {{ old('competition_type', $competition->competition_type) == 'E-Sport' ? 'selected' : '' }}>
                        Non-E-Sport</option>
                    <option value="E-Sports" {{ old('competition_type', $competition->competition_type) == 'E-Sport' ? 'selected' : '' }}>E-Sport
                    </option>
                </select>
                @error('competition_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- event id -->
            <div>
                <label for="event_id" class="block text-sm font-medium text-gray-700">Event Name</label>
                <select name="event_id" id="event_id"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($events as $event)
                        <option :selected="old('event_id', $competition->event_id) == $event->event_id" value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                    @endforeach
                </select>
                @error('event_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <a href="{{ route('competitions.index') }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Competition
                </button>
            </div>
        </form>
    </div>

    <script>
        // Preview image before upload
        document.getElementById('competition_logo').addEventListener('change', function(e) {
            const fileInput = e.target;
            const fileName = document.getElementById('file-name');
            const preview = document.getElementById('logo-preview');

            if (fileInput.files && fileInput.files[0]) {
                fileName.textContent = fileInput.files[0].name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                fileName.textContent = 'No file selected';
                preview.classList.add('hidden');
            }
        });
    </script>
</x-admin.layout>
