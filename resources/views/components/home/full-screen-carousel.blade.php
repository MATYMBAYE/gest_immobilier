@php
$slides = [
    [
        'image' => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'title' => 'Villas de Prestige à Dakar',
        'subtitle' => 'Des résidences uniques pour un confort inégalé',
        'badge' => 'Nouveauté',
        'cta' => 'Découvrir nos villas',
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1712342029127-2924f1ff66ae',
        'title' => 'Appartements Modernes',
        'subtitle' => 'Confort et élégance au cœur de la ville',
        'badge' => 'Premium',
        'cta' => 'Explorer les appartements',
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1725962441765-6aaa75327f3b',
        'title' => 'Chambres et Suites Haut de Gamme',
        'subtitle' => 'Intimité et luxe pour chaque espace',
        'badge' => 'Luxe',
        'cta' => 'Voir les suites',
    ],
];
@endphp

<section class="relative h-screen overflow-hidden {{ View::hasSection('noMainPadding') ? '-mt-24' : '' }}">

    @foreach($slides as $index => $slide)
        <div class="carousel-slide absolute inset-0 {{ $index == 0 ? 'active' : '' }}">
            <img
                src="{{ $slide['image'] }}"
                alt="{{ $slide['title'] }}"
                class="w-full h-full object-cover"
            >

            <div class="absolute inset-0 bg-black/60"></div>

            <div class="absolute inset-0 flex items-center justify-center text-center px-4">

                <div class="text-white max-w-4xl">

                    <span class="inline-block mb-4 px-4 py-2 rounded-full bg-[#FED9B7]/20 border border-[#FED9B7] text-[#FED9B7]">
                        {{ $slide['badge'] }}
                    </span>

                    <h1 class="text-5xl md:text-7xl font-bold mb-6">
                        {{ $slide['title'] }}
                    </h1>

                    <p class="text-xl md:text-2xl mb-8">
                        {{ $slide['subtitle'] }}
                    </p>

                    <a href="#"
                       class="inline-block bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] px-8 py-4 rounded-full font-bold">
                        {{ $slide['cta'] }}
                    </a>

                </div>

            </div>
        </div>
    @endforeach

    {{-- Bouton précédent --}}
    <button id="prevSlide"
        class="absolute left-6 top-1/2 -translate-y-1/2 z-50 bg-white/20 p-4 rounded-full">
        <i class="fas fa-chevron-left text-white"></i>
    </button>

    {{-- Bouton suivant --}}
    <button id="nextSlide"
        class="absolute right-6 top-1/2 -translate-y-1/2 z-50 bg-white/20 p-4 rounded-full">
        <i class="fas fa-chevron-right text-white"></i>
    </button>

    {{-- Indicateurs --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-3 z-50">

        @foreach($slides as $index => $slide)
            <button
                class="indicator w-3 h-3 rounded-full bg-white/50"
                data-slide="{{ $index }}">
            </button>
        @endforeach

    </div>

</section>

<style>
.carousel-slide{
    opacity:0;
    transition:opacity .8s ease;
    z-index:0;
}

.carousel-slide.active{
    opacity:1;
    z-index:10;
}

.indicator.active{
    background:#FED9B7;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.indicator');

    let current = 0;

    function showSlide(index){

        slides.forEach(slide => {
            slide.classList.remove('active');
        });

        indicators.forEach(btn => {
            btn.classList.remove('active');
        });

        slides[index].classList.add('active');
        indicators[index].classList.add('active');

        current = index;
    }

    function nextSlide(){
        let next = current + 1;

        if(next >= slides.length){
            next = 0;
        }

        showSlide(next);
    }

    function prevSlide(){
        let prev = current - 1;

        if(prev < 0){
            prev = slides.length - 1;
        }

        showSlide(prev);
    }

    document
        .getElementById('nextSlide')
        .addEventListener('click', nextSlide);

    document
        .getElementById('prevSlide')
        .addEventListener('click', prevSlide);

    indicators.forEach((btn,index)=>{
        btn.addEventListener('click',()=>{
            showSlide(index);
        });
    });

    setInterval(nextSlide, 6000);

    showSlide(0);

});
</script>