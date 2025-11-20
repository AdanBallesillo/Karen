<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HPController extends Controller
{
    // Cache key
    protected $cacheKey = 'hp_students_all';

    // Mapea casa -> clases Tailwind y logo
    protected $housesInfo = [
        'Gryffindor' => [
            'name' => 'Gryffindor',
            'color' => 'bg-[#990505] text-[#E4E16A]',
            'animal' => 'León',
            'founder' => 'Godric Gryffindor',
            'description' => 'Los valientes de Hogwarts, conocidos por su coraje, determinación y fuerza moral.',
            'logo' => '/imagenes/houses/gryffindor.png',
        ],
        'Slytherin' => [
            'name' => 'Slytherin',
            'color' => 'bg-[#22A85C] text-black',
            'animal' => 'Serpiente',
            'founder' => 'Salazar Slytherin',
            'description' => 'Ambición, astucia y liderazgo. Su casa es asociada con la grandeza.',
            'logo' => '/imagenes/houses/slytherin.png',
        ],
        'Ravenclaw' => [
            'name' => 'Ravenclaw',
            'color' => 'bg-[#228DA8] text-black',
            'animal' => 'Águila',
            'founder' => 'Rowena Ravenclaw',
            'description' => 'La casa de la inteligencia, creatividad y sabiduría.',
            'logo' => '/imagenes/houses/ravenclaw.png',
        ],
        'Hufflepuff' => [
            'name' => 'Hufflepuff',
            'color' => 'bg-[#CAC830] text-yellow-800',
            'animal' => 'Tejón',
            'founder' => 'Helga Hufflepuff',
            'description' => 'Lealtad, paciencia y trabajo duro. La casa más noble de Hogwarts.',
            'logo' => '/imagenes/houses/hufflepuff.png',
        ],
    ];

    /**
     * Obtener estudiantes (cacheado).
     * Devuelve un array de personajes (cada elemento es el JSON tal cual de la API).
     */
    protected function getStudents(): array
    {
        // Cache por 12 horas
        return Cache::remember($this->cacheKey, now()->addHours(12), function () {
            $response = Http::get('https://hp-api.onrender.com/api/characters/students');

            if (!$response->successful()) {
                return []; // evitar romper la app
            }

            $data = $response->json();

            // Asegurarnos que devolvemos array
            if (!is_array($data)) {
                return [];
            }

            return $data;
        });
    }

    /**
     * Index: top 20 personajes relevantes
     */
    public function index()
    {
        $students = $this->getStudents();

        // Filtrar válidos (imagen + casa + nombre)
        $valid = array_filter($students, function ($c) {
            return !empty($c['image']) && !empty($c['house']) && !empty($c['name']);
        });

        // Tomar primeros 20 (puedes cambiar criterio luego)
        $top = array_slice(array_values($valid), 0, 20);

        // Añadir clase de house (tailwind) y fallback
        $top = array_map(function ($c) {
            $house = $c['house'] ?? null;
            $class = $this->housesInfo[$house]['color'] ?? 'from-gray-300 to-gray-400';
            $c['_houseClass'] = $class;
            return $c;
        }, $top);

        return view('hp.index', [
            'characters' => $top
        ]);
    }

    /**
     * Show: detalle de personaje por id
     */
    public function show($id)
    {
        $students = $this->getStudents();

        $found = null;
        foreach ($students as $c) {
            if (isset($c['id']) && (string)$c['id'] === (string)$id) {
                $found = $c;
                break;
            }
        }

        if (!$found) {
            abort(404, 'Personaje no encontrado');
        }

        // nick (primer alternate_name si existe)
        $nickname = (!empty($found['alternate_names']) && is_array($found['alternate_names'])) ? ($found['alternate_names'][0] ?? null) : null;

        // Añadir clase de casa para la vista
        $house = $found['house'] ?? null;
        $found['_houseClass'] = $this->housesInfo[$house]['color'] ?? 'from-gray-300 to-gray-400';
        $found['_houseLogo'] = $this->housesInfo[$house]['logo'] ?? null;

        return view('hp.show', [
            'character' => $found,
            'nickname' => $nickname
        ]);
    }

    /**
     * House: vista informativa de la casa
     */
    public function house($house)
    {
        // Normalizar capitalización tal cual las claves en $housesInfo
        $houseKey = $house;

        if (!isset($this->housesInfo[$houseKey])) {
            abort(404, 'Casa no encontrada');
        }

        $info = $this->housesInfo[$houseKey];

        // Filtrar otros personajes de la misma casa (máx 10)
        $students = collect($this->getStudents());
        $characters = $students->where('house', $houseKey)->take(10)->all();

        return view('hp.house', [
            'house' => $info,
            'characters' => $characters
        ]);
    }
}
