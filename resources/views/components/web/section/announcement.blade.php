@props(['announcement'])

<div id="announcement" class="relative pb-24 pt-8 md:pt-12 lg:pt-24 bg-gradient-to-br from-primary to-secondary p">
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

        @if($announcement->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($announcement as $anc)
                    <div
                        class="group bg-white/[0.03] backdrop-blur-lg rounded-3xl border border-white/[0.1] transition-all duration-400 hover:-translate-y-2 hover:shadow-[0_25px_50px_rgba(6,68,105,0.25)] hover:border-white/[0.2] overflow-hidden flex flex-col justify-between">
                        <div class="px-8 pt-8">
                            <div class="h-48 w-full overflow-hidden">
                                @if($anc->announcement_photo)
                                    <img src="{{ Storage::url($anc->announcement_photo) }}" alt="Announcement 1"
                                        class="w-full h-full object-cover rounded-t-2xl transition-transform duration-700 group-hover:scale-110">
                                @endif
                            </div>
                            <div class="flex items-center my-4">
                                <span
                                    class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-quaternary/10 text-quaternary backdrop-blur-xl">
                                    {{ $anc->competition->competition_name }}
                                </span>
                                <span class="ml-2 text-sm text-quinary">
                                    15 Jan 2024
                                </span>
                            </div>
                            <h3
                                class="text-xl font-bold text-quaternary mb-3 group-hover:text-quinary group-hover:underline transition-colors duration-300">
                                {{ $anc->announcement_title }}
                            </h3>
                        </div>
                        <div class="px-8 pb-8 mt-4">
                            <a href="#"
                                class="inline-flex items-center px-6 py-3 rounded-full bg-gradient-to-r from-quaternary to-tertiary hover:from-tertiary hover:to-quaternary text-primary font-semibold transition-all duration-300 transform group-hover:scale-105">
                                Read More
                            <svg class="w-5 h-5 ml-2 transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <h1 class="text-2xl font-semibold bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">No Announcements</h1>
        @endif
    </div>
</div>
