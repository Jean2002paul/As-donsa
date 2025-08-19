
@extends('layouts.app')

@section('content')
<!-- Hero Carousel Section -->
<section x-data="heroCarousel()" class="relative h-screen flex items-center justify-center overflow-hidden">
    <!-- Carrousel d'images de fond -->
    <div class="absolute inset-0">
        <!-- Image 1 -->
        <div x-show="currentSlide === 0" 
             x-transition:enter="transition ease-in-out duration-1000"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in-out duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0">
            <img src="{{ asset('imge/19.jpg') }}" alt="AS DONSA - Équipe en action" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>

        <!-- Image 2 -->
        <div x-show="currentSlide === 1" 
             x-transition:enter="transition ease-in-out duration-1000"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in-out duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0">
            <img src="{{ asset('imge/4.jpg') }}" alt="AS DONSA - Moments forts" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>

        <!-- Image 3 -->
        <div x-show="currentSlide === 2" 
             x-transition:enter="transition ease-in-out duration-1000"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in-out duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0">
            <img src="{{ asset('imge/1.jpg') }}" alt="AS DONSA - Équipe" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>

        <!-- Image 4 -->
        <div x-show="currentSlide === 3" 
             x-transition:enter="transition ease-in-out duration-1000"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in-out duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0">
            <img src="{{ asset('imge/2.jpg') }}" alt="AS DONSA - Formation" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>
    </div>

    <!-- Boutons de navigation du carrousel -->
    <button @click="previousSlide()" 
            class="absolute left-6 top-1/2 transform -translate-y-1/2 z-20 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white p-3 rounded-full transition-all duration-200 hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    
    <button @click="nextSlide()" 
            class="absolute right-6 top-1/2 transform -translate-y-1/2 z-20 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white p-3 rounded-full transition-all duration-200 hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <!-- Indicateurs de slides -->
    <div class="absolute bottom-20 left-1/2 transform -translate-x-1/2 z-20 flex space-x-3">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="currentSlide = index" 
                    :class="currentSlide === index ? 'bg-white w-8' : 'bg-white/50 w-3'" 
                    class="h-3 rounded-full transition-all duration-300 hover:bg-white/80"></button>
        </template>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 text-center text-white px-6 max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in">
            Rejoignez-nous dès <span class="text-blue-200">aujourd'hui</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-200 leading-relaxed">
            Participez à nos événements et devenez membre de notre communauté passionnée de football
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ url('/contact') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-4 rounded-full transition-all duration-300 hover:shadow-xl transform hover:-translate-y-1">
                Nous rejoindre
            </a>
            <a href="{{ url('/news') }}" 
               class="border-2 border-white text-white hover:bg-white hover:text-blue-900 font-semibold px-8 py-4 rounded-full transition-all duration-300">
                Voir les actualités
            </a>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce z-10">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<script>
function heroCarousel() {
    return {
        currentSlide: 0,
        slides: [0, 1, 2, 3],
        
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        },
        
        previousSlide() {
            this.currentSlide = this.currentSlide === 0 ? this.slides.length - 1 : this.currentSlide - 1;
        },
        
        init() {
            // Auto-play carrousel plus lent pour le hero
            setInterval(() => {
                this.nextSlide();
            }, 6000);
        }
    }
}
</script>

<!-- About Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">
                    À propos d'<span class="text-blue-700">AS DONSA</span>
                </h2>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    L'Association Sportive DONSA est une organisation dédiée au développement du sport nautique au Togo . Nous nous engageons à former les jeunes talents et à promouvoir les valeurs du sport dans notre communauté.
                </p>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-700 mb-2">10+</div>
                        <div class="text-gray-600">Années d'expérience</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-700 mb-2">100+</div>
                        <div class="text-gray-600">Jeunes formés</div> 
                    </div>
                </div>
                <a href="{{ url('/club') }}" 
                   class="inline-flex items-center bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                    En savoir plus
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="relative">
                <img src="{{ asset('imge/2.jpg') }}" alt="Équipe AS DONSA" class="rounded-2xl shadow-2xl">
                <div class="absolute -top-6 -right-6 bg-yellow-400 text-blue-900 p-6 rounded-2xl shadow-xl">
                    <div class="text-2xl font-bold">Champion</div>
                    <div class="text-sm">Lors de saison 2022-2023</div>
                </div>
            </div>
        </div>
    </div>
</section>



<script>
function carousel() {
    return {
        currentSlide: 0,
        slides: [0, 1, 2, 3, 4],
        
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        },
        
        previousSlide() {
            this.currentSlide = this.currentSlide === 0 ? this.slides.length - 1 : this.currentSlide - 1;
        },
        
        init() {
            // Auto-play carrousel
            setInterval(() => {
                this.nextSlide();
            }, 5000);
        }
    }
}
</script>

<!-- Mot du Président -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center">
            <!-- Photo du président -->
            <div class="md:w-1/3 mb-8 md:mb-0 md:pr-8">
                <div class="relative rounded-lg overflow-hidden shadow-xl transform hover:scale-105 transition-transform duration-500">
                    <img src="{{ asset('imge/testi2.jpg') }}" alt="Président de l'AS DONSA" class="w-full h-auto rounded-lg">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-lg"></div>
                    <div class="absolute bottom-0 left-0 p-6">
                        <h3 class="text-2xl font-bold text-white">Président</h3>
                        <p class="text-blue-200">AS DONSA</p>
                    </div>
                </div>
            </div>
            
            <!-- Message -->
            <div class="md:w-2/3">
                <div class="relative">
                    <svg class="absolute -top-8 -left-8 w-16 h-16 text-blue-100" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>
                    <h2 class="text-3xl font-bold text-blue-900 mb-6 relative z-10">Mot du Président</h2>
                    <div class="prose prose-lg text-gray-700 relative z-10">
                        <p class="mb-4">Chers membres et amis de l'AS DONSA,</p>
                        <p class="mb-4">C'est avec une grande fierté que je m'adresse à vous en tant que président de notre chère association. Depuis nos débuts, nous nous sommes engagés à promouvoir le sport, la solidarité et les valeurs humaines qui nous unissent.</p>
                        <p class="mb-4">Chaque jour, nos équipes s'efforcent d'exceller tout en maintenant l'esprit de camaraderie qui fait la force de notre club. Que vous soyez joueur, supporter ou partenaire, vous faites partie intégrante de cette belle aventure.</p>
                        <p class="font-semibold text-blue-800">Ensemble, continuons à écrire les plus belles pages de l'histoire de l'AS DONSA !</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-700 to-blue-800">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">
            Prêt à rejoindre l'aventure ?
        </h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
            Contactez-nous dès aujourd'hui pour devenir membre de l'AS DONSA et participer à nos prochains événements.
        </p>
        <a href="{{ url('/contact') }}" 
           class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold px-8 py-4 rounded-full transition-all duration-300 hover:shadow-xl transform hover:-translate-y-1">
            Nous contacter
        </a>
    </div>
</section>
@endsection