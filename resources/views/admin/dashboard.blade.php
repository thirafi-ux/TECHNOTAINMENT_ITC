@props([
    'menu' => [
        [
            'icon' => 'components.icons.dashboard',
            'name' => 'Dashboard',
            'link' => route('dashboard'),
        ],
        [
            'icon' => 'components.icons.event',
            'name' => 'Events',
            'link' => route('events.index'),
        ],
        [
            'icon' => 'components.icons.competition',
            'name' => 'Competitions',
            'link' => route('competitions.index'),
        ],
        [
            'icon' => 'components.icons.timeline',
            'name' => 'Timelines',
            'link' => route('timelines.index'),
        ],
        [
            'icon' => 'components.icons.achievement',
            'name' => 'Achievements',
            'link' => route('achievements.index'),
        ],
        [
            'icon' => 'components.icons.sponsor',
            'name' => 'Sponsors',
            'link' => route('sponsors.index'),
        ],
        [
            'icon' => 'components.icons.medpart',
            'name' => 'Media Partner',
            'link' => route('media-partners.index'),
        ],
    ],
])

<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-[#f0f0ff] md:rounded-tl-3xl p-5 z-10 flex flex-col">
            <x-admin.header header="Dashboard" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:h-1/2">
                <div class="w-full md:h-full bg-white shadow-lg rounded-md p-7 relative overflow-hidden">
                    <h2 class="text-3xl font-bold text-blue-secondary mt-3">Welcome to Dashboard 🚀</h2>
                    <p class="text-neutral-500 mt-5 md:w-1/2">
                        Lorem ipsum dolor sit amet consectetur adipisicing
                        elit.
                        Laborum quos nostrum natus, molestiae
                        incidunt quisquam
                    </p>
                    <button class="mt-10">
                        <a href="{{ route('events.index') }}"
                            class="bg-blue-quinary mt-10 py-2 px-3 rounded-md text-blue-secondary font-semibold transition-all duration-200">
                            Get Started
                        </a>
                    </button>
                    <img class="w-full md:w-1/2 md:absolute -bottom-10 -right-12 mt-5" src="{{ asset('undraw_firmware_3fxd.png') }}"
                        alt="undraw firmware">
                </div>
                <div class="grid grid-cols-2 h-1/2 md:h-full gap-4">
                    <div class="w-full h-full bg-white shadow-lg rounded-md flex gap-3 p-3">
                        <div class="flex justify-center items-center">
                            <x-icons.event width="48" height="48" />
                        </div>
                        <div class="flex flex-col gap-1 justify-center">
                            <p class="text-sm text-gray-500">Total Events</p>
                            <h2 class="text-2xl font-bold">Events</h2>
                        </div>
                        <div></div>
                    </div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                </div>
            </div>
            <div
                class="w-full justify-center sm:justify-normal grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 pt-10 gap-6">
                @foreach ($menu as $item)
                    <a href="{{ $item['link'] }}" class="hover:scale-110 duration-200">
                        <div
                            class="w-full h-32 bg-white shadow-lg rounded-lg flex flex-col justify-between text-center p-4">
                            <div class="w-20 h-w-20 mx-auto flex justify-center items-center">
                                @include($item['icon'], [
                                    'width' => '48',
                                    'height' => '48',
                                ])
                            </div>
                            <p>{{ $item['name'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </main>
    </section>
</x-layout>
