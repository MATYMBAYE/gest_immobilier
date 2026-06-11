@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Tableau de bord')
@section('page-subtitle','Vue globale de l\'agence')

@section('content')
<div class="space-y-8">

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-5">
        @foreach([
            ['Biens','fa-building','bg-blue-500',$biens_count],
            ['Clients','fa-users','bg-emerald-500',$clients_count],
            ['Visites','fa-calendar-check','bg-purple-500',$visites_count],
            ['Transactions','fa-exchange-alt','bg-amber-500',$transactions_count],
            ['Commissions','fa-money-bill-wave','bg-rose-500',number_format($revenus_commissions,0,',',' ').' FCFA'],
        ] as $card)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 {{ $card[2] }} rounded-xl flex items-center justify-center">
                    <i class="fas {{ $card[1] }} text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">{{ $card[0] }}</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $card[3] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Statuts biens --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([
            ['Disponibles',$biens_disponibles,'bg-emerald-50 border-emerald-200 text-emerald-700'],
            ['Réservés',$biens_reserves,'bg-amber-50 border-amber-200 text-amber-700'],
            ['Vendus/Loués',$biens_vendus,'bg-blue-50 border-blue-200 text-blue-700'],
            ['Archivés',$biens_archives,'bg-gray-50 border-gray-200 text-gray-600'],
        ] as $s)
        <div class="rounded-xl border {{ $s[2] }} p-4">
            <p class="text-sm font-medium">{{ $s[0] }}</p>
            <p class="text-2xl font-bold mt-1">{{ $s[1] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Graphiques --}}
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-base font-semibold text-slate-700 mb-4">Répartition des biens</h3>
            <div class="h-56"><canvas id="biensChart"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-base font-semibold text-slate-700 mb-4">Transactions mensuelles</h3>
            <div class="h-56"><canvas id="transactionsChart"></canvas></div>
        </div>
    </div>

    {{-- Liens rapides --}}
    <div class="grid md:grid-cols-4 gap-4">
        @foreach([
            ['Ajouter un bien','biens.create','fa-plus-circle','bg-blue-600'],
            ['Nouveau client','clients.create','fa-user-plus','bg-emerald-600'],
            ['Planifier visite','visites.create','fa-calendar-plus','bg-purple-600'],
            ['Nouvelle transaction','transactions.create','fa-file-invoice-dollar','bg-amber-600'],
        ] as $a)
        <a href="{{ route($a[1]) }}"
           class="{{ $a[3] }} text-white rounded-xl p-4 flex items-center gap-3 hover:opacity-90 transition shadow-sm">
            <i class="fas {{ $a[2] }} text-xl"></i>
            <span class="font-medium text-sm">{{ $a[0] }}</span>
        </a>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('biensChart'), {
    type: 'doughnut',
    data: {
        labels: ['Disponible','Réservé','Vendu/Loué','Archivé'],
        datasets: [{ data: [{{ $biens_disponibles }},{{ $biens_reserves }},{{ $biens_vendus }},{{ $biens_archives }}],
            backgroundColor: ['#10B981','#F59E0B','#3B82F6','#6B7280'] }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom' } } }
});
new Chart(document.getElementById('transactionsChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($transactions_months) !!},
        datasets: [{ label:'Montant (FCFA)', data: {!! json_encode($transactions_values) !!},
            backgroundColor:'#14204d', borderRadius:6 }]
    },
    options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
});
</script>
@endpush
