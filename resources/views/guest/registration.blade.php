<x-layout>
    <x-web.section.navbar :event="$event" />
    <div class="min-h-screen bg-gradient-to-br from-quinary to-quaternary py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <h1
                    class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">
                    Event Registration
                </h1>
                <p class="mt-3 text-xl text-primary">
                    Register for our upcoming competition and showcase your talent!
                </p>
            </div>

            <div class="bg-white shadow-xl rounded-xl overflow-hidden">
                <div class="bg-gradient-to-r from-primary to-secondary p-4 text-white">
                    <div class="flex justify-between">
                        <span class="font-medium">Registration Form</span>
                        <span>{{ now()->format('d M Y') }}</span>
                    </div>
                </div>

                <form class="p-6 space-y-8">
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-4 flex items-center">
                            <span
                                class="bg-primary text-white rounded-full w-6 h-6 inline-flex items-center justify-center mr-2">1</span>
                            Personal Information
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full
                                    Name</label>
                                <input type="text" name="name" id="name" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email
                                    Address</label>
                                <input type="email" name="email" id="email" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone
                                    Number</label>
                                <input type="tel" name="phone" id="phone" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label for="institution"
                                    class="block text-sm font-medium text-gray-700 mb-1">Institution/School</label>
                                <input type="text" name="institution" id="institution" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>
                        </div>
                    </div>

                    <!-- Competition Details -->
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-4 flex items-center">
                            <span
                                class="bg-primary text-white rounded-full w-6 h-6 inline-flex items-center justify-center mr-2">2</span>
                            Competition Details
                        </h2>
                        <div class="space-y-6">
                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Competition
                                    Category</label>
                                <select name="category" id="category" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Select a category</option>
                                    <option value="coding">Coding
                                        Challenge</option>
                                    <option value="design">UI/UX
                                        Design</option>
                                    <option value="business">
                                        Business Case</option>
                                    <option value="robotics">
                                        Robotics</option>
                                    <option value="datascience">Data Science</option>
                                </select>
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label for="team_name" class="block text-sm font-medium text-gray-700 mb-1">Team
                                    Name</label>
                                <input type="text" name="team_name" id="team_name" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Team Members</label>
                                <div class="space-y-3" id="team-members-container">
                                    <div class="flex items-center space-x-2">
                                        <input type="text" name="team_members[]" placeholder="Member name"
                                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                                        <button type="button" onclick="addTeamMember()"
                                            class="px-3 py-2 bg-tertiary text-white rounded-lg hover:bg-secondary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Upload -->
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-4 flex items-center">
                            <span
                                class="bg-primary text-white rounded-full w-6 h-6 inline-flex items-center justify-center mr-2">3</span>
                            Required Documents
                        </h2>
                        <div class="space-y-6">
                            <div>
                                <label for="id_card" class="block text-sm font-medium text-gray-700 mb-1">ID
                                    Card/Student Card</label>
                                <div class="mt-1 flex items-center">
                                    <label class="block w-full">
                                        <span class="sr-only">Choose ID Card file</span>
                                        <input type="file" name="id_card" id="id_card" required
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-quinary file:text-primary hover:file:bg-quaternary">
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Upload a scanned copy or clear photo (PDF, JPG,
                                    PNG, max 2MB)</p>
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>

                            <div>
                                <label for="proposal" class="block text-sm font-medium text-gray-700 mb-1">Project
                                    Proposal</label>
                                <div class="mt-1 flex items-center">
                                    <label class="block w-full">
                                        <span class="sr-only">Choose proposal file</span>
                                        <input type="file" name="proposal" id="proposal" required
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-quinary file:text-primary hover:file:bg-quaternary">
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Upload your project proposal (PDF format, max
                                    10MB)</p>
                                <p class="mt-1 text-sm text-red-600">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit</p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary to-secondary hover:from-secondary hover:to-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            Register Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            function addTeamMember() {
                const container = document.getElementById('team-members-container');
                const memberCount = container.children.length;

                if (memberCount < 5) {
                    const memberDiv = document.createElement('div');
                    memberDiv.className = 'flex items-center space-x-2';
                    memberDiv.innerHTML = `
                <input type="text" name="team_members[]" placeholder="Member name" 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                <button type="button" onclick="this.parentNode.remove()" 
                    class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            `;
                    container.appendChild(memberDiv);
                } else {
                    alert('Maximum 5 team members allowed');
                }
            }
        </script>
    </div>
</x-layout>
