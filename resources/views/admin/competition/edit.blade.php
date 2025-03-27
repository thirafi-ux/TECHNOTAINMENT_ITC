<x-admin.layout header="Edit Competition">
    <div class="overflow-x-auto rounded-lg p-5 border border-gray-200 shadow-md">
        <form action="{{ route('competitions.update', $competition->slug) }}" method="POST">
            @method('PATCH')
            @csrf
            <div class="mb-5">
                <h1 class="text-xl font-bold">Edit Competition</h1>
            </div>
            <div class="mb-5">
                <label class="block mb-3 font-semibold" for="competition_status">Competition Status</label>
                <select class="block border w-full p-2 rounded-md cursor-pointer" name="competition_status"
                    id="competition_status">
                    <option value="{{ $competition->competition_status }}"
                        {{ $competition->competition_status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="nonactive" {{ $competition->competition_status == 'nonactive' ? 'selected' : '' }}>
                        Nonactive</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="block mb-3 font-semibold" for="competition_type">Competition Type</label>
                <input class="block border w-full p-2 rounded-md" type="text" name="competition_type"
                    id="competition_type" value="{{ $competition->competition_type }}">
            </div>
            <div class="mb-5">
                <label class="block mb-3 font-semibold" for="competition_name">Competition Name</label>
                <input class="block border w-full p-2 rounded-md" type="text" name="competition_name"
                    id="competition_name" value="{{ $competition->competition_name }}">
            </div>
            <div class="mb-5">
                <label class="block mb-3 font-semibold" for="competition_description">Competition Description</label>
                <textarea class="block border w-full p-2 rounded-md" type="text" name="competition_description"
                    id="competition_description">{{ $competition->competition_description }}</textarea>
            </div>
            <div class="mb-5">
                <label class="block mb-3 font-semibold" for="competition_information">Competition Information</label>
                <textarea class="block border w-full p-2 rounded-md" type="text" name="competition_information"
                    id="competition_information">{{ $competition->competition_information }}</textarea>
            </div>
            <div class="mb-5">
                <button
                    class="bg-neutral-400 hover:bg-neutral-700 hover:scale-110 transition-all duration-200 active:bg-neutral-800 text-white font-semibold py-2 px-4 rounded-md"
                    type="submit">Save</button>
            </div>
        </form>
    </div>
</x-admin.layout>
