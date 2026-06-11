<section
    id="accueil"
    class="relative min-h-screen flex items-center justify-center overflow-hidden"
>

    {{-- Image de fond --}}
    <div class="absolute inset-0">
        <img
            src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1920&h=1080&fit=crop&q=80"
            alt="Luxury Real Estate"
            class="w-full h-full object-cover"
        >

        <div class="absolute inset-0 bg-[#14204d]/75"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">

        {{-- Statistiques --}}
        <div class="flex flex-wrap justify-center gap-6 mb-12">

            <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl text-center">
                <i class="fas fa-chart-line text-[#FED9B7] text-2xl mb-2"></i>
                <h3 class="text-white text-2xl font-bold">500+</h3>
                <p class="text-white/70">Propriétés vendues</p>
            </div>

            <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl text-center">
                <i class="fas fa-award text-[#FED9B7] text-2xl mb-2"></i>
                <h3 class="text-white text-2xl font-bold">15 ans</h3>
                <p class="text-white/70">D'expérience</p>
            </div>

            <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl text-center">
                <i class="fas fa-users text-[#FED9B7] text-2xl mb-2"></i>
                <h3 class="text-white text-2xl font-bold">98%</h3>
                <p class="text-white/70">Clients satisfaits</p>
            </div>

        </div>

        {{-- Titre --}}
        <div class="max-w-5xl mx-auto text-center mb-12">

            <span class="inline-block px-4 py-2 rounded-full bg-white/10 text-white border border-white/20 mb-6">
                ✨ Immobilier Premium au Sénégal
            </span>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
                Trouvez la propriété
                <span class="block text-[#FED9B7]">
                    de vos rêves
                </span>
               
            </h1>

            <p class="text-xl md:text-2xl text-white/90 max-w-3xl mx-auto">
                Expertise immobilière, accompagnement personnalisé et service
                d'excellence pour concrétiser vos projets.
            </p>

        </div>

        {{-- Formulaire --}}
        <div class="max-w-6xl mx-auto">

            <form
                action=""
                method="GET"
                class="bg-white/10 backdrop-blur-xl p-8 rounded-3xl border border-white/20"
            >

                {{-- Vente / Location --}}
                <div class="flex justify-center gap-4 mb-8">

                    <label>
                        <input
                            type="radio"
                            name="type"
                            value="vente"
                            checked
                            class="hidden peer"
                        >

                        <span class="cursor-pointer px-6 py-3 rounded-xl bg-[#FED9B7] text-[#14204d] font-bold">
                            Acheter
                        </span>
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="type"
                            value="location"
                            class="hidden peer"
                        >

                        <span class="cursor-pointer px-6 py-3 rounded-xl bg-white/10 text-white font-bold">
                            Louer
                        </span>
                    </label>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                    {{-- Ville --}}
                    <select
                        name="city"
                        class="w-full p-4 rounded-xl bg-white/10 text-white border border-white/20"
                    >
                        <option value="">Ville</option>
                        <option>Dakar</option>
                        <option>Mbour</option>
                        <option>Saint-Louis</option>
                        <option>Ziguinchor</option>
                    </select>

                    {{-- Type --}}
                    <select
                        name="propertyType"
                        class="w-full p-4 rounded-xl bg-white/10 text-white border border-white/20"
                    >
                        <option value="">Type de bien</option>
                        <option value="appartement">Appartement</option>
                        <option value="chambre">Chambre</option>
                        <option value="villa">Villa</option>
                        <option value="studio">Studio</option>
                        <option value="commercial">Commercial</option>
                    </select>

                    {{-- Budget --}}
                    <select
                        name="budget"
                        class="w-full p-4 rounded-xl bg-white/10 text-white border border-white/20"
                    >
                        <option value="">Budget</option>
                        <option>0 - 50M F CFA</option>
                        <option>50M - 100M F CFA</option>
                        <option>100M - 200M F CFA</option>
                        <option>200M+ F CFA</option>
                    </select>

                    {{-- Bouton --}}
                    <button
                        type="submit"
                        class="bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] font-bold rounded-xl px-6 py-4 hover:scale-105 transition"
                    >
                        <i class="fas fa-search mr-2"></i>
                        Rechercher
                    </button>

                </div>

                {{-- Recherches populaires --}}
                <div class="flex flex-wrap justify-center gap-3 mt-8">

                    <span class="text-white/70">
                        Recherches populaires :
                    </span>

                    <span class="px-4 py-2 bg-white/10 rounded-full text-white">
                        Villa Almadies
                    </span>

                    <span class="px-4 py-2 bg-white/10 rounded-full text-white">
                        Appartement Mermoz
                    </span>

                    <span class="px-4 py-2 bg-white/10 rounded-full text-white">
                        Maison Fann
                    </span>

                </div>

            </form>

        </div>

    </div>

</section>