@props([
    'menu' => [
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard-icon lucide-layout-dashboard"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>',
            'name' => 'Dashboard',
            'link' => route('dashboard'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar1-icon lucide-calendar-1"><path d="M11 14h1v4"/><path d="M16 2v4"/><path d="M3 10h18"/><path d="M8 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>',
            'name' => 'Events',
            'link' => route('events.index'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-brain-circuit-icon lucide-brain-circuit"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"/><path d="M9 13a4.5 4.5 0 0 0 3-4"/><path d="M6.003 5.125A3 3 0 0 0 6.401 6.5"/><path d="M3.477 10.896a4 4 0 0 1 .585-.396"/><path d="M6 18a4 4 0 0 1-1.967-.516"/><path d="M12 13h4"/><path d="M12 18h6a2 2 0 0 1 2 2v1"/><path d="M12 8h8"/><path d="M16 8V5a2 2 0 0 1 2-2"/><circle cx="16" cy="13" r=".5"/><circle cx="18" cy="3" r=".5"/><circle cx="20" cy="21" r=".5"/><circle cx="20" cy="8" r=".5"/></svg>',
            'name' => 'Competitions',
            'link' => route('competitions.index'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-timer-icon lucide-timer"><line x1="10" x2="14" y1="2" y2="2"/><line x1="12" x2="15" y1="14" y2="11"/><circle cx="12" cy="14" r="8"/></svg>',
            'name' => 'Timelines',
            'link' => route('timelines.index'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award-icon lucide-award"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg>',
            'name' => 'Achievements',
            'link' => route('achievements.index'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square-quote-icon lucide-message-square-quote"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 12a2 2 0 0 0 2-2V8H8"/><path d="M14 12a2 2 0 0 0 2-2V8h-2"/></svg>',
            'name' => 'Sponsors',
            'link' => route('sponsors.index'),
        ],
        [
            'icon' =>
                '<svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-boom-box-icon lucide-boom-box"><path d="M4 9V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M8 8v1"/><path d="M12 8v1"/><path d="M16 8v1"/><rect width="20" height="12" x="2" y="9" rx="2"/><circle cx="8" cy="15" r="2"/><circle cx="16" cy="15" r="2"/></svg>',
            'name' => 'Media Partner',
            'link' => route('media-partners.index'),
        ],
    ],
])

<x-layout>
    <section class="flex bg-white">
        <x-admin.sidebar />
        <main class="w-full bg-neutral-100 rounded-tl-3xl p-5 z-10 flex flex-col">
            <x-admin.header header="Dashboard" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:h-1/2">
                <div class="w-full h-screen md:h-full bg-white shadow-lg rounded-md"></div>
                <div class="grid grid-cols-2 h-screen md:h-full gap-4">
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                    <div class="w-full h-full bg-white shadow-lg rounded-md"></div>
                </div>
            </div>
            <div class="w-full justify-center sm:justify-normal grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 pt-10 gap-6">
                @foreach ($menu as $item)
                    <a href="{{ $item['link'] }}" class="hover:scale-110 duration-200">
                        <div class="w-full h-32 bg-white shadow-lg rounded-lg flex flex-col justify-between text-center p-4">
                            <div class="w-20 h-w-20 mx-auto">
                                {!! $item['icon'] !!}
                            </div>
                            <p>{{ $item['name'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </main>
    </section>
</x-layout>
