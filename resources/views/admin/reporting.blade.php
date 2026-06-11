
@extends('layouts.app')
@section('title','Reporting')
@section('page-title','Rapports & Statistiques')

@section('content')
<div class="grid md:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-slate-500 mb-1">Biens disponibles</h3>
        <p class="text-3xl font-bold text-emerald-600">{{ $biens_disponibles }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-slate-500 mb-1">Biens réservés</h3>
        <p class="text-3xl font-bold text-amber-500">{{ $biens_reserves }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-slate-500 mb-1">Biens vendus/loués</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $biens_vendus }}</p>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="font-semibold text-slate-700 mb-4">Revenus mensuels</h3>
        <div class="h-56"><canvas id="revenusChart"></canvas></div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="font-semibold text-slate-700 mb-4">Statuts des biens</h3>
        <div class="h-56"><canvas id="statutsChart"></canvas></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('revenusChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($revenus_mensuels->keys()->map(fn($m) => ['Jan','Fév','Mar','Avr','Mai','Jui','Jul','Aoû','Sep','Oct','Nov','Déc'][$m-1] ?? $m)->values()) !!},
        datasets:[{ label:'Montant (FCFA)', data:{!! json_encode($revenus_mensuels->values()) !!}, backgroundColor:'#14204d', borderRadius:6 }]
    },
    options:{ responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
});
new Chart(document.getElementById('statutsChart'), {
    type:'doughnut',
    data:{
        labels:['Disponible','Réservé','Vendu/Loué'],
        datasets:[{ data:[{{ $biens_disponibles }},{{ $biens_reserves }},{{ $biens_vendus }}], backgroundColor:['#10B981','#F59E0B','#3B82F6'] }]
    },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom' } } }
});
</script>
@endpush
