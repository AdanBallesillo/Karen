<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mundo HarryPotter</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-[#305859]">
    @extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <header class="mb-8" >
        <h1 class="text-xl font-bold text-white text-center">Estudiantes de Hogwarts</h1>
        <p class="text-white mt-2 text-center">Los estudiantes más relevantes </p>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($characters as $char)
            <a href="{{ route('hp.show', $char['id']) }}" class="block transform hover:scale-[1.02] transition">
                <div class="rounded-xl overflow-hidden shadow-lg">
                    <!-- Card top: imagen -->
                    <div class="h-56 w-full overflow-hidden">
                        <img src="{{ $char['image'] }}" alt="{{ $char['name'] }}" class="w-full h-full object-cover">
                    </div>

                    <!-- Card body: coloreado por casa -->
                   <div class="p-4 
    @switch($char['house'])
        @case('Gryffindor') bg-[#902214] text-[#E4E16A] @break
        @case('Slytherin') bg-[#22A85C] text-black @break
        @case('Ravenclaw') bg-[#228DA8] text-black @break
        @case('Hufflepuff') bg-[#CAC830] text-yellow-800 @break
        @default bg-gray-200 text-gray-900
    @endswitch
">
                        <h2 class="text-lg font-bold">{{ $char['name'] }}</h2>
                        <p class="text-sm mt-1">@if(!empty($char['house'])) Casa: <span class="font-semibold">{{ $char['house'] }}</span> @endif</p>
                        <p class="text-xs mt-2 text-gray-700 bg-white/60 inline-block px-2 py-1 rounded">
                            Actor: {{ $char['actor'] ?? 'Desconocido' }}
                        </p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

</div>
@endsection

</body>
</html>
