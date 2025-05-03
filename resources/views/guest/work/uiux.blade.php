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
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all duration-500">
                <!-- Header with Competition Logo -->
                <div class="bg-gradient-to-r from-blue-secondary to-blue-tertiary py-8 px-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-8 -mr-8 w-32 h-32 bg-purple-primary/20 rounded-full blur-2xl">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 -mb-8 -ml-8 w-24 h-24 bg-blue-quaternary/20 rounded-full blur-xl">
                    </div>

                    <div class="relative z-10 flex items-center">
                        <div class="mr-6 bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                            <div class="w-16 h-16 bg-blue-quinary rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-primary" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-quaternary">Upload Dokumen</h1>
                            <p class="text-blue-quaternary mt-1 opacity-90">Silakan upload file work dan proposal dalam
                                format PDF</p>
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
                <form id="pdf-upload-form" action="/" method="POST"
                    enctype="multipart/form-data" class="px-8 py-6 space-y-8">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="token" id="token" value="{{ request()->query('token') }}">

                    <!-- Team Information Section -->
                    <div class="space-y-6">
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
                                        id="team_name" name="team_name" type="text" placeholder="Masukkan nama tim"
                                        value="{{ $work->team->team_name }}" />
                                    <div
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-primary"
                                            viewBox="0 0 20 20" fill="currentColor">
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
                                        id="team_email" name="team_email" type="email" placeholder="email@example.com"
                                        value="{{ $work->team->team_email }}" />
                                    <div
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-primary"
                                            viewBox="0 0 20 20" fill="currentColor">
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
                        </div>
                    </div>

                    <!-- Document Upload Section -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-1 bg-purple-primary rounded-full"></div>
                            <h2 class="text-2xl font-semibold text-blue-primary">Upload Dokumen</h2>
                        </div>

                        <!-- Work File Upload -->
                        <div
                            class="p-6 bg-gradient-to-r from-blue-quinary/30 to-blue-quinary/10 rounded-xl space-y-4 shadow-sm">
                            <div class="flex items-center">
                                <div class="bg-purple-primary/10 rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-primary"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-blue-primary">File Karya <span
                                        class="text-red-500">*</span></h3>
                            </div>

                            <div class="space-y-4">
                                <div class="border-2 border-dashed border-blue-quinary rounded-lg p-6 text-center"
                                    id="work-dropzone">
                                    <input type="file" name="work_file" id="work_file" accept="application/pdf"
                                        class="hidden" />
                                    <div class="space-y-2" id="work-upload-prompt">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="mx-auto h-12 w-12 text-blue-tertiary" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="text-blue-tertiary">Drag & drop file PDF di sini atau <span
                                                class="text-purple-primary font-medium cursor-pointer">browse</span>
                                        </p>
                                        <p class="text-sm text-blue-tertiary/70">Maksimal 10MB</p>
                                    </div>

                                    <div id="work-file-preview" class="hidden">
                                        <div
                                            class="flex items-center justify-between bg-blue-quinary/20 p-3 rounded-lg">
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-8 w-8 text-red-500 mr-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <div class="text-left">
                                                    <p class="font-medium text-blue-primary" id="work-file-name">
                                                        document.pdf</p>
                                                    <p class="text-sm text-blue-tertiary" id="work-file-size">0 KB</p>
                                                </div>
                                            </div>
                                            <button type="button" id="work-file-remove"
                                                class="text-red-500 hover:text-red-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                @error('work_file')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="text-sm text-blue-tertiary">
                                    <p>File work harus berisi:</p>
                                    <ul class="list-disc pl-5 mt-1 space-y-1">
                                        <li>Dokumentasi proses pengerjaan</li>
                                        <li>Screenshot hasil akhir</li>
                                        <li>Penjelasan singkat tentang karya</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Proposal File Upload -->
                        <div
                            class="p-6 bg-white border border-blue-quinary rounded-xl space-y-4 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-center">
                                <div class="bg-blue-tertiary/10 rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-tertiary"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-blue-primary">File Proposal <span
                                        class="text-red-500">*</span></h3>
                            </div>

                            <div class="space-y-4">
                                <div class="border-2 border-dashed border-blue-quinary rounded-lg p-6 text-center"
                                    id="proposal-dropzone">
                                    <input type="file" name="proposal_file" id="proposal_file"
                                        accept="application/pdf" class="hidden" />
                                    <div class="space-y-2" id="proposal-upload-prompt">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="mx-auto h-12 w-12 text-blue-tertiary" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="text-blue-tertiary">Drag & drop file PDF di sini atau <span
                                                class="text-purple-primary font-medium cursor-pointer">browse</span>
                                        </p>
                                        <p class="text-sm text-blue-tertiary/70">Maksimal 10MB</p>
                                    </div>

                                    <div id="proposal-file-preview" class="hidden">
                                        <div
                                            class="flex items-center justify-between bg-blue-quinary/20 p-3 rounded-lg">
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-8 w-8 text-red-500 mr-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <div class="text-left">
                                                    <p class="font-medium text-blue-primary" id="proposal-file-name">
                                                        proposal.pdf</p>
                                                    <p class="text-sm text-blue-tertiary" id="proposal-file-size">0 KB
                                                    </p>
                                                </div>
                                            </div>
                                            <button type="button" id="proposal-file-remove"
                                                class="text-red-500 hover:text-red-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                @error('proposal_file')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="text-sm text-blue-tertiary">
                                    <p>File proposal harus berisi:</p>
                                    <ul class="list-disc pl-5 mt-1 space-y-1">
                                        <li>Latar belakang</li>
                                        <li>Tujuan dan manfaat</li>
                                        <li>Metodologi</li>
                                        <li>Timeline pengerjaan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button type="submit" id="submit-form"
                            class="w-full bg-purple-primary hover:bg-purple-secondary text-white font-bold py-4 px-6 rounded-lg transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-purple-primary focus:ring-opacity-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Upload Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Function to format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Work File Upload Handling
        const workDropzone = document.getElementById('work-dropzone');
        const workFileInput = document.getElementById('work_file');
        const workUploadPrompt = document.getElementById('work-upload-prompt');
        const workFilePreview = document.getElementById('work-file-preview');
        const workFileName = document.getElementById('work-file-name');
        const workFileSize = document.getElementById('work-file-size');
        const workFileRemove = document.getElementById('work-file-remove');

        // Handle click on dropzone
        workDropzone.addEventListener('click', function() {
            workFileInput.click();
        });

        // Handle drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            workDropzone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            workDropzone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            workDropzone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            workDropzone.classList.add('border-purple-primary', 'bg-purple-primary/5');
        }

        function unhighlight() {
            workDropzone.classList.remove('border-purple-primary', 'bg-purple-primary/5');
        }

        workDropzone.addEventListener('drop', handleWorkDrop, false);

        function handleWorkDrop(e) {
            const dt = e.dataTransfer;
            const file = dt.files[0];
            handleWorkFile(file);
        }

        // Handle file selection
        workFileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                handleWorkFile(this.files[0]);
            }
        });

        function handleWorkFile(file) {
            // Check if file is PDF
            if (file.type !== 'application/pdf') {
                alert('Hanya file PDF yang diperbolehkan!');
                return;
            }

            // Check file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file maksimal 10MB!');
                return;
            }

            // Update preview
            workFileName.textContent = file.name;
            workFileSize.textContent = formatFileSize(file.size);
            workUploadPrompt.classList.add('hidden');
            workFilePreview.classList.remove('hidden');
        }

        // Remove work file
        workFileRemove.addEventListener('click', function() {
            workFileInput.value = '';
            workUploadPrompt.classList.remove('hidden');
            workFilePreview.classList.add('hidden');
        });

        // Proposal File Upload Handling
        const proposalDropzone = document.getElementById('proposal-dropzone');
        const proposalFileInput = document.getElementById('proposal_file');
        const proposalUploadPrompt = document.getElementById('proposal-upload-prompt');
        const proposalFilePreview = document.getElementById('proposal-file-preview');
        const proposalFileName = document.getElementById('proposal-file-name');
        const proposalFileSize = document.getElementById('proposal-file-size');
        const proposalFileRemove = document.getElementById('proposal-file-remove');

        // Handle click on dropzone
        proposalDropzone.addEventListener('click', function() {
            proposalFileInput.click();
        });

        // Handle drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            proposalDropzone.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            proposalDropzone.addEventListener(eventName, highlightProposal, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            proposalDropzone.addEventListener(eventName, unhighlightProposal, false);
        });

        function highlightProposal() {
            proposalDropzone.classList.add('border-purple-primary', 'bg-purple-primary/5');
        }

        function unhighlightProposal() {
            proposalDropzone.classList.remove('border-purple-primary', 'bg-purple-primary/5');
        }

        proposalDropzone.addEventListener('drop', handleProposalDrop, false);

        function handleProposalDrop(e) {
            const dt = e.dataTransfer;
            const file = dt.files[0];
            handleProposalFile(file);
        }

        // Handle file selection
        proposalFileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                handleProposalFile(this.files[0]);
            }
        });

        function handleProposalFile(file) {
            // Check if file is PDF
            if (file.type !== 'application/pdf') {
                alert('Hanya file PDF yang diperbolehkan!');
                return;
            }

            // Check file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file maksimal 10MB!');
                return;
            }

            // Update preview
            proposalFileName.textContent = file.name;
            proposalFileSize.textContent = formatFileSize(file.size);
            proposalUploadPrompt.classList.add('hidden');
            proposalFilePreview.classList.remove('hidden');
        }

        // Remove proposal file
        proposalFileRemove.addEventListener('click', function() {
            proposalFileInput.value = '';
            proposalUploadPrompt.classList.remove('hidden');
            proposalFilePreview.classList.add('hidden');
        });

        // Form submission
        document.getElementById('pdf-upload-form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate form
            let hasErrors = false;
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

            // Validate team name
            const teamName = document.getElementById('team_name');
            if (!teamName.value.trim()) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'Nama Team harus diisi';
                errorList.appendChild(li);
                teamName.classList.add('border-red-500');
            } else {
                teamName.classList.remove('border-red-500');
            }

            // Validate team email
            const teamEmail = document.getElementById('team_email');
            if (!teamEmail.value.trim()) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'Email harus diisi';
                errorList.appendChild(li);
                teamEmail.classList.add('border-red-500');
            } else if (!/^\S+@\S+\.\S+$/.test(teamEmail.value)) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'Format Email tidak valid';
                errorList.appendChild(li);
                teamEmail.classList.add('border-red-500');
            } else {
                teamEmail.classList.remove('border-red-500');
            }

            // Validate work file
            if (!workFileInput.files || workFileInput.files.length === 0) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'File Work harus diupload';
                errorList.appendChild(li);
                workDropzone.classList.add('border-red-500');
            } else {
                workDropzone.classList.remove('border-red-500');
            }

            // Validate proposal file
            if (!proposalFileInput.files || proposalFileInput.files.length === 0) {
                hasErrors = true;
                const li = document.createElement('li');
                li.textContent = 'File Proposal harus diupload';
                errorList.appendChild(li);
                proposalDropzone.classList.add('border-red-500');
            } else {
                proposalDropzone.classList.remove('border-red-500');
            }

            // Show errors if any
            if (hasErrors) {
                // Remove existing error messages
                const oldError = document.querySelector('.bg-red-100.border-l-4');
                if (oldError) {
                    oldError.remove();
                }

                // Add new error message
                const errorContainerDiv = document.getElementById('error-container');
                errorContainerDiv.appendChild(errorContainer);

                // Scroll to top to show errors
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                return;
            }

            // Show loading overlay
            document.getElementById('loading-overlay').classList.remove('hidden');

            // Submit the form after a short delay to show the loading animation
            setTimeout(() => {
                this.submit();
            }, 500);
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
    </style>
</x-layout>
