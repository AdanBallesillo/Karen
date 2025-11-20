<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <title>Princesas de disney</title>
</head>
<body class=bg-[#305859]>
@extends('layouts.app')

@section('content')

<style>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

</style>

<div class="max-w-4xl mx-auto mt-10">

    

    <div class="{{ $house['color'] }} text-white p-8 rounded-2xl shadow-xl relative">


        {{-- Escudo de la casa flotando --}}
        <img src="{{ $house['logo'] }}"
             class="w-28 h-28 absolute -top-10 left-1/2 transform -translate-x-1/2  drop-shadow-2xl">

        <h1 class="text-4xl font-bold text-center mt-14 mb-4 drop-shadow-lg">
            {{ $house['name'] }}
        </h1>

        <p class="text-center text-lg italic mb-6 opacity-90">
            "{{ $house['description'] }}"
        </p>

        <div class="grid grid-cols-2 gap-6 text-lg">
            <p><strong>Animal:</strong> {{ $house['animal'] }}</p>
            <p><strong>Fundador:</strong> {{ $house['founder'] }}</p>
        </div>

       
</div>

@endsection

</body>
</html>