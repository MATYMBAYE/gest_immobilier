@extends('layouts.app')
@section('title','Mes Visites')
@section('page-title','Mes Visites')
@section('page-subtitle','Planifier et suivre vos visites')

@section('content')
<div class="space-y-8">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm">
        <i class="fas fa-check-circle text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl text-sm">
        <i class="fas fa-exclamation-circle text-red-400"></i> {{ session('error') }}
    </div>
    @endif

    {{-- PLANIFIER UNE VISITE --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-[#2d1a4a] to-[#14204d] px-6 py-5 flex items-center gap-3">
            <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-plus text-white"></i>
            </div>
            <div>
                <h2 class="text-white font-semibold">Planifier une visite</h2>
                <p class="text-white/60 text-xs">Choisissez un bien, une date et un horaire</p>
            </div>
        </div>

        <div class="p-6">
            @if($biens->isEmpty())
            <div class="text-slate-400 text-sm text-center py-6">
                <i class="fas fa-building text-3xl mb-2 block"></i>
                Aucun bien disponible pour le moment.
            </div>
            @else
            <form id="form-visite" method="POST" action="{{ route('client.visites.store') }}" class="space-y-6">
                @csrf

                {{-- ÉTAPE 1 : Choisir le bien --}}
                <div>
                    <p class="text-sm font-semibold text-slate-700 mb-3">
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-[#2d1a4a] text-white rounded-full text-xs mr-2">1</span>
                        Choisir un bien
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($biens as $bien)
                        <label class="cursor-pointer">
                            <input type="radio" name="bien_id" value="{{ $bien->id }}"
                                   class="sr-only bien-radio"
                                   data-adresse="{{ $bien->adresse }}">
                            <div class="bien-tile border-2 border-slate-200 rounded-xl p-4 hover:border-[#2d1a4a] transition-all h-full">
                                @php $photo = $bien->getFirstMedia('photos'); @endphp
                                @if($photo)
                                <img src="{{ $photo->getUrl('thumb') }}" class="w-full h-24 object-cover rounded-lg mb-3">
                                @else
                                <div class="w-full h-24 bg-slate-100 rounded-lg mb-3 flex items-center justify-center">
                                    <i class="fas fa-building text-slate-300 text-2xl"></i>
                                </div>
                                @endif
                                <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $bien->adresse }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $bien->type }} • {{ $bien->quartier }}</p>
                                <p class="text-xs font-bold text-[#2d1a4a] mt-2">{{ number_format($bien->prix,0,',',' ') }} FCFA</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('bien_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- ÉTAPE 2 : Date --}}
                <div id="section-date" class="hidden">
                    <p class="text-sm font-semibold text-slate-700 mb-3">
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-[#2d1a4a] text-white rounded-full text-xs mr-2">2</span>
                        Choisir une date
                    </p>
                    <input type="date"
                           name="date_visite"
                           id="input-date"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#2d1a4a] focus:border-transparent w-full max-w-xs">
                    @error('date_visite')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- ÉTAPE 3 : Horaire --}}
                <div id="section-heure" class="hidden">
                    <p class="text-sm font-semibold text-slate-700 mb-3">
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-[#2d1a4a] text-white rounded-full text-xs mr-2">3</span>
                        Choisir un horaire
                    </p>
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2" id="grille-heures">
                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'] as $h)
                        <button type="button"
                                data-heure="{{ $h }}"
                                class="heure-btn border-2 border-slate-200 rounded-xl py-2.5 text-sm font-medium text-slate-600 hover:border-[#2d1a4a] hover:bg-[#2d1a4a] hover:text-white transition">
                            {{ $h }}
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="heure" id="input-heure">
                    @error('heure')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- RÉCAP + SOUMETTRE --}}
                <div id="section-submit" class="hidden pt-2">
                    <div id="recap-visite" class="bg-[#2d1a4a]/5 border border-[#2d1a4a]/20 rounded-xl p-4 text-sm text-slate-700 mb-4">
                    </div>
                    <button type="submit"
                            class="bg-[#2d1a4a] text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i> Confirmer la visite
                    </button>
                </div>

            </form>
            @endif
        </div>
    </div>

    {{-- MES VISITES --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-700">Mes visites</h2>
            <span class="text-xs text-slate-400">{{ $visites->total() }} au total</span>
        </div>

        @if($visites->isEmpty())
        <div class="text-center py-14 text-slate-400">
            <i class="fas fa-calendar-times text-4xl mb-3 block"></i>
            <p class="text-sm">Vous n'avez pas encore de visites.</p>
        </div>
        @else
        <div class="divide-y divide-slate-50">
            @foreach($visites as $v)
            <div class="px-6 py-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0
                    {{ $v->statut==='Réalisée'?'bg-emerald-100':($v->statut==='Annulée'?'bg-red-100':'bg-amber-100') }}">
                    <i class="fas fa-calendar text-lg
                       {{ $v->statut==='Réalisée'?'text-emerald-500':($v->statut==='Annulée'?'text-red-400':'text-amber-500') }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $v->bien?->adresse ?? '—' }}</p>
                    <p class="text-xs text-slate-400">{{ $v->bien?->type }} • {{ $v->bien?->quartier }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-medium text-slate-700">
                        {{ \Carbon\Carbon::parse($v->date_visite)->format('d/m/Y') }}
                        @if($v->heure)<span class="text-slate-400"> à {{ $v->heure }}</span>@endif
                    </p>
                    <div class="flex items-center gap-2 justify-end mt-1">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($v->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">
                            {{ $v->statut ?? 'Planifiée' }}
                        </span>
                        @if($v->statut === 'Planifiée')
                        <form method="POST" action="{{ route('client.visites.destroy', $v) }}"
                              onsubmit="return confirm('Annuler cette visite ?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-400 hover:text-red-600 transition" title="Annuler">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $visites->links() }}</div>
        @endif
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let bienSelectionne = null;
    let dateSelectionnee = null;
    let heureSelectionnee = null;

    // ——— Étape 1 : sélection du bien ———
    document.querySelectorAll('.bien-radio').forEach(radio => {
        radio.addEventListener('change', function () {
            // Reset visuel des tiles
            document.querySelectorAll('.bien-tile').forEach(t => {
                t.classList.remove('border-[#2d1a4a]', 'bg-[#2d1a4a]/5');
                t.classList.add('border-slate-200');
            });
            this.closest('label').querySelector('.bien-tile').classList.add('border-[#2d1a4a]', 'bg-[#2d1a4a]/5');
            this.closest('label').querySelector('.bien-tile').classList.remove('border-slate-200');

            bienSelectionne = this.value;

            // Reset étapes suivantes
            dateSelectionnee  = null;
            heureSelectionnee = null;
            document.getElementById('input-date').value  = '';
            document.getElementById('input-heure').value = '';
            document.getElementById('section-heure').classList.add('hidden');
            document.getElementById('section-submit').classList.add('hidden');
            resetHeures();

            // Afficher étape 2
            document.getElementById('section-date').classList.remove('hidden');
        });
    });

    // ——— Étape 2 : sélection de la date ———
    document.getElementById('input-date').addEventListener('change', function () {
        dateSelectionnee  = this.value;
        heureSelectionnee = null;
        document.getElementById('input-heure').value = '';
        document.getElementById('section-submit').classList.add('hidden');
        resetHeures();

        if (dateSelectionnee) {
            document.getElementById('section-heure').classList.remove('hidden');
        }
    });

    // ——— Étape 3 : sélection de l'heure ———
    document.querySelectorAll('.heure-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            resetHeures();
            this.classList.add('border-[#2d1a4a]', 'bg-[#2d1a4a]', 'text-white');
            this.classList.remove('border-slate-200', 'text-slate-600');

            heureSelectionnee = this.dataset.heure;
            document.getElementById('input-heure').value = heureSelectionnee;

            // Afficher récap
            const adresse = document.querySelector('.bien-radio:checked')?.dataset.adresse ?? '';
            const dateObj = new Date(dateSelectionnee + 'T00:00:00');
            const dateFr  = dateObj.toLocaleDateString('fr-FR', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });

            document.getElementById('recap-visite').innerHTML =
                `<i class="fas fa-check-circle text-[#2d1a4a] mr-2"></i>
                 <strong>${adresse}</strong> — ${dateFr} à <strong>${heureSelectionnee}</strong>`;
            document.getElementById('section-submit').classList.remove('hidden');
        });
    });

    function resetHeures() {
        document.querySelectorAll('.heure-btn').forEach(b => {
            b.classList.remove('border-[#2d1a4a]', 'bg-[#2d1a4a]', 'text-white');
            b.classList.add('border-slate-200', 'text-slate-600');
        });
    }
});
</script>
@endsection