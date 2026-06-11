@php
    $user = Auth::user();
@endphp

<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <!-- Lien Home toujours visible -->
    <x-nav-link :href="url('/')" :active="request()->is('/')">
        {{ __('Home') }}
    </x-nav-link>

    @auth
        @if($user->role === 'admin')
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                {{ __('Dashboard Admin') }}
            </x-nav-link>
        @elseif($user->role === 'agent')
            <x-nav-link :href="route('agent.dashboard')" :active="request()->routeIs('agent.dashboard')">
                {{ __('Dashboard Agent') }}
            </x-nav-link>
        @elseif($user->role === 'client')
            <x-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')">
                {{ __('Dashboard Client') }}
            </x-nav-link>
        @endif

        <!-- Bouton Log Out -->
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <x-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-nav-link>
        </form>
    @endauth

    @guest
        <!-- Liens pour visiteurs non connectés -->
        <x-nav-link :href="route('login')" :active="request()->routeIs('login')">
            {{ __('Login') }}
        </x-nav-link>
        <x-nav-link :href="route('register')" :active="request()->routeIs('register')">
            {{ __('Register') }}
        </x-nav-link>
    @endguest
</div>
