<div id="competition" class="relative container mx-auto px-4 bg-gradient-to-br from-primary to-secondary">
    <x-web.section.background />
    <div class="relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-16 relative pt-12">
            <span
                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/3 text-[140px] text-quaternary/85 font-black italic transform -rotate-3 select-none tracking-wider">COMPETITIONS</span>
            <h2
                class="relative text-transparent bg-clip-text bg-gradient-to-r from-secondary via-tertiary to-quaternary font-extrabold text-5xl md:text-7xl mb-6 tracking-tighter drop-shadow-lg">
                Competition Categories</h2>
            <div
                class="w-40 h-2 bg-gradient-to-r from-secondary via-tertiary to-quaternary mx-auto rounded-full animate-pulse shadow-glow">
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="flex justify-center mb-16">
            <div
                class="inline-flex rounded-full bg-gradient-to-br from-white/10 to-gray-900/10 backdrop-blur-2xl p-2 shadow-xl border border-white/20">
                <button onclick="switchTab('esport')" id="esportTab"
                    class="px-4 md:px-8 py-3 rounded-full transition-all duration-300 flex items-center gap-3 bg-gradient-to-br from-[#064469] to-[#5790ab] text-white shadow-[0_6px_20px_rgba(6,68,105,0.3)] group">
                    <x-icons.gamepad width="28" height="28" />
                    <span class="font-semibold text-lg">E-Sport</span>
                </button>
                <button onclick="switchTab('nonesport')" id="nonesportTab"
                    class="px-4 md:px-8 py-3 rounded-full transition-all duration-300 flex items-center gap-3 group">
                    <x-icons.light width="28" height="28" />
                    <span class="font-semibold text-lg">Non E-Sport</span>
                </button>
            </div>
        </div>

        <section class="py-12 space-y-20">
            <!-- E-Sport Categories -->
            <div id="esportContent" class="space-y-20 {{ request()->get('tab') == 'nonesport' ? 'hidden' : '' }}">
                <!-- Mobile Legends -->
                <div
                    class="bg-white/[0.03] backdrop-blur-lg rounded-3xl border border-white/[0.1] transition-all duration-400 hover:-translate-y-2.5 hover:shadow-[0_25px_50px_rgba(6,68,105,0.25)] hover:border-white/[0.2] relative overflow-hidden group">
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-secondary/10 to-tertiary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="relative p-10">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                            <div class="md:w-1/2 flex justify-center">
                                <div class="relative transform transition-transform duration-500 group-hover:scale-105">
                                    <div
                                        class="w-72 h-72 md:w-96 md:h-96 rounded-full border-4 border-gradient-to-r from-quaternary to-tertiary flex items-center justify-center overflow-hidden shadow-2xl">
                                        <img src="{{ asset('images/ml.jpg') }}" alt="Mobile Legends"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    </div>
                                    <div
                                        class="absolute -bottom-6 -left-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                        <img src="{{ asset('images/kagura.jpg') }}" alt="Kagura"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div
                                        class="absolute -top-6 -right-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                        <img src="{{ asset('images/claude.jpg') }}" alt="Claude"
                                            class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </div>
                            <div class="md:w-1/2 text-white">
                                <h1
                                    class="text-5xl md:text-6xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">
                                    Mobile Legends</h1>
                                <p class="text-xl mb-8 leading-relaxed opacity-90">Lorem ipsum, dolor sit amet
                                    consectetur
                                    adipisicing elit. Facere aspernatur possimus obcaecati aperiam facilis eos molestias
                                    reprehenderit cumque beatae, id ea voluptate inventore eius placeat, accusamus et
                                    aliquid pariatur quidem.</p>
                                <ul class="space-y-6 text-lg">
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Prize
                                        Pool: Rp 5,000,000</li>
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-tertiary to-quaternary rounded-full"></span>Team
                                        Size: 5 Players</li>
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Format:
                                        Double Elimination</li>
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-tertiary to-quaternary rounded-full"></span>Team
                                        Fee: Rp 100,000</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PES -->
                <div
                    class="bg-white/[0.03] backdrop-blur-lg rounded-3xl border border-white/[0.1] transition-all duration-400 hover:-translate-y-2.5 hover:shadow-[0_25px_50px_rgba(6,68,105,0.25)] hover:border-white/[0.2] relative overflow-hidden group">
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-secondary/10 to-tertiary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="relative p-10">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                            <div class="md:w-1/2 flex justify-center">
                                <div class="relative transform transition-transform duration-500 group-hover:scale-105">
                                    <div
                                        class="w-72 h-72 md:w-96 md:h-96 rounded-full border-4 border-gradient-to-r from-quaternary to-tertiary flex items-center justify-center overflow-hidden shadow-2xl">
                                        <img src="{{ asset('images/pes.jpg') }}" alt="PES Game"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    </div>
                                    <div
                                        class="absolute -bottom-6 -left-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                        <img src="{{ asset('images/messi.jpg') }}" alt="Messi"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div
                                        class="absolute -top-6 -right-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                        <img src="{{ asset('images/ronaldo.jpg') }}" alt="Ronaldo"
                                            class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </div>
                            <div class="md:w-1/2 text-white">
                                <h1
                                    class="text-5xl md:text-6xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">
                                    PES Tournament</h1>
                                <p class="text-xl mb-8 leading-relaxed opacity-90">Lorem ipsum dolor sit amet
                                    consectetur
                                    adipisicing elit. Corrupti tempore harum tenetur eum quasi veritatis quaerat
                                    mollitia
                                    vitae nesciunt atque fuga iure natus, dolorem saepe. Ex delectus dolore facilis
                                    eius!
                                </p>
                                <ul class="space-y-6 text-lg">
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Prize
                                        Pool: Rp 3,000,000</li>
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Format:
                                        1v1 Single Elimination</li>
                                    <li class="flex items-center gap-4"><span
                                            class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Registration
                                        Fee: Rp 50,000</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loop E-Sport -->
                @forelse($esports as $esport)
                    <div
                        class="bg-white/[0.03] backdrop-blur-lg rounded-3xl border border-white/[0.1] transition-all duration-400 hover:-translate-y-2.5 hover:shadow-[0_25px_50px_rgba(6,68,105,0.25)] hover:border-white/[0.2] relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-secondary/10 to-tertiary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>
                        <div class="relative p-10">
                            <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                                <div class="md:w-1/2 flex justify-center">
                                    <div class="relative transform transition-transform duration-500 group-hover:scale-105">
                                        <div
                                            class="w-72 h-72 md:w-96 md:h-96 rounded-full border-4 border-gradient-to-r from-quaternary to-tertiary flex items-center justify-center overflow-hidden shadow-2xl">
                                            <img src="{{ Storage::url($esport->competition_logo) }}" alt="PES Game"
                                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        </div>
                                        <div
                                            class="absolute -bottom-6 -left-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                            <img src="{{ asset('images/messi.jpg') }}" alt="Messi"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <div
                                            class="absolute -top-6 -right-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                            <img src="{{ asset('images/ronaldo.jpg') }}" alt="Ronaldo"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>
                                <div class="md:w-1/2 text-white">
                                    <h1
                                        class="text-5xl md:text-6xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">
                                        {{ $esport->competition_name }}</h1>
                                    <p class="text-xl mb-8 leading-relaxed opacity-90">
                                        {{ $esport->competition_description }}
                                    </p>
                                    <ul class="space-y-6 text-lg">
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Prize
                                            Pool: Rp{{ number_format($esport->achievements->sum('achievement_price'),  0, ',', '.') }}</li>
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Format:
                                            1v1 Single Elimination</li>
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Registration
                                            Fee: Rp{{ number_format($esport->competition_fee, 0, ',', '.') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <h1 class="text-2xl font-semibold bg-clip-text text-transparent text-center bg-gradient-to-r from-tertiary to-quaternary">E-Sport Competition Coming Soon</h1>
                @endforelse
            </div>

            <!-- Non E-Sport Categories -->
            <div id="nonesportContent" class="my-0 hidden">
                <!-- UI/UX -->
                @forelse ($nonesports as $nonesport)
                    <div
                        class="bg-white/[0.03] backdrop-blur-lg rounded-3xl border border-white/[0.1] transition-all duration-400 hover:-translate-y-2.5 hover:shadow-[0_25px_50px_rgba(6,68,105,0.25)] hover:border-white/[0.2] relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-secondary/10 to-tertiary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>
                        <div class="relative p-10">
                            <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                                <div class="md:w-1/2 flex justify-center">
                                    <div class="relative transform transition-transform duration-500 group-hover:scale-105">
                                        <div
                                            class="w-72 h-72 md:w-96 md:h-96 rounded-full border-4 border-gradient-to-r from-quaternary to-tertiary flex items-center justify-center overflow-hidden shadow-2xl">
                                            <img src="{{ Storage::url($nonesport->competition_logo) }}" alt="UI/UX Design"
                                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        </div>
                                        <div
                                            class="absolute -bottom-6 -left-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                            <img src="{{ asset('images/figma.jpg') }}" alt="Figma"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <div
                                            class="absolute -top-6 -right-6 w-44 h-44 rounded-full border-4 border-tertiary overflow-hidden shadow-lg">
                                            <img src="{{ asset('images/design.jpg') }}" alt="Design"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>
                                <div class="md:w-1/2 text-white">
                                    <h1
                                        class="text-5xl md:text-6xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">
                                        {{ $nonesport->competition_name }}</h1>
                                    <p class="text-xl mb-8 leading-relaxed opacity-90">
                                        {{ $nonesport->competition_description }}
                                    </p>
                                    <ul class="space-y-6 text-lg">
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Prize
                                            Pool: Rp{{ number_format($nonesport->achievements->sum('achievement_price'), 0, ',', '.') }}</li>
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Team
                                            Size: 1-2 People</li>
                                        <li class="flex items-center gap-4"><span
                                                class="w-10 h-1 bg-gradient-to-r from-quaternary to-tertiary rounded-full"></span>Registration
                                            Fee: Rp{{ number_format($nonesport->competition_fee, 0, ',', '.') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <h1 class="text-2xl font-semibold bg-clip-text text-transparent text-center bg-gradient-to-r from-tertiary to-quaternary">Non-E-Sport Competition Coming Soon</h1>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        function switchTab(tab) {
            const esportContent = document.getElementById('esportContent');
            const nonesportContent = document.getElementById('nonesportContent');
            const esportTab = document.getElementById('esportTab');
            const nonesportTab = document.getElementById('nonesportTab');

            if (tab === 'esport') {
                esportContent.classList.remove('hidden');
                nonesportContent.classList.add('hidden');
                esportTab.classList.add('bg-gradient-to-br', 'from-[#064469]', 'to-[#5790ab]', 'text-white',
                    'shadow-[0_6px_20px_rgba(6,68,105,0.3)]');
                nonesportTab.classList.remove('bg-gradient-to-br', 'from-[#064469]', 'to-[#5790ab]', 'text-white',
                    'shadow-[0_6px_20px_rgba(6,68,105,0.3)]');
            } else {
                esportContent.classList.add('hidden');
                nonesportContent.classList.remove('hidden');
                esportTab.classList.remove('bg-gradient-to-br', 'from-[#064469]', 'to-[#5790ab]', 'text-white',
                    'shadow-[0_6px_20px_rgba(6,68,105,0.3)]');
                nonesportTab.classList.add('bg-gradient-to-br', 'from-[#064469]', 'to-[#5790ab]', 'text-white',
                    'shadow-[0_6px_20px_rgba(6,68,105,0.3)]');
            }
        }
    </script>
</div>
