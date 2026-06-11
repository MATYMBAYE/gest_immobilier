@php
    $items = [
        [
            'icon' => 'calculator',
            'title' => 'Estimation gratuite',
            'text' => 'Évaluez votre bien en quelques clics',
            'button_text' => 'Estimer mon bien',
            'variant' => 'primary',
        ],
        [
            'icon' => 'phone',
            'title' => 'Appelez-nous',
            'text' => 'Un conseiller à votre écoute',
            'button_text' => '+33 1 23 45 67 89',
            'variant' => 'outline',
        ],
        [
            'icon' => 'mail',
            'title' => 'Contactez-nous',
            'text' => 'Une question ? Écrivez-nous',
            'button_text' => 'Envoyer un message',
            'variant' => 'primary',
        ],
    ];
@endphp

<section class="py-20 bg-gradient-to-br from-[#14204d] via-[#1c2a6b] to-[#14204d] relative overflow-hidden">

    <div class="absolute inset-0 pointer-events-none opacity-10">
        <div class="absolute top-10 left-10 w-96 h-96 bg-[#FED9B7] rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-[#f7b79c] rounded-full blur-3xl animate-pulse-slow"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">

            <h2 class="text-4xl md:text-5xl font-serif font-bold text-white mb-6">
                Prêt à concrétiser votre projet immobilier ?
            </h2>

            <p class="text-xl text-white/80 mb-12">
                Notre équipe d'experts est à votre disposition pour vous accompagner
                à chaque étape
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach($items as $index => $item)
                    <div
                        class="fade-up opacity-0 bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/15 transition-all duration-500 flex flex-col items-center text-center min-h-[360px]"
                        style="animation-delay: {{ $index * 0.2 }}s"
                    >

                        <div class="w-16 h-16 mb-4 rounded-full bg-gradient-to-br from-[#FED9B7] to-[#f7b79c] flex items-center justify-center shadow-lg hover:scale-110 transition-transform duration-500">

                            @if($item['icon'] == 'calculator')
                                <i class="fas fa-calculator text-[#14204d] text-2xl"></i>
                            @elseif($item['icon'] == 'phone')
                                <i class="fas fa-phone text-[#14204d] text-2xl"></i>
                            @elseif($item['icon'] == 'mail')
                                <i class="fas fa-envelope text-[#14204d] text-2xl"></i>
                            @endif

                        </div>

                        <h3 class="text-xl font-bold text-white mb-3">
                            {{ $item['title'] }}
                        </h3>

                        <p class="text-white/80 mb-6 flex-1">
                            {{ $item['text'] }}
                        </p>

                        @if($item['variant'] == 'outline')
                            <a href="#"
                               class="w-full border-2 border-[#FED9B7] text-[#FED9B7] py-3 px-6 rounded-lg hover:bg-white hover:text-[#14204d] transition-all duration-300 text-center">
                                {{ $item['button_text'] }}
                            </a>
                        @else
                            <a href="#"
                               class="w-full bg-[#FED9B7] text-[#14204d] py-3 px-6 rounded-lg hover:scale-105 transition-all duration-300 text-center font-semibold">
                                {{ $item['button_text'] }}
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>
        </div>
    </div>
</section>

<style>
@keyframes pulse-slow {
    0%,100% {
        opacity: .7;
        transform: scale(1);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 4s ease-in-out infinite;
}

@keyframes fadeUpVisible {
    0% {
        opacity: 0;
        transform: translateY(40px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeUpVisible {
    animation: fadeUpVisible .8s ease forwards;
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

    elements.forEach(el => observer.observe(el));

});
</script>