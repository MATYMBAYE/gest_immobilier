<aside class="w-64 bg-[#14204d] text-white min-h-screen flex flex-col fixed">
    <!-- Logo / Titre -->
    <div class="p-6 border-b border-[#1c2a6b]">
        <h1 class="text-2xl font-bold tracking-wide">Admin Panel</h1>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('biens.index') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-building"></i>
            <span>Biens</span>
        </a>
        <a href="{{ route('clients.index') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-users"></i>
            <span>Clients</span>
        </a>
        <a href="{{ route('visites.index') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-calendar-check"></i>
            <span>Visites</span>
        </a>
        <a href="{{ route('transactions.index') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-exchange-alt"></i>
            <span>Transactions</span>
        </a>
        <a href="{{ route('reporting.index') }}" 
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#1c2a6b] transition">
            <i class="fas fa-chart-line"></i>
            <span>Reporting</span>
        </a>
    </nav>

    <!-- Déconnexion en bas -->
    <div class="p-4 border-t border-[#1c2a6b]">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                class="flex items-center gap-3 w-full p-3 rounded-lg hover:bg-red-600 transition text-left">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
