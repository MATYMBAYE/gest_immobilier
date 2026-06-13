<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — SenHabita</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-[#14204d] to-[#0f172a] min-h-screen flex items-center justify-center px-4">

<div class="w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] flex items-center justify-center shadow-lg">
                <span class="font-bold text-[#14204d] text-2xl">S</span>
            </div>
            <div class="text-left">
                <h1 class="text-2xl font-bold text-white">SenHabita</h1>
                <p class="text-xs text-white/50">Immobilier Premium</p>
            </div>
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-2xl p-8">
        <h2 class="text-xl font-bold text-slate-800 mb-1">Connexion</h2>
        <p class="text-sm text-slate-400 mb-6">Entrez vos identifiants pour accéder à votre espace</p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-4 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse e-mail</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-envelope text-sm"></i></span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#14204d] outline-none
                           @error('email') border-red-300 @enderror">
                </div>
                @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-lock text-sm"></i></span>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-[#14204d] outline-none
                           @error('password') border-red-300 @enderror">
                </div>
                @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#14204d]">
                    Se souvenir de moi
                </label>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-[#14204d] hover:underline">Mot de passe oublié ?</a>
                @endif
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-[#14204d] to-[#1e3a8a] text-white font-semibold py-3 rounded-xl hover:opacity-90 transition shadow-lg flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i>
                Se connecter
            </button>
        </form>

        <!-- Hints for demo -->
        <!-- <div class="mt-6 p-4 bg-slate-50 rounded-xl">
            <p class="text-xs font-medium text-slate-500 mb-2">Comptes de démonstration :</p>
            <div class="space-y-1 text-xs text-slate-400">
                <p><span class="font-medium text-slate-600">Admin :</span> admin@senhabit.com / password</p>
                <p><span class="font-medium text-slate-600">Agent :</span> agent@senhabit.com / password</p>
                <p><span class="font-medium text-slate-600">Client :</span> client@senhabit.com / password</p>
            </div>
        </div> -->
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-white/60 hover:text-white text-sm transition">
            ← Retour à l'accueil
        </a>
    </div>
</div>
</body>
</html>
