@props(['announcement'])
<div id="announcement" class="relative pb-24 pt-8 md:pt-12 lg:pt-24 bg-gradient-to-br from-primary to-secondary">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 relative pt-12">
            <span
                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/3 text-[40px] sm:text-[60px] md:text-[p65x] lg:text-[100px] xl:text-[120px] text-transparent bg-clip-text bg-gradient-to-r from-secondary via-tertiary to-quaternary font-black italic transform -rotate-3 select-none tracking-wider">ANNOUNCEMENTS</span>
            <h2
                class="relative font-extrabold text-quaternary/85 -translate-y-8 sm:-translate-y-2 md:-translate-y-0 lg:translate-y-4 text-2xl sm:text-3xl md:text-5xl lg:text-6xl mb-6 tracking-tighter drop-shadow-lg">
                Latest Updates</h2>
            <div
                class="w-40 h-2 bg-gradient-to-r from-secondary via-tertiary to-quaternary mx-auto rounded-full animate-pulse shadow-glow">
            </div>
        </div>

        @if ($announcement->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $latestAnnouncements = $announcement->groupBy('competition_id')->map(function ($group) {
                        return $group->sortByDesc('created_at')->first();
                    });
                @endphp
                @foreach ($latestAnnouncements as $anc)
                    <div
                        class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-white/[0.05] to-white/[0.02] backdrop-blur-lg border border-white/10 hover:border-white/20 transition-all duration-500 hover:shadow-2xl hover:shadow-quaternary/20">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-quaternary/10 to-tertiary/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>

                        <div class="relative p-6">
                            @if ($anc->announcement_photo)
                                <div class="aspect-[16/9] mb-6 overflow-hidden rounded-2xl">
                                    <img src="{{ Storage::url($anc->announcement_photo) }}"
                                        alt="{{ $anc->announcement_title }}" onclick="openModal(this.src)"
                                        class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-110 cursor-pointer">
                                </div>
                            @endif

                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span
                                        class="px-4 py-1.5 rounded-full text-sm font-medium bg-quaternary/15 text-quaternary backdrop-blur-xl border border-quaternary/20">
                                        {{ $anc->competition->competition_name }}
                                    </span>
                                    <time class="text-sm text-quinary/80 font-medium">
                                        {{ $anc->created_at->format('d M Y') }}
                                    </time>
                                </div>

                                <h3
                                    class="text-xl font-bold text-quaternary group-hover:text-quinary transition-colors duration-300">
                                    {{ $anc->announcement_title }}
                                </h3>
                                <p class="text-quinary/80 text-sm">
                                    {{ Str::limit($anc->announcement_description) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center p-8">
                <h1
                    class="text-2xl font-semibold bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary animate-pulse">
                    Tidak ada pengumuman
                </h1>
            </div>
        @endif
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="relative max-w-7xl mx-auto p-4 w-full">
            <button onclick="closeModal()"
                class="absolute top-2 right-2 text-white/80 hover:text-white z-50 bg-black/20 rounded-full p-2 backdrop-blur-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
            <img id="modalImage" class="max-h-[80vh] w-auto mx-auto object-contain rounded-lg shadow-2xl">
        </div>
    </div>

    <script>
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');

        function openModal(imgSrc) {
            modal.style.display = 'flex';
            modalImg.src = imgSrc;
            document.body.style.overflow = 'hidden';

            modal.style.opacity = '0';
            modal.offsetHeight;
            modal.style.transition = 'opacity 0.3s ease-out';
            modal.style.opacity = '1';
        }

        function closeModal() {
            modal.style.opacity = '0';
            document.body.style.overflow = '';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Tutup modal saat klik di luar gambar
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeModal();
            }
        });
    </script>
</div>
