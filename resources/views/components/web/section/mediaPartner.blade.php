@props(['mediaPartners'])

<div class="w-full max-w-5xl mx-auto relative">
    <!-- Media Partners -->
    <div class="mb-16 relative">
        <div class="absolute inset-0 bg-gradient-to-r from-tertiary/10 to-quaternary/10 blur-3xl -z-10"></div>
        <h3 class="text-2xl font-bold text-white mb-12">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">
                {{ '<Media Partners />' }}
            </span>
        </h3>
        <div class="flex flex-wrap justify-center gap-4">
            <div class="group">
                <div class="w-[150px] h-[150px] relative [perspective:1000px]">
                    <div
                        class="w-full h-full relative [clip-path:polygon(50%_0%,100%_25%,100%_75%,50%_100%,0%_75%,0%_25%)] bg-white/5 backdrop-blur-md p-6 group-hover:bg-white/10 transition-all duration-300 hover:[transform:translateZ(20px)]">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <img src="{{ asset('images/teknik.png') }}" alt="Media Partner"
                                class="h-20 w-auto mx-auto group-hover:scale-110 transition-all duration-300">
                        </div>
                    </div>
                </div>
            </div>
            <div class="group">
                <div class="w-[150px] h-[150px] relative [perspective:1000px]">
                    <div
                        class="w-full h-full relative [clip-path:polygon(50%_0%,100%_25%,100%_75%,50%_100%,0%_75%,0%_25%)] bg-white/5 backdrop-blur-md p-6 group-hover:bg-white/10 transition-all duration-300 hover:[transform:translateZ(20px)]">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <img src="{{ asset('images/Logo-UTM.png') }}" alt="Media Partner"
                                class="h-20 w-auto mx-auto group-hover:scale-110 transition-all duration-300">
                        </div>
                    </div>
                </div>
            </div>
            @forelse ($mediaPartners as $mediaPartner)
                <div class="group" title="{{ $mediaPartner->media_partner_name }}">
                    <div class="w-[150px] h-[150px] relative [perspective:1000px]">
                        <div
                            class="w-full h-full relative [clip-path:polygon(50%_0%,100%_25%,100%_75%,50%_100%,0%_75%,0%_25%)] bg-white/5 backdrop-blur-md p-6 group-hover:bg-white/10 transition-all duration-300 hover:[transform:translateZ(20px)]">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <img src="{{ Storage::url($mediaPartner->media_partner_logo) }}" alt="{{ $mediaPartner->media_partner_name }}"
                                    class="h-20 w-auto mx-auto group-hover:scale-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <h1 class="text-2xl font-semibold bg-clip-text text-transparent bg-gradient-to-r from-tertiary to-quaternary">No Media Partners</h1>
            @endforelse
        </div>
    </div>

    <!-- Sponsorship Section -->
    <div class="relative">
        <div class="absolute inset-0 bg-gradient-to-r from-quaternary/20 to-tertiary/20 blur-3xl -z-10 animate-pulse">
        </div>
        <h3 class="text-2xl font-bold text-white mb-8 inline-block">
            <span class="relative">
                <span class="absolute -inset-1 bg-gradient-to-r from-tertiary to-quaternary blur-lg opacity-50"></span>
                <span class="relative">Sponsored By</span>
            </span>
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="group">
                <div class="relative h-40 [perspective:2000px] cursor-pointer">
                    <div
                        class="absolute inset-0 transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-lg rounded-xl p-6 [backface-visibility:hidden]">
                            <img src="{{ asset('images/teknik.png') }}" alt="Sponsor"
                                class="w-full h-full object-contain">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-tertiary/20 to-quaternary/20 backdrop-blur-xl rounded-xl p-6 [transform:rotateY(180deg)] [backface-visibility:hidden]">
                            <div class="flex items-center justify-center h-full">
                                <p class="text-white text-center">Fakultas Teknik Anjay</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="group">
                <div class="relative h-40 [perspective:2000px] cursor-pointer">
                    <div
                        class="absolute inset-0 transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-lg rounded-xl p-6 [backface-visibility:hidden]">
                            <img src="{{ asset('images/teknik.png') }}" alt="Sponsor"
                                class="w-full h-full object-contain">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-tertiary/20 to-quaternary/20 backdrop-blur-xl rounded-xl p-6 [transform:rotateY(180deg)] [backface-visibility:hidden]">
                            <div class="flex items-center justify-center h-full">
                                <p class="text-white text-center">Fakultas Teknik Anjay</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="group">
                <div class="relative h-40 [perspective:2000px] cursor-pointer">
                    <div
                        class="absolute inset-0 transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-lg rounded-xl p-6 [backface-visibility:hidden]">
                            <img src="{{ asset('images/teknik.png') }}" alt="Sponsor"
                                class="w-full h-full object-contain">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-tertiary/20 to-quaternary/20 backdrop-blur-xl rounded-xl p-6 [transform:rotateY(180deg)] [backface-visibility:hidden]">
                            <div class="flex items-center justify-center h-full">
                                <p class="text-white text-center">Fakultas Teknik Anjay</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="group">
                <div class="relative h-40 [perspective:2000px] cursor-pointer">
                    <div
                        class="absolute inset-0 transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-lg rounded-xl p-6 [backface-visibility:hidden]">
                            <img src="{{ asset('images/teknik.png') }}" alt="Sponsor"
                                class="w-full h-full object-contain">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-tertiary/20 to-quaternary/20 backdrop-blur-xl rounded-xl p-6 [transform:rotateY(180deg)] [backface-visibility:hidden]">
                            <div class="flex items-center justify-center h-full">
                                <p class="text-white text-center">Fakultas Teknik Anjay</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
