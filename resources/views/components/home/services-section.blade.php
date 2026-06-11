<section
    class="py-24 bg-gradient-to-b from-[#fef9f8] to-[#fffbea]"
    id="services"
>
    @php
        $services = [
            [
                'icon' => 'shopping-bag',
                'title' => 'Vendre votre bien',
                'description' => "Estimation gratuite, visibilité maximale et accompagnement jusqu'à la vente finale.",
                'color' => 'from-[#14204d] to-[#1c2a6b]',
            ],
            [
                'icon' => 'key',
                'title' => 'Acheter un bien',
                'description' => "Large sélection de propriétés et conseils d'experts pour votre projet d'achat.",
                'color' => 'from-[#f7b79c] to-[#FED9B7]',
            ],
            [
                'icon' => 'home',
                'title' => 'Louer un bien',
                'description' => "Trouvez votre location idéale avec notre portefeuille diversifié de biens.",
                'color' => 'from-[#14204d] to-[#1c2a6b]',
            ],
            [
                'icon' => 'trending-up',
                'title' => 'Estimation gratuite',
                'description' => "Évaluez la valeur de votre bien en quelques minutes avec nos experts.",
                'color' => 'from-[#f7b79c] to-[#FED9B7]',
            ],
        ];
    @endphp

    <div class="container mx-auto px-6">
        <div class="text-center mb-20 fade-up">
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#14204d] mb-4">
                Nos Services
            </h2>

            <p class="text-xl text-[#14204d]/80 max-w-2xl mx-auto font-sans">
                Un accompagnement complet pour tous vos projets immobiliers
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            @foreach ($services as $index => $service)
                <div
                    class="fade-up p-8 bg-white rounded-2xl shadow-lg group relative hover:-translate-y-2 transition-all duration-500"
                    style="animation-delay: {{ $index * 0.2 }}s"
                >
                    <div
                        class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br {{ $service['color'] }} flex items-center justify-center shadow-xl transition-transform duration-500 group-hover:scale-110"
                    >
                        @if($service['icon'] == 'shopping-bag')
                            <i class="fas fa-shopping-bag text-white text-3xl"></i>
                        @elseif($service['icon'] == 'key')
                            <i class="fas fa-key text-white text-3xl"></i>
                        @elseif($service['icon'] == 'home')
                            <i class="fas fa-home text-white text-3xl"></i>
                        @elseif($service['icon'] == 'trending-up')
                            <i class="fas fa-chart-line text-white text-3xl"></i>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">
                        {{ $service['title'] }}
                    </h3>

                    <p class="text-[#14204d]/80 leading-relaxed">
                        {{ $service['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .fade-up {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s ease;
    }

    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes fadeUpVisible {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeUpVisible {
        animation: fadeUpVisible 0.8s ease forwards;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.fade-up');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeUpVisible');
            }
        });
    }, {
        threshold: 0.1
    });

    elements.forEach((el) => observer.observe(el));
});
</script>