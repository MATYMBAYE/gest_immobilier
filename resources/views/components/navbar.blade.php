<header
class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">

    <div>

        <h2 class="text-2xl font-semibold text-primary">
            Tableau de bord
        </h2>

    </div>

    <div class="flex items-center gap-4">

        <div class="text-right">

            <p class="font-semibold">
                {{ auth()->user()->name ?? 'Admin' }}
            </p>

            <small class="text-gray-500">
                {{ auth()->user()->role ?? 'Administrateur' }}
            </small>

        </div>

        <div
        class="w-10 h-10 rounded-full bg-accent flex items-center justify-center text-white font-bold">

            {{ substr(auth()->user()->name ?? 'A',0,1) }}

        </div>

    </div>

</header>