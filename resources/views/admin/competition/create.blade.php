<x-admin.layout>
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
        <h1 class="text-3xl font-semibold">Add Competition</h1>
        <form id="createPostForm" action="{{ route('competitions.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf

            <!-- competition Name -->
            <x-form.input label="Competition Name" id="competition_name" name="competition_name" type="text" required />

            <!-- competition Logo -->
            <x-form.file label="Competition Logo" id="competition_logo" name="competition_logo" type="file"
                accept="image/*" required />

            <!-- competition guidebook -->
            <div class="mb-4">
                <label for="competition_guide_book" class="block text-sm font-medium text-gray-700 mb-1">
                    Competition Guidebook   
                </label>
                <div class="flex items-center space-x-2">
                    <input type="file" id="competition_guide_book" name="competition_guide_book"
                        class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md
                        file:text-sm file:font-semibold
                        file:text-indigo-700
                        cursor-pointer hover:file:bg-indigo-100
                        file:border file:border-gray-300"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" />
                </div>
            </div>

            <!-- competition description -->
            <x-form.editor editorId="editor_competition_description" label="Competition Description"
                id="competition_description" name="competition_description" required />

            <!-- competition information -->
            <x-form.editor editorId="editor_competition_information" label="Competition Information"
                id="competition_information" name="competition_information" required />

            <!-- competition Status -->
            <x-form.select label="Competition Status" id="competition_status" name="competition_status">
                <option value="nonactive" {{ old('competition_status') == 'nonactive' ? 'selected' : '' }}>
                    Non-Active</option>
                <option value="active" {{ old('competition_status') == 'active' ? 'selected' : '' }}>
                    Active
                </option>
            </x-form.select>

            <!-- competition fee -->
            <x-form.input label="Competition Fee" id="competition_fee" name="competition_fee" type="number" required />

            <!-- competition type -->
            <x-form.select label="Competition Type" id="competition_type" name="competition_type">
                <option value="Non-E-Sports" {{ old('competition_type') == 'Non-E-Sports' ? 'selected' : '' }}>
                    Non-E-Sport</option>
                <option value="E-Sports" {{ old('competition_type') == 'E-Sport' ? 'selected' : '' }}>
                    E-Sport
                </option>
            </x-form.select>

            <!-- event id -->
            <x-form.select label="Event Name" id="event_id" name="event_id">
                @foreach ($events as $event)
                    <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                @endforeach
            </x-form.select>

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

        document.addEventListener("DOMContentLoaded", function() {
            const editorCompetitionDescription = createEditor('#editor_competition_description');
            const editorCompetitionInformation = createEditor('#editor_competition_information');

            const competitionDescriptionField = document.querySelector('#competition_description');
            const competitionInformationField = document.querySelector('#competition_information');

            if (competitionDescriptionField) {
                editorCompetitionDescription.insertText(competitionDescriptionField.value);
            }

            if (competitionInformationField) {
                editorCompetitionInformation.insertText(competitionInformationField.value);
            }

            document.querySelector('#createPostForm').addEventListener('submit', function(e) {
                e.preventDefault();
                document.querySelector('#competition_description').value = editorCompetitionDescription
                    .getMarkdown();
                document.querySelector('#competition_information').value = editorCompetitionInformation
                    .getMarkdown();
                e.target.submit();
            });
        })
    </script>
</x-admin.layout>
