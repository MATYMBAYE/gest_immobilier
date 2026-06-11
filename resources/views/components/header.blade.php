

<header
    class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-xl shadow-lg"
>
    <div class="container mx-auto px-6">

        <div class="flex justify-between items-center py-4">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3">

                <div
                    class="w-12 h-12 rounded-full bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] flex items-center justify-center"
                >
                    <span class="font-bold text-[#14204d] text-xl">
                        S
                    </span>
                </div>

                <div>
                    <h2 class="font-bold text-[#14204d]">
                        SEN HABITA
                    </h2>

                    <p class="text-xs text-gray-500">
                        Immobilier 
                    </p>
                </div>

            </a>

            <!-- Menu desktop -->
            <nav class="hidden lg:flex items-center gap-10">

                <a
                    href="{{ url('/') }}"
                    class="text-[#14204d] hover:text-[#FED9B7] font-medium transition"
                >
                    Accueil
                </a>

                <a
                    href="{{ url('/featured-properties') }}"
                    class="text-[#14204d] hover:text-[#FED9B7] font-medium transition"
                >
                    Nos biens
                </a>

                <a
                    href="#process"
                    class="text-[#14204d] hover:text-[#FED9B7] font-medium transition"
                >
                    Processus
                </a>

                

                <a
                    href="#contact"
                    class="text-[#14204d] hover:text-[#FED9B7] font-medium transition"
                >
                    Contact
                </a>

            </nav>

            <!-- Téléphone + connexion -->
            <div class="hidden lg:flex items-center gap-5">

                

                @guest
                    <a href="{{ route('login') }}" class="bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] font-semibold px-4 py-2 rounded-full hover:opacity-95 transition">
                        Connexion
                    </a>
                @endguest

                @auth
                    @php $role = auth()->user()->role ?? null; @endphp
                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-[#14204d] hover:text-[#FED9B7] font-medium transition">Mon compte</a>
                    @elseif($role === 'agent')
                        <a href="{{ route('agent.dashboard') }}" class="text-[#14204d] hover:text-[#FED9B7] font-medium transition">Mon compte</a>
                    @elseif($role === 'client')
                        <a href="{{ route('client.dashboard') }}" class="text-[#14204d] hover:text-[#FED9B7] font-medium transition">Mon compte</a>
                    @endif
                @endauth

                <a
                    href="tel:+221123456789"
                    class="flex items-center gap-2 text-[#14204d]"
                >
                    <i class="fas fa-phone"></i>
                    +221 12 345 67 89
                </a>

            </div>

            <!-- Bouton mobile -->
            <button
                id="menuBtn"
                class="lg:hidden text-[#14204d] text-2xl"
            >
                <i class="fas fa-bars"></i>
            </button>

        </div>

        <!-- Menu mobile -->
        <div
            id="mobileMenu"
            class="hidden lg:hidden pb-5"
        >

            <div class="flex flex-col gap-4">

                <a href="{{ url('/') }}">Accueil</a>

                <a href="{{ url('/featured-properties') }}">
                    Nos biens
                </a>

                <a href="#process">
                    Processus
                </a>

                <a href="#blog">
                    Blog
                </a>


                <a href="#contact">
                    Contact
                </a>

                @guest
                    <a href="{{ route('login') }}" class="mt-2 inline-block bg-[#FED9B7] text-[#14204d] px-4 py-2 rounded-full font-semibold">
                        Connexion
                    </a>
                @endguest

                @auth
                    @php $role = auth()->user()->role ?? null; @endphp
                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="mt-2">Mon compte</a>
                    @elseif($role === 'agent')
                        <a href="{{ route('agent.dashboard') }}" class="mt-2">Mon compte</a>
                    @elseif($role === 'client')
                        <a href="{{ route('client.dashboard') }}" class="mt-2">Mon compte</a>
                    @endif
                @endauth


            </div>

        </div>

    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const menuBtn = document.getElementById("menuBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    menuBtn.addEventListener("click", function () {
        mobileMenu.classList.toggle("hidden");
    });

});
</script>

@guest
<!-- Login modal -->
<div id="loginModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="font-semibold">Connexion</h3>
            <button id="closeLoginModal" class="text-gray-600 hover:text-gray-900">✕</button>
        </div>

        <form method="POST" action="{{ route('login') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="role_select" class="block text-sm font-medium text-gray-700">Se connecter en tant que</label>
                <select id="role_select" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Choisir un rôle (démo)</option>
                    <option value="admin">Admin</option>
                    <option value="agent">Agent</option>
                    <option value="client">Client</option>
                </select>
            </div>

            <div>
                <label for="modal_email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="modal_email" name="email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 p-2">
            </div>

            <div>
                <label for="modal_password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <input id="modal_password" name="password" type="password" required class="mt-1 block w-full rounded-md border-gray-300 p-2">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
                </label>

                <button type="submit" class="bg-[#14204d] text-white px-4 py-2 rounded-md">Se connecter</button>
            </div>

            <p class="text-sm text-gray-500">Sélectionnez un rôle pour préremplir un compte démo (email/password).</p>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('loginModal');
    const openButtons = document.querySelectorAll('.open-login-modal');
    const closeBtn = document.getElementById('closeLoginModal');
    const roleSelect = document.getElementById('role_select');
    const emailInput = document.getElementById('modal_email');
    const passInput = document.getElementById('modal_password');

    const demo = {
        admin: {email: 'admin@senhabit.com', password: 'password'},
        agent: {email: 'agent@senhabit.com', password: 'password'},
        client: {email: 'client@senhabit.com', password: 'password'},
    };

    openButtons.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // focus email
        setTimeout(()=> emailInput.focus(), 50);
    }));

    closeBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    roleSelect.addEventListener('change', () => {
        const val = roleSelect.value;
        if(demo[val]){
            emailInput.value = demo[val].email;
            passInput.value = demo[val].password;
        }
    });
});
</script>
@endguest