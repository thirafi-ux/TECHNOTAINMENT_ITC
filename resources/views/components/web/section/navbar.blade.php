<div
    class="bg-gradient-to-r from-secondary via-secondary to-[#2a2a3a] shadow-lg sticky top-0 z-50 transition-all duration-300">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex items-center group">
                    <h1 class="text-quinary font-bold transform group-hover:scale-105 transition-transform duration-300">
                        TECHNO
                    </h1>
                    <span
                        class="text-quaternary font-bold transform group-hover:scale-105 transition-transform duration-300">25</span>
                </div>
                <nav class="hidden md:ml-6 md:flex md:space-x-4 lg:space-x-8">
                    <a href="#home" data-section="home"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        Home
                    </a>
                    @if($event)
                        <a href="#about" data-section="about"
                            class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                            About
                        </a>
                        <a href="#competition" data-section="competition"
                            class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                            Competition
                        </a>
                        <a href="#announcement"
                            class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                            Announcement
                        </a>
                    @endif
                    <a href="#footer"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        Contact
                    </a>
                </nav>
            </div>
            <div class="hidden md:flex items-center">
                @if($event)
                    <a href="#competition" data-section="competition"
                        class="nav-link items-center p-2 lg:px-6 lg:py-2 border-2 border-quaternary text-sm font-medium rounded-full shadow-sm text-quaternary hover:text-secondary hover:bg-quaternary transition-all duration-300 transform">
                        Daftar Sekarang
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.nav-link').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const sectionId = this.getAttribute('data-section');
                const element = document.getElementById(sectionId);

                if (element) {
                    element.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</div>
