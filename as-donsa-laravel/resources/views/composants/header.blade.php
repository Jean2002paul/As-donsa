<header x-data="{ open: false, dropdownOpen: false }" class="bg-gradient-to-r from-blue-100 via-blue-200 to-white fixed top-0 left-0 right-0 z-50 shadow-lg backdrop-blur-sm border-b border-blue-100">
    <div class="container mx-auto flex items-center justify-between px-6 h-20">
        <!-- Logo + Nom -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
            <div class="relative">
                <img src="{{ asset('imge/logo-asdonsa.png') }}" alt="Logo AS DONSA" class="h-14 w-auto transition-transform group-hover:scale-105">
                <div class="absolute inset-0 bg-white/10 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            <div class="flex flex-col">
                <span class="text-blue-900 text-2xl font-bold tracking-tight">AS DONSA</span>
                <span class="text-blue-600 text-xs font-medium">Association Sportive</span>
            </div>
        </a>

        <!-- Menu desktop -->
        <nav class="hidden lg:flex items-center space-x-8">
            <a href="{{ url('/') }}" 
               class="text-blue-800 font-semibold hover:text-blue-900 transition-all duration-200 relative group">
                Accueil
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
            </a>
            
            <div class="relative group">
                <button class="text-blue-700 font-medium hover:text-blue-900 transition-all duration-200 inline-flex items-center group">
                    Club
                    <svg class="ml-1 h-4 w-4 transition-transform group-hover:rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.64a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <div class="absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                    <div class="py-2">
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Histoire</div>
                            <div class="text-sm text-gray-500">Notre parcours</div>
                        </a>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Équipes</div>
                            <div class="text-sm text-gray-500">Nos formations</div>
                        </a>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Staff</div>
                            <div class="text-sm text-gray-500">Encadrement technique</div>
                        </a>
                    </div>
                </div>
            </div>
            
            <a href="{{ url('/news') }}" 
               class="text-blue-700 font-medium hover:text-blue-900 transition-all duration-200 relative group">
                Actualités
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
            </a>
            
            <div class="relative group">
                <button class="text-blue-700 font-medium hover:text-blue-900 transition-all duration-200 inline-flex items-center group">
                    Partenariats
                    <svg class="ml-1 h-4 w-4 transition-transform group-hover:rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.64a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                    <div class="py-2">
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Sponsors</div>
                        </a>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Partenaires</div>
                        </a>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <div class="font-medium">Devenir partenaire</div>
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ url('/gallery') }}" 
               class="text-blue-700 font-medium hover:text-blue-900 transition-all duration-200 relative group">
                Galerie
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
            </a>
            
            <a href="{{ url('/contact') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-full transition-all duration-200 hover:shadow-lg transform hover:-translate-y-0.5">
                Contacts
            </a>
        </nav>

        <!-- Bouton mobile -->
        <button @click="open = !open" class="lg:hidden text-blue-800 focus:outline-none p-2 rounded-lg hover:bg-blue-100 transition-colors">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Menu mobile -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="lg:hidden bg-white/95 backdrop-blur-sm border-t border-blue-200">
        <nav class="px-6 py-4 space-y-3">
            <a href="{{ url('/') }}" class="block text-blue-800 font-semibold hover:text-blue-900 transition-colors py-2">
                Accueil
            </a>
            
            <div x-data="{ clubOpen: false }">
                <button @click="clubOpen = !clubOpen" class="flex items-center justify-between w-full text-blue-700 font-medium hover:text-blue-900 transition-colors py-2">
                    Club
                    <svg :class="clubOpen ? 'rotate-180' : ''" class="h-4 w-4 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.64a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <div x-show="clubOpen" x-transition class="ml-4 mt-2 space-y-2 border-l-2 border-blue-300 pl-4">
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Histoire</a>
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Équipes</a>
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Staff</a>
                </div>
            </div>
            
            <a href="{{ url('/news') }}" class="block text-blue-700 font-medium hover:text-blue-900 transition-colors py-2">
                Actualités
            </a>
            
            <div x-data="{ partnerOpen: false }">
                <button @click="partnerOpen = !partnerOpen" class="flex items-center justify-between w-full text-blue-700 font-medium hover:text-blue-900 transition-colors py-2">
                    Partenariats
                    <svg :class="partnerOpen ? 'rotate-180' : ''" class="h-4 w-4 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.64a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <div x-show="partnerOpen" x-transition class="ml-4 mt-2 space-y-2 border-l-2 border-blue-300 pl-4">
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Sponsors</a>
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Partenaires</a>
                    <a href="#" class="block text-blue-600 hover:text-blue-800 transition-colors py-1">Devenir partenaire</a>
                </div>
            </div>
            
            <a href="{{ url('/gallery') }}" class="block text-blue-700 font-medium hover:text-blue-900 transition-colors py-2">
                Galerie
            </a>
            
            <div class="pt-4 border-t border-blue-300">
                <a href="{{ url('/contact') }}" class="block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-3 rounded-lg transition-colors text-center">
                    Contacts
                </a>
            </div>
        </nav>
    </div>
</header>
