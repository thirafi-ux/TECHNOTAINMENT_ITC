@props([
    'header' => null,
])

<header class="sticky top-0 w-full z-10 h-16 px-4 mb-3 bg-white shadow-lg rounded-md flex justify-between items-center">
    <h2 class="text-2xl font-bold">{{ $header }}</h2>
    <div class="flex gap-5 items-center">
        <div class="w-10 h-10 rounded-full bg-blue-tertiary"></div>
    </div>
</header>
