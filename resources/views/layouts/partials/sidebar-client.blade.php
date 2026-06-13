<aside class="w-64 bg-[#2d1a4a] text-white min-h-screen flex flex-col fixed left-0 top-0 z-40">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-purple-400 flex items-center justify-center">
                <span class="font-bold text-white text-lg">C</span>
            </div>
            <div>
                <h1 class="text-base font-bold">SenHabita</h1>
                <p class="text-xs text-white/50">Espace Client</p>
            </div>
        </div>
    </div>
   <nav class="flex-1 p-4 space-y-1">
    @php
    $links = [
        ['route'=>'client.dashboard','icon'=>'fa-tachometer-alt','label'=>'Dashboard'],
        ['route'=>'client.biens.index','icon'=>'fa-search','label'=>'Rechercher des biens'],
        ['route'=>'client.visites.index','icon'=>'fa-calendar','label'=>'Mes Visites'],
        ['route'=>'client.demandes.index','icon'=>'fa-comments','label'=>'Mes demandes'],
    ];
    @endphp
    @foreach($links as $l)
    <a href="{{ route($l['route']) }}"
       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition text-sm hover:bg-white/10 text-white/80">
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
