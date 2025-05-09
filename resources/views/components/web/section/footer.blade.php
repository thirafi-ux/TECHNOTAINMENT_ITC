<footer id="footer" class="bg-gradient-to-r from-gray-900 to-gray-800 w-full">
    <div class="container mx-auto flex flex-col lg:flex-row justify-between py-6 sm:py-8 md:py-10 px-4 md:px-6 gap-8">
        <div class="w-full lg:w-1/3 flex flex-col items-center lg:items-start">
            <div class="flex justify-center space-x-3 sm:space-x-4 lg:justify-start">
                <div
                    class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-lg bg-gradient-to-r from-secondary to-tertiary hover:shadow-lg transition-shadow duration-300">
                    @if ($event && $event->event_logo)
                        <img src="{{ asset(Storage::url($event->event_logo)) }}" alt="Technotainment"
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover hover:opacity-90 transition-opacity duration-300"
                            onerror="this.onerror=null; this.src='{{ asset('images/logo_placeholder.png') }}';">
                    @else
                        <img src="{{ asset('images/ITC HD-01.png') }}" alt="ITC Logo"
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover hover:opacity-90 transition-opacity duration-300">
                    @endif
                </div>
                <span class="self-center text-lg sm:text-xl md:text-2xl font-bold text-white tracking-wide">
                    {{ $event ? $event->event_name . ' ' . $event->event_year : 'No Event' }}
                </span>
            </div>
            <div class="w-full text-justify lg:text-left mt-4">
                <p class="text-white text-sm sm:text-base px-2 lg:px-0 lg:pr-4">
                    {{ $event ? $event->event_about : '' }}
                </p>
            </div>
        </div>
        <div class="w-full lg:w-2/3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                <div class="text-center sm:text-left">
                    <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">LINKS</h2>
                    @if ($event && count($event->competitions) > 0)
                        <ul class="space-y-1 sm:space-y-2">
                            @foreach ($event->competitions as $competition)
                                @if ($competition->competition_status == 'active')
                                    <li>
                                        <a href="{{ url('/competition/' . $competition->slug) }}"
                                            class="text-gray-400 hover:text-white transition-all duration-300 hover:pl-2 text-xs sm:text-sm md:text-base">
                                            {{ $competition->competition_name }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <ul class="space-y-1 sm:space-y-2">
                            <li>
                                <a href="#"
                                    class="text-gray-400 hover:text-white transition-all duration-300 hover:pl-2 text-xs sm:text-sm md:text-base">
                                    Tidak ada Kompetisi
                                </a>
                            </li>
                        </ul>
                    @endif
                    <div class="mt-6 sm:hidden">
                        <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">Social Media</h2>
                        <div class="flex space-x-4 items-center justify-center sm:justify-start">
                            <a href="https://www.instagram.com/technotainment.itc" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.instagram width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                            <a href="https://www.youtube.com/@UKMFTITCTrunojoyo" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.youtube width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                            <a href="https://www.tiktok.com/@technotainment.itc" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.tiktok width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="text-center sm:text-left space-y-6">
                    <div class="hidden sm:block">
                        <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">Social Media</h2>
                        <div class="flex space-x-4 sm:space-x-5 items-center justify-center sm:justify-start">
                            <a href="https://www.instagram.com/technotainment.itc" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.instagram width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                            <a href="https://www.youtube.com/@UKMFTITCTrunojoyo" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.youtube width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                            <a href="https://www.tiktok.com/@technotainment.itc" target="_blank"
                                rel="noopener noreferrer"
                                class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <x-icons.tiktok width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </a>
                        </div>
                    </div>
                    <div>
                        <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">CONTACT US</h2>
                        <ul class="space-y-1 sm:space-y-2">
                            <li class="space-y-1 sm:space-y-2">
                                <a href="mailto:technotainment.itc@gmail.com"
                                    class="block text-gray-400 text-xs sm:text-sm md:text-base hover:text-white transition-all duration-300">
                                    technotainment.itc@gmail.com
                                </a>
                                <a href="tel:+6281352602516"
                                    class="block text-gray-400 text-xs sm:text-sm md:text-base hover:text-white transition-all duration-300">
                                    0813-5260-2516 (ZAKI)
                                </a>
                                <a href="tel:+6282331459862"
                                    class="block text-gray-400 text-xs sm:text-sm md:text-base hover:text-white transition-all duration-300">
                                    0823-3145-9862 (MARTHA)
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">PRESENTED BY</h2>
                        <div class="flex gap-2 sm:gap-3 items-center justify-center sm:justify-start">
                            <div class="block transform hover:scale-105 transition-transform duration-300">
                                <img src="{{ asset('images/logo_utm.png') }}" alt="UTM Logo"
                                    class="h-10 w-10 sm:h-12 sm:w-12 md:h-14 md:w-14 hover:opacity-90 transition-opacity duration-300"
                                    onerror="this.onerror=null; this.src='{{ asset('images/logo_placeholder.png') }}';">
                            </div>
                            <div
                                class="block transform hover:scale-105 transition-transform duration-300 h-10 w-10 sm:h-12 sm:w-12 md:h-14 md:w-14">
                                <img src="{{ asset('images/ITC HD-01.png') }}" alt="ITC Logo"
                                    class="hover:opacity-90 transition-opacity duration-300 w-full h-full object-cover"
                                    onerror="this.onerror=null; this.src='{{ asset('images/logo_placeholder.png') }}';">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="py-4 sm:py-6 md:py-8 text-xs sm:text-sm text-center text-gray-400 border-t border-gray-800">
        <p class="px-4">© {{ $event ? Str::upper($event->event_name) . ' ' . $event->event_year . ' | ' : '' }}UKMFT
            - Information Technology Center UTM</p>
    </div>
</footer>
