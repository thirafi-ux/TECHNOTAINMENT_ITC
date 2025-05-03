<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-primary to-blue-secondary py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto bg-white/10 backdrop-blur-md rounded-3xl shadow-xl p-10 relative text-white">

            <!-- Maskot -->
            <img src="{{ asset('images/maskot1.png') }}" alt="Maskot"
                class="absolute top-6 right-6 w-24 h-24 opacity-20 md:opacity-40 pointer-events-none select-none">

            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-4xl md:text-5xl font-bold text-blue-quinary drop-shadow-lg">
                    {{ $team->team_name }}
                </h1>
                <p class="mt-2 text-blue-quaternary text-lg">Dashboard Tim Kamu</p>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Team Card -->
                <div class="bg-blue-secondary/30 rounded-xl p-6 shadow-lg space-y-4 relative">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/' . $team->team_logo) }}" alt="Team Logo"
                            class="w-20 h-20 rounded-full object-cover border-4 border-white/20 shadow-md">
                        <div>
                            <h2 class="text-xl font-semibold">{{ $team->team_name }}</h2>
                            <p class="text-sm text-blue-quaternary">{{ $team->team_email }}</p>
                        </div>
                    </div>

                    <div class="text-sm text-blue-quaternary space-y-1">
                        <p><strong>Kontak:</strong> {{ $team->team_contact }}</p>
                        <p><strong>Instansi:</strong> ({{ $team->team_instance }}) {{ $team->team_instance_name }}</p>
                        <p><strong>Token:</strong>
                            <span id="token" class="bg-white/10 px-2 py-1 rounded font-mono text-sm select-all">
                                {{ $team->team_token }}
                            </span>
                            <button id="copy-token" onclick="navigator.clipboard.writeText('{{ $team->team_token }}')"
                                class="ml-2 px-2 py-1 bg-blue-primary hover:bg-blue-quinary text-white text-xs rounded transition">
                                Salin
                            </button>
                            <p id="successCopyToken" class="hidden text-green-500">Token berhasil disalin!</p>
                        </p>
                    </div>
                </div>

                <!-- Competition Card -->
                <div class="bg-blue-tertiary/30 rounded-xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold mb-4 text-blue-quinary">Info Kompetisi</h3>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/' . $team->competition->competition_logo) }}"
                            alt="Competition Logo" class="w-24 h-24 object-cover rounded-lg">
                        <div class="text-blue-quaternary text-sm space-y-1">
                            <p><strong>Nama:</strong> {{ $team->competition->competition_name }}</p>
                            <p><strong>Tipe:</strong> {{ $team->competition->competition_type }}</p>
                            <p><strong>Level:</strong> {{ $team->competition->competition_instance_level }}</p>
                            <p><strong>Biaya:</strong> Rp {{ number_format($team->competition->competition_fee) }}</p>
                            <p><strong>Status:</strong>
                                <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                    {{ ucfirst($team->competition->competition_status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Section -->
            <div class="mt-10 bg-blue-quinary/10 p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-bold text-blue-quinary mb-4">Invoice</h3>
                <p class="text-blue-quaternary mb-2">
                    <strong>Status:</strong>
                    <span
                        class="font-semibold capitalize 
                        @if($team->team_invoice_status === 'pending')
                        {{'text-yellow-400'}}
                        @elseif($team->team_invoice_status === 'accept')
                        {{'text-green-400'}}
                        @else
                        {{'text-red-400'}}
                        @endif
                        ">
                        {{ $team->team_invoice_status }}
                    </span>
                </p>
            </div>

            <!-- Members Section -->
            <div class="mt-10">
                <h3 class="text-2xl font-bold text-blue-quinary mb-4">Anggota Tim</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($team->members as $member)
                        <div class="bg-white/10 rounded-xl p-4 text-center shadow-md hover:scale-[1.02] transition">
                            <img src="{{ asset('storage/' . $member->member_team_identity) }}" alt="Member"
                                class="w-24 h-24 mx-auto rounded-full object-cover mb-2 border border-white/20">
                            <p class="font-semibold text-white">{{ $member->member_team_name }}</p>
                            <p class="text-sm text-blue-quaternary">{{ $member->member_team_role }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- UI/UX --}}
            @if($team->competition->slug == '7lTI2n5EDK')
                <div class="mt-10">
                    <div class="space-y-2 group">
                        <label for="team_email"
                            class="block text-sm font-medium text-white transition-colors">
                            Karya {{ "(Link)" }} <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                class="text-black w-full px-4 py-3 rounded-lg border {{ $errors->has('work') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:border-transparent bg-white"
                                id="work" name="work" type="text"
                                value="{{ old('work') }}" />
                        </div>
                    </div>
                </div>
                <div class="mt-10">
                    <form action="">
                        <div class="space-y-2">
                            <label for="work_abstract" class="block text-sm font-medium text-white">
                                Proposal<span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center">
                                <label
                                    class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('work_abstract') ? 'border-red-500' : 'border-blue-quinary' }} bg-white cursor-pointer transition-all group">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5 mr-2 text-blue-tertiary group-hover:text-purple-primary transition-colors"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-blue-tertiary group-hover:text-blue-primary transition-colors">Upload
                                        Proposal</span>
                                    <input id="work_proposal" name="work_proposal" type="file" accept="image/*" class="hidden" />
                                </label>
                                <span id="work_proposal_text" class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                            </div>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="mt-10 flex justify-end gap-4">
                <button onclick="window.print()"
                    class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-md text-sm text-white transition">
                    🖨️ Cetak Dashboard
                </button>
            </div>

        </div>
    </div>
    <script>
        const copyTokenButton = document.getElementById('copy-token');
        copyTokenButton.addEventListener('click', () => {
            const copiedText = document.getElementById('successCopyToken');
            copiedText.classList.remove('hidden');
            setTimeout(() => copiedText.classList.add('hidden'), 2000);
        });

        document.getElementById('abstract_file').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                document.getElementById('team_logo_name').textContent = file.name;

                // Preview image
                const preview = document.getElementById('logo-preview');
                preview.classList.remove('hidden');
                const img = preview.querySelector('img');
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-layout>
