<x-layout>
    <div class="min-h-screen bg-blue-primary py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-blue-secondary py-6 px-8">
                <h1 class="text-3xl font-bold text-quaternary">{{ $competition->competition_name }}</h1>
                <p class="text-blue-quaternary mt-2">Silakan lengkapi formulir pendaftaran di bawah ini</p>
            </div>

            <!-- Error Messages -->
            <div class="w-full px-8 pt-6">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p class="font-bold">Mohon periksa form berikut:</p>
                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <!-- Form -->
            <form action="{{ route('registration.store', $competition->slug) }}" method="POST"
                enctype="multipart/form-data" class="px-8 py-6 space-y-8">
                @csrf
                <input type="hidden" name="slug" value="{{ $competition->slug }}">

                <!-- Team Information Section -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-1 bg-purple-primary rounded-full"></div>
                        <h2 class="text-2xl font-semibold text-blue-primary">Informasi Tim</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="team_name" class="block text-sm font-medium text-blue-primary">Nama Team <span
                                    class="text-red-500">*</span></label>
                            <input
                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                id="team_name" name="team_name" type="text" placeholder="Masukkan nama tim"
                                value="{{ old('team_name') }}" />
                            @error('team_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="team_email" class="block text-sm font-medium text-blue-primary">Email <span
                                    class="text-red-500">*</span></label>
                            <input
                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_email') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                id="team_email" name="team_email" type="email" placeholder="email@example.com"
                                value="{{ old('team_email') }}" />
                            @error('team_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="team_logo" class="block text-sm font-medium text-blue-primary">Logo Team <span
                                    class="text-red-500">*</span></label>
                            <div class="flex items-center">
                                <label
                                    class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('team_logo') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/20 cursor-pointer transition-all">
                                    <span class="text-blue-tertiary">Pilih file</span>
                                    <input id="team_logo" name="team_logo" type="file" class="hidden" />
                                </label>
                                <span id="team_logo_name"
                                    class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                            </div>
                            @error('team_logo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="team_contact" class="block text-sm font-medium text-blue-primary">Kontak <span
                                    class="text-red-500">*</span></label>
                            <input
                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_contact') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                id="team_contact" name="team_contact" type="text"
                                placeholder="Nomor telepon/WhatsApp" value="{{ old('team_contact') }}" />
                            @error('team_contact')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="team_invoice" class="block text-sm font-medium text-blue-primary">Bukti Pembayaran
                            <span class="text-red-500">*</span></label>
                        <div class="flex items-center">
                            <label
                                class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('team_invoice') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/20 cursor-pointer transition-all">
                                <span class="text-blue-tertiary">Upload bukti pembayaran</span>
                                <input id="team_invoice" name="team_invoice" type="file" class="hidden" />
                            </label>
                            <span id="team_invoice_name"
                                class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                        </div>
                        @error('team_invoice')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label class="block text-sm font-medium text-blue-primary">Instansi <span
                                class="text-red-500">*</span></label>
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center">
                                <input type="radio" id="team_instance_yes" name="team_instance" value="YES"
                                    class="h-5 w-5 text-purple-primary focus:ring-purple-primary"
                                    {{ old('team_instance') == 'YES' ? 'checked' : '' }} />
                                <label for="team_instance_yes" class="ml-2 text-blue-primary">Ya</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="team_instance_no" name="team_instance" value="NO"
                                    class="h-5 w-5 text-purple-primary focus:ring-purple-primary"
                                    {{ old('team_instance', 'NO') == 'NO' ? 'checked' : '' }} />
                                <label for="team_instance_no" class="ml-2 text-blue-primary">Tidak</label>
                            </div>
                        </div>
                        @error('team_instance')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="team_instance_name_container"
                        class="space-y-2 transition-all duration-300 {{ old('team_instance') == 'YES' ? '' : 'hidden' }}">
                        <label for="team_instance_name" class="block text-sm font-medium text-blue-primary">Nama
                            Instansi <span class="text-red-500">*</span></label>
                        <input
                            class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_instance_name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                            id="team_instance_name" name="team_instance_name" type="text"
                            placeholder="Masukkan nama instansi" value="{{ old('team_instance_name') }}" />
                        @error('team_instance_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Member Information Section -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-1 bg-purple-primary rounded-full"></div>
                        <h2 class="text-2xl font-semibold text-blue-primary">Informasi Anggota</h2>
                    </div>

                    <!-- Ketua Tim -->
                    <div class="p-5 bg-blue-quinary/30 rounded-lg space-y-4">
                        <h3 class="text-lg font-medium text-blue-primary">Ketua Tim <span
                                class="text-red-500">*</span></h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-blue-primary">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <input
                                    class="w-full px-4 py-3 rounded-lg border {{ $errors->has('members.0.name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                    name="members[0][name]" type="text" placeholder="Nama ketua tim"
                                    value="{{ old('members.0.name') }}" />
                                @error('members.0.name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-blue-primary">KTP/Kartu Pelajar <span
                                        class="text-red-500">*</span></label>
                                <div class="flex items-center">
                                    <label
                                        class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('members.0.identity') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/20 cursor-pointer transition-all">
                                        <span class="text-blue-tertiary">Upload identitas</span>
                                        <input name="members[0][identity]" type="file" class="hidden member-file"
                                            data-index="0" />
                                    </label>
                                    <span id="member_file_0"
                                        class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                </div>
                                @error('members.0.identity')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Anggota 1-4 -->
                    @php
                        // Menentukan jumlah anggota berdasarkan slug kompetisi
                        $memberCount = match ($competition->slug) {
                            'Ia1Dh6sZdQ' => 5, // Mobile Legends (5 anggota + 1 cadangan)
                            'dZ4AnskCXj' => 1, // PES (1 anggota)
                            '7lTI2n5EDK' => 3, // UI/UX (3 anggota)
                            'I5njJtbe5J' => 3, // Web Designer (3 anggota)
                            default => 4,
                        };
                    @endphp

                    @for ($i = 1; $i <= $memberCount; $i++)
                        <div class="p-5 bg-white border border-blue-quinary rounded-lg space-y-4">
                            <h3 class="text-lg font-medium text-blue-primary">
                                @if ($competition->slug == 'Ia1Dh6sZdQ' && $i == 5)
                                    Anggota Cadangan (Opsional)
                                @else
                                    Anggota {{ $i }} <span class="text-red-500">*</span>
                                @endif
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-blue-primary">Nama Lengkap
                                        @if (!($competition->slug == 'Ia1Dh6sZdQ' && $i == 5))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input
                                        class="w-full px-4 py-3 rounded-lg border {{ $errors->has('members.' . $i . '.name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                        name="members[{{ $i }}][name]" type="text"
                                        placeholder="Nama anggota {{ $i }}"
                                        value="{{ old('members.' . $i . '.name') }}" />
                                    @error('members.' . $i . '.name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-blue-primary">KTP/Kartu Pelajar
                                        @if (!($competition->slug == 'Ia1Dh6sZdQ' && $i == 5))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <div class="flex items-center">
                                        <label
                                            class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('members.' . $i . '.identity') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/20 cursor-pointer transition-all">
                                            <span class="text-blue-tertiary">Upload identitas</span>
                                            <input name="members[{{ $i }}][identity]" type="file"
                                                class="hidden member-file" data-index="{{ $i }}" />
                                        </label>
                                        <span id="member_file_{{ $i }}"
                                            class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                    </div>
                                    @error('members.' . $i . '.identity')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-purple-primary hover:bg-purple-secondary text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-purple-primary focus:ring-opacity-50">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle untuk instansi
        const instanceYes = document.getElementById('team_instance_yes');
        const instanceNo = document.getElementById('team_instance_no');
        const instanceNameContainer = document.getElementById('team_instance_name_container');

        instanceYes.addEventListener('change', function() {
            instanceNameContainer.classList.remove('hidden');
        });

        instanceNo.addEventListener('change', function() {
            instanceNameContainer.classList.add('hidden');
        });

        // Menampilkan nama file yang dipilih
        document.getElementById('team_logo').addEventListener('change', function() {
            const fileName = this.files[0]?.name || '';
            document.getElementById('team_logo_name').textContent = fileName;
        });

        document.getElementById('team_invoice').addEventListener('change', function() {
            const fileName = this.files[0]?.name || '';
            document.getElementById('team_invoice_name').textContent = fileName;
        });

        // Menampilkan nama file untuk anggota
        document.querySelectorAll('.member-file').forEach(input => {
            input.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                const fileName = this.files[0]?.name || '';
                document.getElementById(`member_file_${index}`).textContent = fileName;
            });
        });

        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            let hasErrors = false;
            const requiredFields = [{
                    id: 'team_name',
                    name: 'Nama Team'
                },
                {
                    id: 'team_email',
                    name: 'Email'
                },
                {
                    id: 'team_contact',
                    name: 'Kontak'
                },
                {
                    id: 'team_logo',
                    name: 'Logo Team',
                    isFile: true
                },
                {
                    id: 'team_invoice',
                    name: 'Bukti Pembayaran',
                    isFile: true
                }
            ];

            // Reset error messages
            const errorContainer = document.createElement('div');
            errorContainer.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4';
            errorContainer.innerHTML =
                '<p class="font-bold">Mohon periksa form berikut:</p><ul class="list-disc pl-5 mt-2"></ul>';
            const errorList = errorContainer.querySelector('ul');

            // Validasi field dasar
            requiredFields.forEach(field => {
                const element = document.getElementById(field.id);
                if (field.isFile) {
                    if (!element.files || element.files.length === 0) {
                        hasErrors = true;
                        const li = document.createElement('li');
                        li.textContent = `${field.name} harus diisi`;
                        errorList.appendChild(li);
                        element.parentElement.classList.add('border-red-500');
                    } else {
                        element.parentElement.classList.remove('border-red-500');
                    }
                } else {
                    if (!element.value.trim()) {
                        hasErrors = true;
                        const li = document.createElement('li');
                        li.textContent = `${field.name} harus diisi`;
                        errorList.appendChild(li);
                        element.classList.add('border-red-500');
                    } else {
                        element.classList.remove('border-red-500');
                    }
                }
            });

            // Validasi anggota tim
            const slug = '{{ $competition->slug }}';
            const memberCounts = {
                'Ia1Dh6sZdQ': 5, // Mobile Legends (5 anggota + 1 cadangan)
                'dZ4AnskCXj': 1, // PES (1 anggota)
                '7lTI2n5EDK': 3, // UI/UX (3 anggota)
                'I5njJtbe5J': 3, // Web Designer (3 anggota)
            };

            const memberCount = memberCounts[slug] || 4;

            // Validasi ketua tim (selalu wajib)
            const leaderName = document.querySelector('input[name="members[0][name]"]');
            const leaderIdentity = document.querySelector('input[name="members[0][identity]"]');

            if (!leaderName.value.trim()) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'Nama Ketua Tim harus diisi';
                errorList.appendChild(li);
                leaderName.classList.add('border-red-500');
            } else {
                leaderName.classList.remove('border-red-500');
            }

            if (!leaderIdentity.files || leaderIdentity.files.length === 0) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'KTP/Kartu Pelajar Ketua Tim harus diisi';
                errorList.appendChild(li);
                leaderIdentity.parentElement.classList.add('border-red-500');
            } else {
                leaderIdentity.parentElement.classList.remove('border-red-500');
            }

            // Validasi anggota lain (kecuali cadangan untuk Mobile Legends)
            for (let i = 1; i <= memberCount; i++) {
                const isOptional = (slug === 'Ia1Dh6sZdQ' && i === 5);
                if (!isOptional) {
                    const memberName = document.querySelector(`input[name="members[${i}][name]"]`);
                    const memberIdentity = document.querySelector(`input[name="members[${i}][identity]"]`);

                    if (!memberName.value.trim()) {
                        hasErrors = true;
                        const li = document.createElement('li');
                        li.textContent = `Nama Anggota ${i} harus diisi`;
                        errorList.appendChild(li);
                        memberName.classList.add('border-red-500');
                    } else {
                        memberName.classList.remove('border-red-500');
                    }

                    if (!memberIdentity.files || memberIdentity.files.length === 0) {
                        hasErrors = true;
                        const li = document.createElement('li');
                        li.textContent = `KTP/Kartu Pelajar Anggota ${i} harus diisi`;
                        errorList.appendChild(li);
                        memberIdentity.parentElement.classList.add('border-red-500');
                    } else {
                        memberIdentity.parentElement.classList.remove('border-red-500');
                    }
                }
            }

            // Validasi nama instansi jika Ya dipilih
            if (instanceYes.checked) {
                const instanceName = document.getElementById('team_instance_name');
                if (!instanceName.value.trim()) {
                    hasErrors = true;
                    const li = document.createElement('li');
                    li.textContent = 'Nama Instansi harus diisi';
                    errorList.appendChild(li);
                    instanceName.classList.add('border-red-500');
                } else {
                    instanceName.classList.remove('border-red-500');
                }
            }

            // Tampilkan error jika ada
            if (hasErrors) {
                e.preventDefault();

                // Hapus pesan error lama jika ada
                const oldError = document.querySelector('.bg-red-100.border.border-red-400');
                if (oldError) {
                    oldError.remove();
                }

                // Tambahkan pesan error baru
                const formContainer = document.querySelector('.w-full.px-8.pt-6');
                formContainer.appendChild(errorContainer);

                // Scroll ke atas untuk melihat pesan error
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    </script>
</x-layout>
