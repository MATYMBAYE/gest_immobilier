@extends('layouts.app')
@section('title','Disponibilités')
@section('page-title','Créneaux de visite')
@section('page-subtitle','Gérer les horaires pour « {{ $bien->adresse }} »')

@section('content')
<div class="max-w-3xl space-y-6">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-800">Créneaux définis</h2>
                <p class="text-xs text-slate-400 mt-0.5">Les clients voient ces horaires pour planifier leurs visites</p>
            </div>
            <a href="{{ route('agent.biens.show', $bien) }}"
               class="text-xs text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Retour au bien
            </a>
        </div>

        @if($disponibilites->isEmpty())
        <div class="text-center py-12 text-slate-400">
            <i class="fas fa-calendar-times text-3xl mb-3 block"></i>
            <p class="text-sm">Aucun créneau défini. Ajoutez des plages horaires ci-dessous.</p>
        </div>
        @else
        <div class="divide-y divide-slate-50">
            @foreach($disponibilites as $d)
            <div class="px-6 py-4 flex items-center gap-4">
                <div class="w-10 h-10 bg-[#1a3a2a]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calendar-day text-[#1a3a2a] text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-slate-800">{{ $d->nom_jour }}</p>
                    <p class="text-xs text-slate-400">{{ substr($d->heure_debut,0,5) }} → {{ substr($d->heure_fin,0,5) }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs px-2 py-1 rounded-full {{ $d->actif ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                        {{ $d->actif ? 'Actif' : 'Désactivé' }}
                    </span>
                    <form method="POST"
                          action="{{ route('agent.biens.disponibilites.destroy', [$bien, $d]) }}"
                          onsubmit="return confirm('Supprimer ce créneau ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 transition text-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-800 mb-5">Ajouter un créneau</h2>
        <form method="POST" action="{{ route('agent.biens.disponibilites.store', $bien) }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Jours de la semaine</label>
                <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                    @foreach(\App\Models\Disponibilite::JOURS as $idx => $nom)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="jours[]" value="{{ $idx }}" class="sr-only jour-check">
                        <div class="jour-tile border-2 border-slate-200 rounded-xl py-2 text-center text-xs font-medium text-slate-600 hover:border-[#1a3a2a] transition select-none">
                            {{ substr($nom, 0, 3) }}
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('jours')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Heure de début</label>
                    <input type="time" name="heure_debut" value="{{ old('heure_debut','08:00') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1a3a2a]">
                    @error('heure_debut')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Heure de fin</label>
                    <input type="time" name="heure_fin" value="{{ old('heure_fin','17:00') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1a3a2a]">
                    @error('heure_fin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <p class="text-xs text-slate-400 bg-slate-50 rounded-xl px-4 py-3">
                <i class="fas fa-info-circle mr-1"></i>
                Des créneaux d'1h seront proposés aux clients dans cette plage.
                Ex : 08h00 → 17h00 génère 9 créneaux (08:00, 09:00 … 16:00).
            </p>

            <button type="submit"
                    class="bg-[#1a3a2a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Ajouter le(s) créneau(x)
            </button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.jour-check').forEach(cb => {
    cb.addEventListener('change', function () {
        const tile = this.closest('label').querySelector('.jour-tile');
        if (this.checked) {
            tile.classList.add('border-[#1a3a2a]', 'bg-[#1a3a2a]', 'text-white');
            tile.classList.remove('border-slate-200', 'text-slate-600');
        } else {
            tile.classList.remove('border-[#1a3a2a]', 'bg-[#1a3a2a]', 'text-white');
            tile.classList.add('border-slate-200', 'text-slate-600');
        }
    });
});
</script>
@endsection