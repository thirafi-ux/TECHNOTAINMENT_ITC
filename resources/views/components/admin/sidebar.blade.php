@props([
    'menu' => [
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard-icon lucide-layout-dashboard"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>',
            'name' => 'Dashboard',
            'link' => route('dashboard'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar1-icon lucide-calendar-1"><path d="M11 14h1v4"/><path d="M16 2v4"/><path d="M3 10h18"/><path d="M8 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>',
            'name' => 'Events',
            'link' => route('events.index'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-brain-circuit-icon lucide-brain-circuit"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"/><path d="M9 13a4.5 4.5 0 0 0 3-4"/><path d="M6.003 5.125A3 3 0 0 0 6.401 6.5"/><path d="M3.477 10.896a4 4 0 0 1 .585-.396"/><path d="M6 18a4 4 0 0 1-1.967-.516"/><path d="M12 13h4"/><path d="M12 18h6a2 2 0 0 1 2 2v1"/><path d="M12 8h8"/><path d="M16 8V5a2 2 0 0 1 2-2"/><circle cx="16" cy="13" r=".5"/><circle cx="18" cy="3" r=".5"/><circle cx="20" cy="21" r=".5"/><circle cx="20" cy="8" r=".5"/></svg>',
            'name' => 'Competitions',
            'link' => route('competitions.index'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-timer-icon lucide-timer"><line x1="10" x2="14" y1="2" y2="2"/><line x1="12" x2="15" y1="14" y2="11"/><circle cx="12" cy="14" r="8"/></svg>',
            'name' => 'Timelines',
            'link' => route('timelines.index'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award-icon lucide-award"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg>',
            'name' => 'Achievements',
            'link' => route('achievements.index'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square-quote-icon lucide-message-square-quote"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 12a2 2 0 0 0 2-2V8H8"/><path d="M14 12a2 2 0 0 0 2-2V8h-2"/></svg>',
            'name' => 'Sponsors',
            'link' => route('sponsors.index'),
        ],
        [
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-boom-box-icon lucide-boom-box"><path d="M4 9V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M8 8v1"/><path d="M12 8v1"/><path d="M16 8v1"/><rect width="20" height="12" x="2" y="9" rx="2"/><circle cx="8" cy="15" r="2"/><circle cx="16" cy="15" r="2"/></svg>',
            'name' => 'Media Partner',
            'link' => route('media-partners.index'),
        ],
    ],
])

<button
    class="fixed z-20 bottom-5 left-5 md:hidden group peer/toggle cursor-pointer w-12 h-12 rounded-full bg-white shadow-lg flex flex-col justify-center items-center gap-[10px]">
    <span
        class="w-9 group-focus:translate-x-[6px] h-[2px] transition-all duration-200 bg-black block origin-top-left group-focus:rotate-[45deg]"></span>
    <span class="w-9 h-[2px] bg-black block group-focus:scale-0 transition-all duration-200"></span>
    <span
        class="w-9 group-focus:translate-x-[6px] h-[2px] transition-all duration-200 bg-black block origin-bottom-left group-focus:rotate-[-45deg]"></span>
</button>

<div class="z-30 md:z-0 group fixed peer-focus/toggle:translate-x-0 -translate-x-full md:translate-x-0 md:sticky top-0 w-80 md:w-20 md:hover:w-80 transition-all duration-500 bg-white h-fit">
    <aside
        class="p-5 flex flex-col justify-between h-screen bg-white w-80 md:w-20 hover:w-80 transition-all duration-500">
        <div class="flex flex-col gap-10">
            <a class="flex gap-2 items-center" href="{{ route('dashboard') }}">
                <div class="p-2 rounded-md bg-neutral-300">
                    <svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-house-icon lucide-house">
                        <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                        <path
                            d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    </svg>
                </div>
                <p
                    class="text-black text-lg md:opacity-0 group-hover:opacity-100 transition-all duration-200 md:-translate-x-5 group-hover:translate-x-0 hover:translate-x-2 font-semibold">
                    Technotaiment
                </p>
            </a>
            <div class="flex flex-col gap-4">
                @foreach ($menu as $item)
                    <a href="{{ $item['link'] }}"
                        class="block hover:bg-neutral-400 hover:scale-110 duration-200 rounded-md">
                        <div class="flex gap-2 items-center w-40">
                            <div class="p-2 rounded-md bg-neutral-300">
                                {!! $item['icon'] !!}
                            </div>
                            <p
                                class="text-black md:opacity-0 group-hover:opacity-100 transition-all duration-200 md:-translate-x-5 group-hover:translate-x-0 hover:translate-x-2">
                                {{ $item['name'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="flex flex-col justify-center">
            <a onclick="event.preventDefault(); document.getElementById('logout').submit()"
                class="block hover:bg-neutral-400 hover:scale-110 duration-200 rounded-md">
                <div class="flex gap-2 items-center w-40">
                    <div class="p-2 rounded-md bg-neutral-300">
                        <svg class="block mx-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-log-out-icon lucide-log-out">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                    </div>
                    <p
                        class="cursor-pointer text-black md:opacity-0 group-hover:opacity-100 transition-all duration-200 md:-translate-x-5 group-hover:translate-x-0 hover:translate-x-2">
                        Logout
                    </p>
                </div>
                <form action="{{ route('logout') }}" method="POST" id="logout">
                    @csrf
                    @method('delete')
                </form>
            </a>
        </div>
    </aside>
</div>
