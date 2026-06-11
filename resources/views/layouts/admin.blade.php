<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','SenHabit')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-background">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Contenu -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        @include('components.navbar')

        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>