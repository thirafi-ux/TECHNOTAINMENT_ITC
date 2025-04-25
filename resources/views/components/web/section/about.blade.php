@props(['event'])

<div id="about" class="relative py-20 bg-gradient-to-b from-secondary to-primary overflow-x-hidden">
    <!-- Gradient Elements -->
    <div class="absolute inset-0 overflow-hidden
    after:w-full after:h-10 after:absolute after:bottom-0 after:bg-gradient-to-t from-black/30 to-transparent
    before:w-full before:h-10 before:absolute before:top-0 before:bg-gradient-to-b">
        <div
            class="absolute top-0 right-0 w-64 md:w-96 h-64 md:h-96 bg-tertiary/10 rounded-full filter blur-3xl transform translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 left-0 w-64 md:w-96 h-64 md:h-96 bg-quaternary/10 rounded-full filter blur-3xl transform -translate-x-1/2 translate-y-1/2">
        </div>
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-20 relative">
            <span
                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 text-6xl md:text-8xl text-tertiary/5 select-none font-black">ABOUT</span>
            <h2 class="text-tertiary font-bold text-4xl md:text-5xl mb-6">About {{ Str::upper($event->event_name) }}</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-tertiary to-quaternary mx-auto mb-6"></div>
            <p class="text-quinary text-lg max-w-2xl mx-auto">
                {{ $event->event_about }}
            </p>
        </div>
    </div>
</div>