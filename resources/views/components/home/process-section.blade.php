<section
    id="process"
    class="py-24 bg-gradient-to-b from-[#fef9f8] to-[#fffbea]"
>
    <div class="container mx-auto px-6">

        {{-- Titre --}}
        <div class="text-center mb-20 fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">
                Comment ça marche ?
            </h2>

            <p class="text-xl text-[#14204d]/80 max-w-2xl mx-auto">
                Un processus simple et transparent pour réaliser votre projet immobilier
            </p>
        </div>

        <div class="max-w-6xl mx-auto relative">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

                {{-- Étape 1 --}}
                <div class="relative bg-white rounded-2xl p-8 text-center shadow-lg hover:-translate-y-2 transition-all duration-500 group">

                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-10 h-10 bg-[#14204d] text-white rounded-full flex items-center justify-center font-bold">
                        1
                    </div>

                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#FED9B7] flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                        <i class="fas fa-search text-white text-4xl"></i>
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">
                        Recherche et sélection
                    </h3>

                    <p class="text-[#14204d]/80">
                        Définissez vos critères et explorez notre catalogue de propriétés soigneusement sélectionnées.
                    </p>

                </div>

                {{-- Étape 2 --}}
                <div class="relative bg-white rounded-2xl p-8 text-center shadow-lg hover:-translate-y-2 transition-all duration-500 group">

                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-10 h-10 bg-[#14204d] text-white rounded-full flex items-center justify-center font-bold">
                        2
                    </div>

                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#FED9B7] flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                        <i class="fas fa-file-alt text-white text-4xl"></i>
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">
                        Visites et évaluation
                    </h3>

                    <p class="text-[#14204d]/80">
                        Organisez des visites et bénéficiez de nos conseils d'experts pour évaluer chaque bien.
                    </p>

                </div>

                {{-- Étape 3 --}}
                <div class="relative bg-white rounded-2xl p-8 text-center shadow-lg hover:-translate-y-2 transition-all duration-500 group">

                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-10 h-10 bg-[#14204d] text-white rounded-full flex items-center justify-center font-bold">
                        3
                    </div>

                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#FED9B7] flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                        <i class="fas fa-key text-white text-4xl"></i>
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">
                        Négociation et contrat
                    </h3>

                    <p class="text-[#14204d]/80">
                        Nous vous accompagnons dans la négociation et la préparation de tous les documents.
                    </p>

                </div>

                {{-- Étape 4 --}}
                <div class="relative bg-white rounded-2xl p-8 text-center shadow-lg hover:-translate-y-2 transition-all duration-500 group">

                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-10 h-10 bg-[#14204d] text-white rounded-full flex items-center justify-center font-bold">
                        4
                    </div>

                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#FED9B7] flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                        <i class="fas fa-check-circle text-white text-4xl"></i>
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">
                        Finalisation
                    </h3>

                    <p class="text-[#14204d]/80">
                        Signature et remise des clés — votre nouveau départ en toute sérénité.
                    </p>

                </div>

            </div>

        </div>
    </div>
</section>

<style>
@keyframes fadeUpVisible{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.fade-up{
    animation:fadeUpVisible .8s ease forwards;
}
</style>