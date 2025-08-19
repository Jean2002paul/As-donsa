<!-- Services Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Nos Services</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Découvrez tout ce que nous offrons pour développer vos talents footballistiques
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Formation -->
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Formation Technique</h3>
                <p class="text-gray-600 mb-6">
                    Programmes d'entraînement adaptés à tous les niveaux pour améliorer vos compétences techniques.
                </p>
                <a href="#" class="text-blue-700 font-semibold hover:text-blue-800 transition-colors">
                    En savoir plus →
                </a>
            </div>
            
            <!-- Compétitions -->
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Compétitions</h3>
                <p class="text-gray-600 mb-6">
                    Participation à des tournois locaux et régionaux pour mettre en pratique vos compétences.
                </p>
                <a href="#" class="text-blue-700 font-semibold hover:text-blue-800 transition-colors">
                    En savoir plus →
                </a>
            </div>
            
            <!-- Encadrement -->
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Encadrement</h3>
                <p class="text-gray-600 mb-6">
                    Équipe d'entraîneurs qualifiés pour un accompagnement personnalisé de chaque joueur.
                </p>
                <a href="#" class="text-blue-700 font-semibold hover:text-blue-800 transition-colors">
                    En savoir plus →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Carousel -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Galerie Photos</h2>
            <p class="text-xl text-gray-600">Revivez nos meilleurs moments</p>
        </div>
        
        <!-- Carrousel -->
        <div x-data="carousel()" class="relative max-w-6xl mx-auto">
            <!-- Images du carrousel -->
            <div class="relative h-96 md:h-[500px] lg:h-[600px] rounded-2xl overflow-hidden shadow-2xl">
                <!-- Image 1 -->
                <div x-show="currentSlide === 0" 
                     x-transition:enter="transition ease-in-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in-out duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <img src="{{ asset('imge/19.jpg') }}" alt="AS DONSA - Équipe en action" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Équipe en Action</h3>
                        <p class="text-lg opacity-90">Nos joueurs donnent le meilleur d'eux-mêmes</p>
                    </div>
                </div>

                <!-- Image 2 -->
                <div x-show="currentSlide === 1" 
                     x-transition:enter="transition ease-in-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in-out duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <img src="{{ asset('imge/4.jpg') }}" alt="AS DONSA - Moments forts" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Moments Forts</h3>
                        <p class="text-lg opacity-90">Les temps forts de nos matchs</p>
                    </div>
                </div>

                <!-- Image 3 -->
                <div x-show="currentSlide === 2" 
                     x-transition:enter="transition ease-in-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in-out duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <img src="{{ asset('imge/3.jpg') }}" alt="AS DONSA - Formation" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Formation</h3>
                        <p class="text-lg opacity-90">Développement des jeunes talents</p>
                    </div>
                </div>

                <!-- Image 4 -->
                <div x-show="currentSlide === 3" 
                     x-transition:enter="transition ease-in-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in-out duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <img src="{{ asset('imge/5.jpg') }}" alt="AS DONSA - Célébration" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Célébration</h3>
                        <p class="text-lg opacity-90">La joie après la victoire</p>
                    </div>
                </div>

                <!-- Image 5 -->
                <div x-show="currentSlide === 4" 
                     x-transition:enter="transition ease-in-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in-out duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <img src="{{ asset('imge/6.jpg') }}" alt="AS DONSA - Entraînement" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Entraînement</h3>
                        <p class="text-lg opacity-90">Préparation et discipline</p>
                    </div>
                </div>
            </div>

            <!-- Boutons de navigation -->
            <button @click="previousSlide()" 
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white p-3 rounded-full transition-all duration-200 hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            
            <button @click="nextSlide()" 
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white p-3 rounded-full transition-all duration-200 hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Indicateurs de slides -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="currentSlide = index" 
                            :class="currentSlide === index ? 'bg-white' : 'bg-white/50'" 
                            class="w-3 h-3 rounded-full transition-all duration-200 hover:bg-white/80"></button>
                </template>
            </div>
        </div>

        <!-- Miniatures -->
        <div class="mt-8 grid grid-cols-3 md:grid-cols-5 gap-4 max-w-2xl mx-auto">
            <button @click="currentSlide = 0" 
                    :class="currentSlide === 0 ? 'ring-4 ring-blue-600' : 'ring-2 ring-transparent hover:ring-gray-300'" 
                    class="aspect-square rounded-lg overflow-hidden transition-all duration-200">
                <img src="{{ asset('imge/19.jpg') }}" alt="Miniature 1" class="w-full h-full object-cover">
            </button>
            <button @click="currentSlide = 1" 
                    :class="currentSlide === 1 ? 'ring-4 ring-blue-600' : 'ring-2 ring-transparent hover:ring-gray-300'" 
                    class="aspect-square rounded-lg overflow-hidden transition-all duration-200">
                <img src="{{ asset('imge/4.jpg') }}" alt="Miniature 2" class="w-full h-full object-cover">
            </button>
            <button @click="currentSlide = 2" 
                    :class="currentSlide === 2 ? 'ring-4 ring-blue-600' : 'ring-2 ring-transparent hover:ring-gray-300'" 
                    class="aspect-square rounded-lg overflow-hidden transition-all duration-200">
                <img src="{{ asset('imge/3.jpg') }}" alt="Miniature 3" class="w-full h-full object-cover">
            </button>
            <button @click="currentSlide = 3" 
                    :class="currentSlide === 3 ? 'ring-4 ring-blue-600' : 'ring-2 ring-transparent hover:ring-gray-300'" 
                    class="aspect-square rounded-lg overflow-hidden transition-all duration-200">
                <img src="{{ asset('imge/5.jpg') }}" alt="Miniature 4" class="w-full h-full object-cover">
            </button>
            <button @click="currentSlide = 4" 
                    :class="currentSlide === 4 ? 'ring-4 ring-blue-600' : 'ring-2 ring-transparent hover:ring-gray-300'" 
                    class="aspect-square rounded-lg overflow-hidden transition-all duration-200">
                <img src="{{ asset('imge/6.jpg') }}" alt="Miniature 5" class="w-full h-full object-cover">
            </button>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ url('/gallery') }}" 
               class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-4 rounded-full transition-colors">
                Voir toute la galerie
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>