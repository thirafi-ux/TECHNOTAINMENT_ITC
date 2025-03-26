<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-neutral-100 rounded-tl-3xl p-5 flex flex-col">
            <x-admin.header header="Add Event" />
            <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
                <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Event Name -->
                    <div>
                        <label for="event_name" class="block text-sm font-medium text-gray-700">Event Name</label>
                        <input type="text" name="event_name" id="event_name" value="{{ old('event_name') }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('event_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Logo -->
                    <div>
                        <label for="event_logo" class="block text-sm font-medium text-gray-700">Event Logo</label>
                        <div class="mt-1 flex items-center">
                            <label
                                class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                <span class="block px-4 py-2 border border-gray-300 rounded-md shadow-sm">Choose
                                    file</span>
                                <input id="event_logo" name="event_logo" type="file" class="sr-only" accept="image/*"
                                    required>
                            </label>
                            <span class="ml-3 text-sm text-gray-500" id="file-name">No file selected</span>
                        </div>
                        <div class="mt-2">
                            <img id="logo-preview" class="hidden h-32 w-auto object-contain border rounded-md"
                                alt="Logo preview">
                        </div>
                        @error('event_logo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event About -->
                    <div>
                        <label for="event_about" class="block text-sm font-medium text-gray-700">Event About</label>
                        <input type="text" name="event_about" id="event_about" value="{{ old('event_about') }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('event_about')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Description -->
                    <div>
                        <label for="event_description" class="block text-sm font-medium text-gray-700">Event
                            Description</label>
                        <textarea name="event_description" id="event_description" rows="4"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>{{ old('event_description') }}</textarea>
                        @error('event_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Year -->
                    <div>
                        <label for="event_year" class="block text-sm font-medium text-gray-700">Event Year</label>
                        <input type="text" name="event_year" id="event_year" value="{{ old('event_year') }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('event_year')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Status -->
                    <div>
                        <label for="event_status" class="block text-sm font-medium text-gray-700">Event Status</label>
                        <select name="event_status" id="event_status"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="nonactive" {{ old('event_status') == 'nonactive' ? 'selected' : '' }}>
                                Non-Active</option>
                            <option value="active" {{ old('event_status') == 'active' ? 'selected' : '' }}>Active
                            </option>
                        </select>
                        @error('event_status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <a href="{{ route('events.index') }}"
                            class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Event
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </section>

    <script>
        // Preview image before upload
        document.getElementById('event_logo').addEventListener('change', function(e) {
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
</x-layout>
