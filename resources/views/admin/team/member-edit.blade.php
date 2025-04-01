{{-- {{ dd($member) }} --}}

<x-admin.layout>
    <div class="w-full h-full bg-white shadow-lg rounded-3xl p-5">
        <form action="{{ route('members.update', $member->member_team_id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Member Name -->
            <x-form.input label="Member Name" id="member_team_name" name="member_team_name" type="text" :default="$member->member_team_name"
                required />

            <!-- Member Identity -->
            <x-form.input label="Member Identity" id="member_team_identity" name="member_team_identity" type="text"
                :default="$member->member_team_indentity" required />

            <!-- Member Role  -->
            <x-form.select label="Member Role" id="member_team_role" name="member_team_role" required>
                <option value="Leader"
                    {{ old('member_team_role', $member->member_team_role) == 'Leader' ? 'selected' : '' }}>
                    Leader
                </option>
                <option value="Member"
                    {{ old('member_team_role', $member->member_team_role) == 'Member' ? 'selected' : '' }}>
                    Member
                </option>
                <option value="Backup"
                    {{ old('member_team_role', $member->member_team_role) == 'Backup' ? 'selected' : '' }}>
                    Backup
                </option>
            </x-form.select>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <a href="{{ route('members.index') }}"
                    class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-2">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update member
                </button>
            </div>
        </form>
    </div>
</x-admin.layout>
