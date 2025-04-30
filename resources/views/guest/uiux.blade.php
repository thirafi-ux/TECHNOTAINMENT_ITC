<x-layout>
    <!-- Loading Overlay -->
    <div id="loading-overlay"
        class="fixed inset-0 bg-blue-primary bg-opacity-80 z-50 flex items-center justify-center hidden">
        <div class="text-center flex flex-col items-center">
            <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-purple-primary mb-4"></div>
            <p class="text-white text-lg font-medium">Sedang memproses...</p>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-blue-primary to-blue-secondary py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Progress Bar -->
            <div class="mb-8 px-4">
                <div class="flex justify-between mb-2">
                    <span class="text-quaternary text-sm font-medium" id="progress-text">Informasi Tim</span>
                    <span class="text-quaternary text-sm font-medium"><span id="current-step">1</span>/2</span>
                </div>
                <div class="w-full bg-blue-quinary/30 rounded-full h-2.5">
                    <div id="progress-bar" class="bg-purple-primary h-2.5 rounded-full transition-all duration-500"
                        style="width: 50%"></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all duration-500">
                <!-- Header with Competition Logo -->
                <div class="bg-gradient-to-r from-blue-secondary to-blue-tertiary py-8 px-8 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 -mt-8 -mr-8 w-32 h-32 bg-purple-primary/20 rounded-full blur-2xl">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 -mb-8 -ml-8 w-24 h-24 bg-blue-quaternary/20 rounded-full blur-xl">
                    </div>

                    <div class="relative z-10 flex items-center">
                        <div class="mr-6 bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                            <div class="w-16 h-16 bg-blue-quinary rounded-lg flex items-center justify-center">
                                <span
                                    class="text-blue-primary text-2xl font-bold">{{ substr($competition->competition_name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-quaternary">{{ $competition->competition_name }}</h1>
                            <p class="text-blue-quaternary mt-1 opacity-90">Silakan lengkapi formulir pendaftaran di
                                bawah ini</p>
                        </div>
                    </div>
                </div>

                <!-- Error Messages -->
                <div class="w-full px-8 pt-6" id="error-container">
                    @if ($errors->any())
                        <div
                            class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 animate-fade-in">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="font-bold">Mohon periksa form berikut:</p>
                                    <ul class="list-disc pl-5 mt-2 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 animate-fade-in">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    {{ session('error') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 animate-fade-in">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    {{ session('success') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Form -->
                <form id="registration-form" action="{{ route('registration.store', $competition->slug) }}"
                    method="POST" enctype="multipart/form-data" class="px-8 py-6">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $competition->slug }}">

                    <!-- Multi-step Form Container -->
                    <div class="relative">
                        <!-- Step 1: Team Information -->
                        <div id="step-1" class="step-content active transition-all duration-500">
                            <div class="space-y-8">
                                <div class="flex items-center space-x-3">
                                    <div class="h-10 w-1 bg-purple-primary rounded-full"></div>
                                    <h2 class="text-2xl font-semibold text-blue-primary">Informasi Tim</h2>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2 group">
                                        <label for="team_name"
                                            class="block text-sm font-medium text-blue-primary group-focus-within:text-purple-primary transition-colors">
                                            Nama Team <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input
                                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary focus:border-transparent transition-all bg-white"
                                                id="team_name" name="team_name" type="text"
                                                placeholder="Masukkan nama tim" value="{{ old('team_name') }}" />
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-purple-primary" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path
                                                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                                                </svg>
                                            </div>
                                        </div>
                                        @error('team_name')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2 group">
                                        <label for="team_email"
                                            class="block text-sm font-medium text-blue-primary group-focus-within:text-purple-primary transition-colors">
                                            Email <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input
                                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_email') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary focus:border-transparent transition-all bg-white"
                                                id="team_email" name="team_email" type="email"
                                                placeholder="email@example.com" value="{{ old('team_email') }}" />
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-purple-primary" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path
                                                        d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                                </svg>
                                            </div>
                                        </div>
                                        @error('team_email')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2">
                                        <label for="team_logo" class="block text-sm font-medium text-blue-primary">
                                            Logo Team <span class="text-red-500">*</span>
                                        </label>
                                        <div class="flex items-center">
                                            <label
                                                class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('team_logo') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/10 cursor-pointer transition-all group">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 mr-2 text-blue-tertiary group-hover:text-purple-primary transition-colors"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <span
                                                    class="text-blue-tertiary group-hover:text-purple-primary transition-colors">Pilih
                                                    logo tim</span>
                                                <input id="team_logo" name="team_logo" type="file"
                                                    accept="image/*" class="hidden" />
                                            </label>
                                            <span id="team_logo_name"
                                                class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                        </div>
                                        <div id="logo-preview" class="mt-2 hidden">
                                            <img src="/placeholder.svg" alt="Logo Preview"
                                                class="h-16 w-16 object-cover rounded-lg border border-blue-quinary">
                                        </div>
                                        @error('team_logo')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2 group">
                                        <label for="team_contact"
                                            class="block text-sm font-medium text-blue-primary group-focus-within:text-purple-primary transition-colors">
                                            Kontak <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input
                                                class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_contact') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary focus:border-transparent transition-all bg-white"
                                                id="team_contact" name="team_contact" type="text"
                                                placeholder="Nomor telepon/WhatsApp"
                                                value="{{ old('team_contact') }}" />
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-purple-primary" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path
                                                        d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                                </svg>
                                            </div>
                                        </div>
                                        @error('team_contact')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label for="team_invoice" class="block text-sm font-medium text-blue-primary">
                                        Bukti Pembayaran <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center">
                                        <label
                                            class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('team_invoice') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/10 cursor-pointer transition-all group">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5 mr-2 text-blue-tertiary group-hover:text-purple-primary transition-colors"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <span
                                                class="text-blue-tertiary group-hover:text-purple-primary transition-colors">Upload
                                                bukti pembayaran</span>
                                            <input id="team_invoice" name="team_invoice" type="file"
                                                accept="image/*" class="hidden" />
                                        </label>
                                        <span id="team_invoice_name"
                                            class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                    </div>
                                    <div id="invoice-preview" class="mt-2 hidden">
                                        <img src="/placeholder.svg" alt="Invoice Preview"
                                            class="h-16 w-auto object-cover rounded-lg border border-blue-quinary">
                                    </div>
                                    @error('team_invoice')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-3">
                                    <label class="block text-sm font-medium text-blue-primary">
                                        Instansi <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center space-x-6">
                                        <div class="flex items-center">
                                            <input type="radio" id="team_instance_yes" name="team_instance"
                                                value="YES"
                                                class="h-5 w-5 text-purple-primary focus:ring-purple-primary"
                                                {{ old('team_instance') == 'YES' ? 'checked' : '' }} />
                                            <label for="team_instance_yes" class="ml-2 text-blue-primary">Ya</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="radio" id="team_instance_no" name="team_instance"
                                                value="NO"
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
                                    <label for="team_instance_name"
                                        class="block text-sm font-medium text-blue-primary">
                                        Nama Instansi <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        class="w-full px-4 py-3 rounded-lg border {{ $errors->has('team_instance_name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary transition-all"
                                        id="team_instance_name" name="team_instance_name" type="text"
                                        placeholder="Masukkan nama instansi"
                                        value="{{ old('team_instance_name') }}" />
                                    @error('team_instance_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-4 flex justify-end">
                                    <button type="button" id="next-step"
                                        class="bg-purple-primary hover:bg-purple-secondary text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-purple-primary focus:ring-opacity-50 flex items-center">
                                        Lanjutkan
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Member Information -->
                        <div id="step-2" class="step-content hidden transition-all duration-500">
                            <div class="space-y-8">
                                <div class="flex items-center space-x-3">
                                    <div class="h-10 w-1 bg-purple-primary rounded-full"></div>
                                    <h2 class="text-2xl font-semibold text-blue-primary">Informasi Anggota</h2>
                                </div>

                                <!-- Ketua Tim -->
                                <div
                                    class="p-6 bg-gradient-to-r from-blue-quinary/30 to-blue-quinary/10 rounded-xl space-y-4 shadow-sm">
                                    <div class="flex items-center">
                                        <div class="bg-purple-primary/10 rounded-full p-2 mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-6 w-6 text-purple-primary" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-medium text-blue-primary">Ketua Tim <span
                                                class="text-red-500">*</span></h3>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-2 group">
                                            <label
                                                class="block text-sm font-medium text-blue-primary group-focus-within:text-purple-primary transition-colors">
                                                Nama Lengkap <span class="text-red-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <input
                                                    class="w-full px-4 py-3 rounded-lg border {{ $errors->has('members.0.name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary focus:border-transparent transition-all bg-white"
                                                    name="members[0][name]" type="text"
                                                    placeholder="Nama ketua tim"
                                                    value="{{ old('members.0.name') }}" />
                                                <div
                                                    class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-purple-primary" viewBox="0 0 20 20"
                                                        fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </div>
                                            @error('members.0.name')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-blue-primary">
                                                KTP/Kartu Pelajar <span class="text-red-500">*</span>
                                            </label>
                                            <div class="flex items-center">
                                                <label
                                                    class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('members.0.identity') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/10 cursor-pointer transition-all group">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 mr-2 text-blue-tertiary group-hover:text-purple-primary transition-colors"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    <span
                                                        class="text-blue-tertiary group-hover:text-purple-primary transition-colors">Upload
                                                        identitas</span>
                                                    <input name="members[0][identity]" type="file"
                                                        accept="image/*" class="hidden member-file" data-index="0" />
                                                </label>
                                                <span id="member_file_0"
                                                    class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                            </div>
                                            <div id="member-preview-0" class="mt-2 hidden">
                                                <img src="/placeholder.svg" alt="ID Preview"
                                                    class="h-12 w-auto object-cover rounded-lg border border-blue-quinary">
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
                                        '7lTI2n5EDK' => 2, // UI/UX (3 anggota)
                                        'I5njJtbe5J' => 2, // Web Designer (3 anggota)
                                        default => 4,
                                    };
                                @endphp

                                <div class="space-y-4">
                                    @for ($i = 1; $i <= $memberCount; $i++)
                                        <div
                                            class="p-6 bg-white border border-blue-quinary rounded-xl space-y-4 shadow-sm hover:shadow-md transition-shadow">
                                            <div class="flex items-center">
                                                <div class="bg-blue-tertiary/10 rounded-full p-2 mr-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-blue-tertiary" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                </div>
                                                <h3 class="text-lg font-medium text-blue-primary">
                                                    @if ($competition->slug == 'Ia1Dh6sZdQ' && $i == 5)
                                                        Anggota Cadangan (Opsional)
                                                    @else
                                                        Anggota {{ $i }} <span
                                                            class="text-red-500">*</span>
                                                    @endif
                                                </h3>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="space-y-2 group">
                                                    <label
                                                        class="block text-sm font-medium text-blue-primary group-focus-within:text-purple-primary transition-colors">
                                                        Nama Lengkap
                                                        @if (!($competition->slug == 'Ia1Dh6sZdQ' && $i == 5))
                                                            <span class="text-red-500">*</span>
                                                        @endif
                                                    </label>
                                                    <div class="relative">
                                                        <input
                                                            class="w-full px-4 py-3 rounded-lg border {{ $errors->has('members.' . $i . '.name') ? 'border-red-500' : 'border-blue-quinary' }} focus:outline-none focus:ring-2 focus:ring-purple-primary focus:border-transparent transition-all bg-white"
                                                            name="members[{{ $i }}][name]" type="text"
                                                            placeholder="Nama anggota {{ $i }}"
                                                            value="{{ old('members.' . $i . '.name') }}" />
                                                        <div
                                                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5 text-purple-primary"
                                                                viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    @error('members.' . $i . '.name')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="space-y-2">
                                                    <label class="block text-sm font-medium text-blue-primary">
                                                        KTP/Kartu Pelajar
                                                        @if (!($competition->slug == 'Ia1Dh6sZdQ' && $i == 5))
                                                            <span class="text-red-500">*</span>
                                                        @endif
                                                    </label>
                                                    <div class="flex items-center">
                                                        <label
                                                            class="w-full flex items-center justify-center px-4 py-3 rounded-lg border {{ $errors->has('members.' . $i . '.identity') ? 'border-red-500' : 'border-blue-quinary' }} bg-white hover:bg-blue-quinary/10 cursor-pointer transition-all group">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5 mr-2 text-blue-tertiary group-hover:text-purple-primary transition-colors"
                                                                viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd"
                                                                    d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            <span
                                                                class="text-blue-tertiary group-hover:text-purple-primary transition-colors">Upload
                                                                identitas</span>
                                                            <input name="members[{{ $i }}][identity]"
                                                                type="file" accept="image/*"
                                                                class="hidden member-file"
                                                                data-index="{{ $i }}" />
                                                        </label>
                                                        <span id="member_file_{{ $i }}"
                                                            class="ml-2 text-sm text-blue-tertiary truncate max-w-[150px]"></span>
                                                    </div>
                                                    <div id="member-preview-{{ $i }}" class="mt-2 hidden">
                                                        <img src="/placeholder.svg" alt="ID Preview"
                                                            class="h-12 w-auto object-cover rounded-lg border border-blue-quinary">
                                                    </div>
                                                    @error('members.' . $i . '.identity')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="pt-4 flex justify-between">
                                    <button type="button" id="prev-step"
                                        class="border border-blue-tertiary text-blue-tertiary hover:bg-blue-tertiary hover:text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-tertiary focus:ring-opacity-50 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Kembali
                                    </button>
                                    <button type="submit" id="submit-form"
                                        class="bg-purple-primary hover:bg-purple-secondary text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-purple-primary focus:ring-opacity-50 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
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

        // Menampilkan nama file yang dipilih dan preview untuk logo
        document.getElementById('team_logo').addEventListener('change', function() {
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

        // Menampilkan nama file yang dipilih dan preview untuk invoice
        document.getElementById('team_invoice').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                document.getElementById('team_invoice_name').textContent = file.name;

                // Preview image
                const preview = document.getElementById('invoice-preview');
                preview.classList.remove('hidden');
                const img = preview.querySelector('img');
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Menampilkan nama file untuk anggota dan preview
        document.querySelectorAll('.member-file').forEach(input => {
            input.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                const file = this.files[0];
                if (file) {
                    document.getElementById(`member_file_${index}`).textContent = file.name;

                    // Preview image
                    const preview = document.getElementById(`member-preview-${index}`);
                    preview.classList.remove('hidden');
                    const img = preview.querySelector('img');
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        });

        // Multi-step form handling
        const step1 = document.getElementById('step-1');
        const step2 = document.getElementById('step-2');
        const nextBtn = document.getElementById('next-step');
        const prevBtn = document.getElementById('prev-step');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const currentStepText = document.getElementById('current-step');

        nextBtn.addEventListener('click', function() {
            // Validate first step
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
            errorContainer.className =
                'bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 animate-fade-in';
            errorContainer.innerHTML = `
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="font-bold">Mohon periksa form berikut:</p>
                        <ul class="list-disc pl-5 mt-2 space-y-1"></ul>
                    </div>
                </div>
            `;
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
                // Hapus pesan error lama jika ada
                const oldError = document.querySelector('.bg-red-100.border-l-4');
                if (oldError) {
                    oldError.remove();
                }

                // Tambahkan pesan error baru
                const errorContainer = document.getElementById('error-container');
                errorContainer.appendChild(errorContainer);

                return;
            }

            // Move to step 2
            step1.classList.add('hidden');
            step1.classList.remove('active');
            step2.classList.remove('hidden');
            step2.classList.add('active');
            progressBar.style.width = '100%';
            progressText.textContent = 'Informasi Anggota';
            currentStepText.textContent = '2';
        });

        prevBtn.addEventListener('click', function() {
            // Move back to step 1
            step2.classList.add('hidden');
            step2.classList.remove('active');
            step1.classList.remove('hidden');
            step1.classList.add('active');
            progressBar.style.width = '50%';
            progressText.textContent = 'Informasi Tim';
            currentStepText.textContent = '1';
        });

        // Form submission
        document.getElementById('registration-form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Show loading overlay
            document.getElementById('loading-overlay').classList.remove('hidden');

            // Submit the form after a short delay to show the loading animation
            setTimeout(() => {
                this.submit();
            }, 500);
        });

        // Validasi form sebelum submit
        document.getElementById('submit-form').addEventListener('click', function(e) {
            let hasErrors = false;

            // Validasi anggota tim
            const slug = '{{ $competition->slug }}';
            const memberCounts = {
                'Ia1Dh6sZdQ': 5, // Mobile Legends (5 anggota + 1 cadangan)
                'dZ4AnskCXj': 1, // PES (1 anggota)
                '7lTI2n5EDK': 3, // UI/UX (3 anggota)
                'I5njJtbe5J': 3, // Web Designer (3 anggota)
            };

            const memberCount = memberCounts[slug] || 4;

            // Reset error messages
            const errorContainer = document.createElement('div');
            errorContainer.className =
                'bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 animate-fade-in';
            errorContainer.innerHTML = `
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="font-bold">Mohon periksa form berikut:</p>
                        <ul class="list-disc pl-5 mt-2 space-y-1"></ul>
                    </div>
                </div>
            `;
            const errorList = errorContainer.querySelector('ul');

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

            // Tampilkan error jika ada
            if (hasErrors) {
                e.preventDefault();

                // Hapus pesan error lama jika ada
                const oldError = document.querySelector('.bg-red-100.border-l-4');
                if (oldError) {
                    oldError.remove();
                }

                // Tambahkan pesan error baru
                const errorContainer = document.getElementById('error-container');
                errorContainer.appendChild(errorContainer);
            }
        });
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }

        .step-content {
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.5s ease-out;
        }

        .step-content.active {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</x-layout>
