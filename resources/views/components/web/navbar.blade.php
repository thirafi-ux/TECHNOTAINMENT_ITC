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
                <nav class="hidden md:ml-6 md:flex md:space-x-8">
                    <a href="#home" data-section="home"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        Home
                    </a>
                    <a href="#about" data-section="about"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        About
                    </a>

                    <!-- Dropdown Menu -->
                    <div class="relative group">
                        <button
                            class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                            Competition
                        </button>
                        <div
                            class="absolute left-0 mt-2 w-40 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="#esport" class="dropdown-item block px-4 py-2 text-gray-700 hover:bg-gray-200 transition-colors duration-300">
                                E-Sport
                            </a>
                            <a href="#non-esport" class="dropdown-item block px-4 py-2 text-gray-700 hover:bg-gray-200 transition-colors duration-300">
                                Non E-Sport
                            </a>
                        </div>
                    </div>

                    <a href="#announcement"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        Announcement
                    </a>
                    <a href="#contact"
                        class="nav-link flex items-center p-1 border-b-2 border-transparent text-sm font-medium text-quaternary hover:text-quinary transition-all duration-300 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-quaternary hover:after:w-full after:transition-all">
                        Contact
                    </a>
                </nav>
            </div>
            <div class="hidden md:flex items-center">
                <a href="#register"
                    class="nav-link items-center px-6 py-2 border-2 border-quaternary text-sm font-medium rounded-full shadow-sm text-quaternary hover:text-secondary hover:bg-quaternary transition-all duration-300 transform">
                    Registration
                </a>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</div>
