<aside class="w-64 bg-[#1a3a2a] text-white min-h-screen flex flex-col fixed left-0 top-0 z-40">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-400 flex items-center justify-center">
                <span class="font-bold text-white text-lg">A</span>
            </div>
            <div>
                <h1 class="text-base font-bold">SenHabita</h1>
                <p class="text-xs text-white/50">Espace Agent</p>
            </div>
        </div>
    </div>
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        @php $route = request()->route()->getName(); @endphp
        @php
       $links = [
    ['route'=>'agent.dashboard','icon'=>'fa-tachometer-alt','label'=>'Dashboard'],
    ['route'=>'agent.biens.index','icon'=>'fa-building','label'=>'Mes Biens'],
    ['route'=>'agent.clients.index','icon'=>'fa-users','label'=>'Mes Clients'],
    ['route'=>'agent.visites.index','icon'=>'fa-calendar-check','label'=>'Mes Visites'],
    ['route'=>'agent.demandes.index','icon'=>'fa-comments','label'=>'Demandes clients'],
    ['route'=>'agent.transactions.index','icon'=>'fa-exchange-alt','label'=>'Transactions'],
];
        @endphp
        @foreach($links as $l)
        <a href="{{ route($l['route']) }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition text-sm
           {{ str_starts_with($route ?? '', explode('.',$l['route'])[0].'.'.(explode('.',$l['route'])[1] ?? '')) ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-white/80' }}">
            <i class="fas {{ $l['icon'] }} w-4 text-center"></i>
            {{ $l['label'] }}
        </a>
        @endforeach
    </nav>
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex items-center gap-3 w-full px-4 py-2.5 rounded-lg hover:bg-red-600/60 transition text-sm text-white/80">
                <i class="fas fa-sign-out-alt w-4"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>
