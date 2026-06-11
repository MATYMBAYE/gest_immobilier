@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">
            Total Biens
        </h3>

        <p class="text-3xl font-bold text-primary">
            {{ $totalBiens }}
        </p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">
            Clients
        </h3>

        <p class="text-3xl font-bold text-accent">
            {{ $clients }}
        </p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">
            Visites
        </h3>

        <p class="text-3xl font-bold text-green-600">
            {{ $visites }}
        </p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">
            Transactions
        </h3>

        <p class="text-3xl font-bold text-purple-600">
            {{ $transactions }}
        </p>
    </div>

</div>

@endsection