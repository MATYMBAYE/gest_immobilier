@php
$featuredProperties = [
    [
        'id' => 1,
        'title' => 'Villa moderne avec piscine',
        'status' => 'vente',
        'price' => 185000000,
        'location' => 'Almadies',
        'image' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=800&h=600&fit=crop',
        'bedrooms' => 5,
        'bathrooms' => 3,
        'area' => 220,
        'badge' => 'coup-de-coeur',
    ],
    [
        'id' => 2,
        'title' => 'Appartement standing',
        'status' => 'vente',
        'price' => 85000000,
        'location' => 'Dakar Plateau',
        'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'area' => 95,
        'badge' => 'exclusif',
    ],
    [
        'id' => 3,
        'title' => 'Studio moderne centre-ville',
        'status' => 'location',
        'price' => 250000,
        'location' => 'Mermoz',
        'image' => 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop',
        'bedrooms' => 1,
        'bathrooms' => 1,
        'area' => 32,
        'badge' => 'nouveau',
    ],
    [
        'id' => 4,
        'title' => 'Maison familiale avec jardin',
        'status' => 'vente',
        'price' => 120000000,
        'location' => 'Ngor',
        'image' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&h=600&fit=crop',
        'bedrooms' => 4,
        'bathrooms' => 2,
        'area' => 150,
        'badge' => 'nouveau',
    ],
];

$badgeColors = [
    'nouveau' => 'bg-emerald-500',
    'exclusif' => 'bg-purple-600',
    'coup-de-coeur' => 'bg-rose-500',
];

$badgeLabels = [
    'nouveau' => 'Nouveau',
    'exclusif' => 'Exclusif',
    'coup-de-coeur' => 'Coup de cœur',
];
@endphp

<section class="py-20 bg-gradient-to-br from-gray-50 via-white to-[#fef9f8]" id="biens">

    <div class="container mx-auto px-4">

        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl text-[#14204d] font-bold mb-4">
                Biens en
                <span class="bg-gradient-to-r from-[#FED9B7] via-[#f7b79c] to-[#fef9f8] text-transparent bg-clip-text">
                    Vedette
                </span>
            </h2>

            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Découvrez notre sélection de propriétés d'exception au Sénégal
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">

            @foreach($featuredProperties as $property)

                <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 flex flex-col">

                    <div class="relative h-56 overflow-hidden">

                        <img
                            src="{{ $property['image'] }}"
                            alt="{{ $property['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                        >

                        <div class="absolute top-4 left-4 flex flex-col gap-2">

                            <span class="{{ $badgeColors[$property['badge']] }} text-white px-4 py-1 rounded-full text-xs font-bold">
                                {{ $badgeLabels[$property['badge']] }}
                            </span>

                            <span class="{{ $property['status'] == 'vente' ? 'bg-blue-600' : 'bg-orange-500' }} text-white px-4 py-1 rounded-full text-xs font-bold">
                                {{ $property['status'] == 'vente' ? 'À vendre' : 'À louer' }}
                            </span>

                        </div>

                        <button class="absolute top-4 right-4 bg-white p-2 rounded-full shadow-lg hover:bg-gray-100">
                            <i class="fas fa-heart text-gray-500"></i>
                        </button>

                    </div>

                    <div class="p-6 flex flex-col flex-1">

                        <span class="text-2xl font-bold text-[#14204d] mb-3">
                            {{ number_format($property['price'], 0, ',', ' ') }} F CFA

                            @if($property['status'] == 'location')
                                <span class="text-base">/mois</span>
                            @endif
                        </span>

                        <h3 class="text-lg font-bold text-[#14204d] mb-3 group-hover:text-[#FED9B7] transition-colors">
                            {{ $property['title'] }}
                        </h3>

                        <p class="text-gray-600 text-sm mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-[#FED9B7]"></i>
                            {{ $property['location'] }}
                        </p>

                        <div class="flex items-center gap-5 text-gray-600 text-sm mb-6">

                            <div class="flex items-center gap-2">
                                <i class="fas fa-bed text-[#FED9B7]"></i>
                                <span>{{ $property['bedrooms'] }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <i class="fas fa-bath text-[#FED9B7]"></i>
                                <span>{{ $property['bathrooms'] }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <i class="fas fa-ruler-combined text-[#FED9B7]"></i>
                                <span>{{ $property['area'] }} m²</span>
                            </div>

                        </div>

                        <div class="mt-auto">

                            <button>
    Voir les détails
</button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="text-center">

           <button>
    Voir les biens
</button>

        </div>

    </div>

</section>