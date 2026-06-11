@php
$blogPosts = [
    [
        'id' => 1,
        'title' => "10 conseils pour réussir votre investissement locatif",
        'excerpt' => "Découvrez les meilleures stratégies pour maximiser votre rentabilité locative et éviter les pièges courants.",
        'image' => "https://images.pexels.com/photos/1181396/pexels-photo-1181396.jpeg?auto=compress&cs=tinysrgb&w=600",
        'date' => "15 Mars 2024",
        'readTime' => 5,
        'category' => "Investissement",
    ],
    [
        'id' => 2,
        'title' => "Guide complet de l'achat immobilier en 2024",
        'excerpt' => "Toutes les étapes à suivre pour acheter votre bien immobilier en toute sérénité cette année.",
        'image' => "https://images.pexels.com/photos/1370704/pexels-photo-1370704.jpeg?auto=compress&cs=tinysrgb&w=600",
        'date' => "12 Novembre 2025",
        'readTime' => 8,
        'category' => "Achat",
    ],
    [
        'id' => 3,
        'title' => "Les quartiers en pleine évolution à Dakar",
        'excerpt' => "Identifiez les zones à fort potentiel pour votre prochain achat ou investissement immobilier.",
        'image' => "https://images.pexels.com/photos/2119714/pexels-photo-2119714.jpeg?auto=compress&cs=tinysrgb&w=600",
        'date' => "8 Décembre 2025",
        'readTime' => 6,
        'category' => "Marché",
    ],
];
@endphp

<section
    class="relative py-24 bg-gradient-to-br from-[#fffdf8] via-[#fffaf2] to-[#fef9f8] overflow-hidden"
    id="blog"
>

    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-10 left-10 w-72 h-72 bg-[#FED9B7] rounded-full blur-3xl opacity-30 animate-pulse-slow"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-[#fffaf2] rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">

        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">
                Actualités & Conseils
            </h2>

            <p class="text-lg md:text-xl text-[#14204d]/70 max-w-2xl mx-auto">
                Restez informé des dernières tendances du marché immobilier
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto mb-12">

            @foreach($blogPosts as $post)

                <div class="bg-white rounded-3xl shadow-xl border border-[#FED9B7]/30 overflow-hidden hover:shadow-2xl transition duration-500 flex flex-col">

                    <div class="relative h-60 overflow-hidden">

                        <img
                            src="{{ $post['image'] }}"
                            alt="{{ $post['title'] }}"
                            class="w-full h-full object-cover hover:scale-110 transition duration-700"
                        >

                        <span class="absolute top-4 left-4 bg-gradient-to-r from-[#FED9B7] to-[#fbbf77] text-[#14204d] px-4 py-1 rounded-full text-xs font-semibold shadow-md">
                            {{ $post['category'] }}
                        </span>

                    </div>

                    <div class="p-6 flex flex-col flex-1">

                        <div class="flex items-center gap-4 text-sm text-[#14204d]/70 mb-3">

                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-[#FED9B7]"></i>
                                <span>{{ $post['date'] }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-[#FED9B7]"></i>
                                <span>{{ $post['readTime'] }} min</span>
                            </div>

                        </div>

                        <h3 class="text-xl font-bold text-[#14204d] mb-3">
                            {{ $post['title'] }}
                        </h3>

                        <p class="text-[#14204d]/70 mb-6 leading-relaxed flex-1">
                            {{ $post['excerpt'] }}
                        </p>

                        <button class="flex items-center gap-2 text-[#FED9B7] font-semibold hover:gap-3 transition-all">
                            Lire l'article
                            <i class="fas fa-arrow-right"></i>
                        </button>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="text-center">

            <button
                class="bg-gradient-to-r from-[#FED9B7] to-[#fbbf77] text-[#14204d] px-8 py-4 rounded-xl font-bold shadow-lg hover:scale-105 transition"
            >
                Voir tous les articles
            </button>

        </div>

    </div>

    <style>
        @keyframes pulse-slow {
            0%,100% {
                opacity: .6;
                transform: scale(1);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 5s ease-in-out infinite;
        }
    </style>

</section>