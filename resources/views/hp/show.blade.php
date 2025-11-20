<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <title>Mundo HarryPotter</title>
</head>
<body class=bg-[#305859]>
   @extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6">

    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-3">
        <!-- Imagen -->
        <div class="md:col-span-1">
            <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="w-full h-full object-cover">
        </div>

        <!-- Info -->
        <div class="p-6 md:col-span-2 {{ $character['_houseClass'] }}">
            <h1 class="text-3xl font-bold text-gray-900">{{ $character['name'] }}</h1>

            @if($nickname)
            <p class="mt-2 text-gray-800"><strong>Apodo:</strong> {{ $nickname }}</p>
            @endif

            <div class="mt-4 text-gray-800 ">
                <p><strong>Fecha de nacimiento:</strong> {{ $character['dateOfBirth'] ?? 'Desconocido' }}</p>
                <p><strong>Año de nacimiento:</strong> {{ $character['yearOfBirth'] ?? '—' }}</p>
                <p><strong>Género:</strong> {{ $character['gender'] ?? '—' }}</p>
                <p><strong>Especie:</strong> {{ $character['species'] ?? '—' }}</p>
                <p><strong>Ancestría:</strong> {{ $character['ancestry'] ?? '—' }}</p>
                <p><strong>Color de ojos:</strong> {{ $character['eyeColour'] ?? '—' }}</p>
                <p><strong>Color de pelo:</strong> {{ $character['hairColour'] ?? '—' }}</p>
                <p><strong>Patronus:</strong> {{ $character['patronus'] ?? '—' }}</p>
                <p><strong>Actor:</strong> {{ $character['actor'] ?? '—' }}</p>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold mb-2">Varita</h3>
                @if(!empty($character['wand']) && is_array($character['wand']))
                    <p><strong>Madera:</strong> {{ $character['wand']['wood'] ?? '—' }}</p>
                    <p><strong>Núcleo:</strong> {{ $character['wand']['core'] ?? '—' }}</p>
                    <p><strong>Longitud:</strong> {{ $character['wand']['length'] ?? '—' }}</p>
                @else
                    <p>Desconocida</p>
                @endif
            </div>

            @if(!empty($character['alternate_names']) && is_array($character['alternate_names']))
                <div class="mt-6">
                    <h3 class="font-semibold mb-2">Otros nombres / apodos</h3>
                    <ul class="list-disc pl-6 text-gray-800">
                        @foreach($character['alternate_names'] as $alt)
                            <li>{{ $alt }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div> <br><br><br>
    <div class=text-center>
        <a href="{{ route('hp.index') }}" class="inline-block mb-6 text-sm text-black hover:underline ">← Volver a la lista</a>

    </div>
    @if($character['house'])
    <div class="mt-6 text-center">
        <a href="{{ route('hp.house', $character['house']) }}"
           class=" bg-black text-white px-4 py-2 rounded-lg hover:bg-black-100">
           Ver Casa de {{ $character['house'] }} 
        </a>
    </div>
@endif
</div>
@endsection
    
</body>
</html>