<footer id="footer" class="bg-gradient-to-r from-gray-900 to-gray-800">
    <div
        class="flex flex-col justify-between py-6 sm:py-8 md:py-12 mx-auto space-y-6 sm:space-y-8 gap-4 sm:gap-6 lg:flex-row lg:space-y-0 px-4 md:px-6">
        <div class="lg:w-1/3 flex flex-col items-center sm:items-start">
            <div class="flex justify-center space-x-3 sm:space-x-4 lg:justify-start">
                <div
                    class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-lg bg-gradient-to-r from-secondary to-tertiary hover:shadow-lg transition-shadow duration-300">
                    @if ($event)
                        <img src="{{ Storage::url($event->event_logo) }}" alt="Technotainment"
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover hover:opacity-90 transition-opacity duration-300">
                    @endif
                </div>
                <span
                    class="self-center text-lg sm:text-xl md:text-2xl font-bold text-white tracking-wide">{{ $event ? $event->event_name . ' ' . $event->event_year : 'No Event' }}</span>
            </div>
            <div class="lg:max-w-72 text-justify sm:text-left">
                <p class="text-white text-sm sm:text-base mt-4 px-4 sm:px-0 sm:pr-4 lg:max-w-72">
                    {{ $event ? $event->event_about : '' }}
                </p>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:w-2/3">
            <div class="text-center sm:text-left">
                <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">LINKS</h2>
                @if ($event)
                    <ul class="space-y-1 sm:space-y-2">
                        @foreach ($event->competitions as $competition)
                            @if ($competition->competition_status == 'active')
                                <li>
                                    <a href="{{ '/competition/' . $competition->slug }}"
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
            </div>
            <div class="text-center sm:text-left">
                <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">PRESENTED BY</h2>
                <div class="flex gap-2 sm:gap-3 items-center justify-center sm:justify-start">
                    <div class="block transform hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('images/logo_utm.png') }}" alt="ITC Logo"
                            class="h-10 w-10 sm:h-14 sm:w-14 md:h-16 md:w-16 hover:opacity-90 transition-opacity duration-300">
                    </div>
                    <div
                        class="block transform hover:scale-105 transition-transform duration-300 h-10 w-10 sm:h-14 sm:w-14 md:h-16 md:w-16">
                        <img src="{{ asset('images/ITC HD-01.png') }}" alt="UTM Logo"
                            class="hover:opacity-90 transition-opacity duration-300 w-full h-full object-cover">
                    </div>
                </div>
            </div>
            <div
                class="text-center sm:text-left md:col-span-1 col-span-2 sm:col-span-2 space-y-4 sm:space-y-6 md:space-y-4">
                <div>
                    <h2 class="mb-3 sm:mb-4 text-sm font-bold text-white uppercase tracking-wider">Social Media</h2>
                    <div class="flex space-x-4 sm:space-x-6 items-center justify-center sm:justify-start">
                        <a href="https://www.instagram.com/technotainment.itc" target="_blank"
                            class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <x-icons.instagram width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                        </a>
                        <a href="https://www.youtube.com/@UKMFTITCTrunojoyo" target="_blank"
                            class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <x-icons.youtube width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                        </a>
                        <a href="https://www.tiktok.com/@technotainment.itc" target="_blank"
                            class="text-gray-400 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <x-icons.tiktok width="24" height="24" class="w-5 h-5 sm:w-6 sm:h-6" />
                        </a>
                    </div>
                </div>
                <div class="text-center sm:text-left">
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
            </div>
        </div>
    </div>
    <div class="py-4 sm:py-6 md:py-8 text-xs sm:text-sm text-center text-gray-400 border-t border-gray-800">
        <p class="px-4">© {{ $event ? Str::upper($event->event_name) . ' ' . $event->event_year . ' | ' : '' }}UKMFT -
            Information Technology Center UTM</p>
    </div>
</footer>
