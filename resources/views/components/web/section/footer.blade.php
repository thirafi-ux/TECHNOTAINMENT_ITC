<footer class="bg-gradient-to-r from-gray-900 to-gray-800">
    <div class="container flex flex-col justify-between py-12 mx-auto space-y-8 lg:flex-row lg:space-y-0 px-6">
        <div class="lg:w-1/3">
            <div class="flex justify-center space-x-3 lg:justify-start group">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-r from-purple-600 to-blue-500 group-hover:from-purple-500 group-hover:to-blue-400 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor"
                        class="flex-shrink-0 w-6 h-6 text-white">
                        <path
                            d="M18.266 26.068l7.839-7.854 4.469 4.479c1.859 1.859 1.859 4.875 0 6.734l-1.104 1.104c-1.859 1.865-4.875 1.865-6.734 0zM30.563 2.531l-1.109-1.104c-1.859-1.859-4.875-1.859-6.734 0l-6.719 6.734-6.734-6.734c-1.859-1.859-4.875-1.859-6.734 0l-1.104 1.104c-1.859 1.859-1.859 4.875 0 6.734l6.734 6.734-6.734 6.734c-1.859 1.859-1.859 4.875 0 6.734l1.104 1.104c1.859 1.859 4.875 1.859 6.734 0l21.307-21.307c1.859-1.859 1.859-4.875 0-6.734z">
                        </path>
                    </svg>
                </div>
                <span class="self-center text-2xl font-bold text-white">TECHNOTAINMENT25</span>
            </div>
        </div>
        <div class="grid grid-cols-2 text-sm gap-x-8 gap-y-8 lg:w-2/3 sm:grid-cols-4">
            <div>
                <h2 class="mb-6 text-sm font-bold text-white uppercase tracking-wider">LINKS</h2>
                <ul class="space-y-3">
                    <li>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors duration-300">Documentation</a>
                    </li>
                    <li>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors duration-300">Components</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-bold text-white uppercase tracking-wider">Company</h2>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">About
                            Us</a>
                    </li>
                    <li>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors duration-300">Careers</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-bold text-white uppercase tracking-wider">Legal</h2>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Privacy
                            Policy</a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Terms
                            &amp; Conditions</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-bold text-white uppercase tracking-wider">Social Media</h2>
                <div class="flex space-x-4 items-center">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <x-icons.instagram width="24" height="24" />
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <x-icons.youtube width="24" height="24" />
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <x-icons.email width="24" height="24" />
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="py-8 text-sm text-center text-gray-400 border-t border-gray-800">
        <p>© Technotainment {!! date('Y') !!} | Information Technology Center</p>
    </div>
</footer>
