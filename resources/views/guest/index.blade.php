<x-layout>
    <x-web.section.navbar />
    <x-web.section.hero :mediaPartners="$mediaPartners" :event="$event" :sponsors="$sponsors" />
    <x-web.section.about :event="$event" />
    <x-web.section.competition :esports="$esports" :nonesports="$nonesports" />
    <x-web.section.footer />
</x-layout>
