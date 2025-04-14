    <style>
        .slide-in {
            transform: translateX(0);
            transition: transform 0.3s ease-in-out;
        }

        .slide-out {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
    </style>
    <div class="bg-quinary">
        <!-- Sidebar -->
        <div id="sidebar"
            class="fixed top-0 left-0 h-full w-64 bg-primary text-quinary shadow-lg slide-out z-50 md:hidden">
            <div class="p-4 flex justify-between items-center border-b border-tertiary">
                <h2 class="text-lg font-bold">Menu</h2>
                <button id="closeSidebar" class="text-2xl">&times;</button>
            </div>
            <nav class="flex flex-col p-4 space-y-3">
                <a href="#home" class="sidebar-link flex items-center p-2 rounded-md hover:bg-tertiary">Home</a>
                <a href="#about" class="sidebar-link flex items-center p-2 rounded-md hover:bg-tertiary">About</a>

                <!-- Dropdown Competition -->
                <div class="relative">
                    <button id="dropdownToggle"
                        class="flex justify-between items-center w-full p-2 rounded-md hover:bg-tertiary">
                        Competition
                        <span id="dropdownIcon">▼</span>
                    </button>
                    <div id="dropdownMenu" class="hidden flex-col mt-2 space-y-2 pl-4">
                        <a href="#esport"
                            class="flex items-center p-2 rounded-md bg-secondary hover:bg-tertiary">E-Sport</a>
                        <a href="#non-esport"
                            class="flex items-center p-2 rounded-md bg-secondary hover:bg-tertiary">Non E-Sport</a>
                    </div>
                </div>

                <a href="#announcement"
                    class="sidebar-link flex items-center p-2 rounded-md hover:bg-tertiary">Announcement</a>
                <a href="#contact" class="sidebar-link flex items-center p-2 rounded-md hover:bg-tertiary">Contact</a>
            </nav>
        </div>

        <!-- Top Bar -->
        <div class="bg-secondary p-4 flex justify-between items-center md:hidden shadow-md">
            <h1 class="text-quinary font-bold text-xl">TECHNO 25</h1>
            <button id="openSidebar" class="text-quinary text-2xl">&#9776;</button>
        </div>
    </div>


    <!-- Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const dropdownToggle = document.getElementById('dropdownToggle');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const dropdownIcon = document.getElementById('dropdownIcon');

        openSidebar.addEventListener('click', () => {
            sidebar.classList.remove('slide-out');
            sidebar.classList.add('slide-in');
        });

        closeSidebar.addEventListener('click', () => {
            sidebar.classList.remove('slide-in');
            sidebar.classList.add('slide-out');
        });

        dropdownToggle.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
            dropdownIcon.textContent = dropdownMenu.classList.contains('hidden') ? '▼' : '▲';
        });


    </script>
