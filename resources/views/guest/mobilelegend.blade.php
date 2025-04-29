<div class="w-full">
    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="text-red-700 text-md font-semibold mt-1 bg-red-100 outline outline-1 outline-red-400 rounded-md p-3 mb-3">{{ $error }}</p>
        @endforeach
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
</div>

<x-layout>
    <form action="{{ route('registration.store', $competition->slug) }}" enctype="multipart/form-data" method="POST">
        @csrf
        <h1 class="text-3xl font-semibold">{{ $competition->competition_name }}</h1>
        <input type="hidden" name="slug" type="text">
        <x-form.input label="Nama Team" id="team_name" name="team_name" type="text" />
        <x-form.input label="Logo Team" id="team_logo" name="team_logo" type="text" />
        <x-form.input label="Email" id="team_email" name="team_email" type="text" />
        <x-form.input label="Kontak" id="team_contact" name="team_contact" type="text" />
        <x-form.input label="Bukti Pembayaran" id="team_invoice" name="team_invoice" type="text" />
        <label class="block" for="team_instance">Instansi</label>
        <input type="radio" name="team_instance" id="team_instance_yes" value="YES">Yes
        <input type="radio" name="team_instance" id="team_instance_no" value="NO" checked>No
        <div id="team_instance_name" class="hidden">
            <label for="team_instance_name" class="block text-sm font-medium text-gray-700">Nama Instansi</label>
            <input class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" label="Nama Instansi" name="team_instance_name" type="text" />
            @error('team_instance_name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <input type="hidden" name="slug" id="slug" value="{{ $competition->slug }}" class="hidden">

        <h1 class="text-3xl font-semibold">Member</h1>
        <div>
            <x-form.input label="Nama Ketua Tim" id="member_team_name1" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name1" name="member_team_identity[]" type="text" />
            <x-form.input label="Anggota 1" id="member_team_name2" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name2" name="member_team_identity[]" type="text" />
            <x-form.input label="Anggota 2" id="member_team_name3" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name3" name="member_team_identity[]" type="text" />
            <x-form.input label="Anggota 3" id="member_team_name4" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name4" name="member_team_identity[]" type="text" />
            <x-form.input label="Anggota 4" id="member_team_name5" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name5" name="member_team_identity[]" type="text" />
            <x-form.input label="Anggota Cadangan (Opsional)" id="member_team_name5" name="member_team_name[]" type="text" />
            <x-form.input label="KTP/Kartu Pelajar" id="member_team_name6" name="member_team_identity[]" type="text" />
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <script>
        const instanceYes = document.getElementById('team_instance_yes');
        const instanceNo = document.getElementById('team_instance_no');
        const instanceName = document.getElementById('team_instance_name');
        instanceYes.addEventListener('change', function() {
            instanceName.classList.remove('hidden');
        });
        instanceNo.addEventListener('change', function() {
            instanceName.classList.add('hidden');
        });
    </script>
</x-layout>