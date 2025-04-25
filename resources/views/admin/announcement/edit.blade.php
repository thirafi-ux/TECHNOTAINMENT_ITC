<x-admin.layout>
    <div class="w-full h-full bg-white shadow-lg rounded-3xl md:p-5">
        <h1 class="text-3xl font-semibold">Edit Announcement</h1>
        <form id="createEventForm" action="{{ route('announcements.update', $announcement->announcement_id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- announcement title -->
            <x-form.input label="announcement title" id="announcement_title" name="announcement_title" type="text"
                :default="$announcement->announcement_title" required />

            <!-- announcement photo -->
            <x-form.file label="announcement photo" id="announcement_photo" name="announcement_photo" type="file"
                accept="image/*" />

                @if ($announcement->announcement_photo)
                    <div class="mt-2 mb-3">
                        <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                        <img src="{{ Storage::url($announcement->announcement_photo) }}" class="h-32 w-auto object-contain rounded-md"
                            alt="{{ $announcement->announcement_title }} logo">
                    </div>
                @endif

            <!-- announcement description -->
            <x-form.editor editorId="editor_announcement_description" label="announcement description"
                id="announcement_description" name="announcement_description" :default="$announcement->announcement_description" />

            <!-- competition id -->
            <input type="hidden" name="competition_id" id="competition_id" value="{{ $announcement->competition_id }}">

            <!-- Submit Button -->
            <div class="flex justify-end">
                <a href="{{ route('announcements.show', $announcement->competition_id) }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Announcement
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editorAnnouncementDescription = createEditor('#editor_announcement_description');

            const announcementDescriptionField = document.querySelector('#announcement_description');

            editorAnnouncementDescription.insertText(announcementDescriptionField.value);
            console.log(announcementDescriptionField.value);

            document.querySelector('#createEventForm').addEventListener('submit', function(e) {
                e.preventDefault();
                announcementDescriptionField.value = editorAnnouncementDescription
                    .getMarkdown();
                e.target.submit();
            });
        });

        document.getElementById('announcement_photo').addEventListener('change', function(e) {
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
        })
    </script>
</x-admin.layout>
