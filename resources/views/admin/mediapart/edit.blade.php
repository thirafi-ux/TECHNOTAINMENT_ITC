<x-admin.layout header="Add Media Partner">
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
        <form action="{{ route('media-partners.update', $media_partner->media_partner_id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Media Partner Name -->
            <div>
                <label for="media_partner_name" class="block text-sm font-medium text-gray-700">Media Partner Name</label>
                <input type="text" name="media_partner_name" id="media_partner_name" value="{{ $media_partner->media_partner_name }}"
                    class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
                @error('media_partner_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Media Partner Logo -->
            <div>
                <label for="media_partner_logo" class="block text-sm font-medium text-gray-700">Media Partner Logo</label>

                <!-- Current Image Preview -->
                @if ($media_partner->media_partner_logo)
                    <div class="mt-2 mb-3">
                        <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                        <img src="{{ Storage::url($media_partner->media_partner_logo) }}"
                            class="h-32 w-auto object-contain border rounded-md" alt="{{ $media_partner->media_partner_logo }} logo">
                    </div>
                @endif

                <div class="mt-1 flex items-center">
                    <label
                        class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                        <span class="block px-4 py-2 border border-gray-300 rounded-md shadow-sm">Choose
                            file</span>
                        <input id="media_partner_logo" name="media_partner_logo" type="file" class="sr-only"
                            accept="image/*" >
                    </label>
                    <span class="ml-3 text-sm text-gray-500" id="file-name">No file selected</span>
                </div>
                <div class="mt-2">
                    <img id="logo-preview" class="hidden h-32 w-auto object-contain border rounded-md"
                        alt="Logo preview">
                </div>
                @error('media_partner_logo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- competition description -->
            <div>
                <label for="event_id" class="block text-sm font-medium text-gray-700">Event</label>
                <select name="event_id" id="event_id" class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @forelse($events as $event)
                        <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                    @empty
                        <option value="">No events found</option>
                    @endforelse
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
                    Save Media Partner
                </button>
            </div>
        </form>
    </div>
    <script>
        // Preview image before upload
        document.getElementById('media_partner_logo').addEventListener('change', function(e) {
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
