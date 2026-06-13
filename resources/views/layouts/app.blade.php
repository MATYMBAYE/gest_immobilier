<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SenHabita') — Gestion Immobilière</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">

@auth
    {{-- Layout avec sidebar pour utilisateurs connectés --}}
    <div class="flex min-h-screen">

        {{-- SIDEBAR selon rôle --}}
        @if(auth()->user()->role === 'admin')
            @include('layouts.partials.sidebar-admin')
        @elseif(auth()->user()->role === 'agent')
            @include('layouts.partials.sidebar-agent')
        @else
            @include('layouts.partials.sidebar-client')
        @endif

        {{-- Contenu principal --}}
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            {{-- Topbar --}}
            <header class="bg-white shadow-sm sticky top-0 z-30 flex items-center justify-between px-8 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">@yield('page-title', 'Tableau de bord')</h2>
                    <p class="text-xs text-slate-400">@yield('page-subtitle', '')</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
                    <span class="bg-[#14204d] text-white text-xs px-3 py-1 rounded-full capitalize">{{ auth()->user()->role }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <!-- <button type="submit" class="text-sm text-red-500 hover:text-red-700 flex items-center gap-1">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button> -->
                    </form>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-8 pt-4">
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
            </div>

            <main class="flex-1 px-8 py-4">
                @yield('content')
            </main>

            <footer class="text-center text-xs text-slate-400 py-4 border-t">
                © {{ date('Y') }} SenHabita — Gestion Immobilière Premium
            </footer>
        </div>
    </div>

@else
    {{-- Layout public --}}
    @include('components.header')
    <main>@yield('content')</main>
    @include('components.footer')
@endauth

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
