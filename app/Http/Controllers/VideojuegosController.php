<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideojuegoRequest;
use App\Models\Videojuegos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VideojuegosController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $aliasJuegos = [
            'gta' => 'Grand Theft Auto',
            'gta 5' => 'Grand Theft Auto V',
            'gta 6' => 'Grand Theft Auto VI',
            'ds3' => 'Dark Souls III',
            'rdr2' => 'Red Dead Redemption 2',
            're4' => 'Resident Evil 4',
            'sf6' => 'Street Fighter 6',
            'ff7 remake' => 'Final Fantasy VII Remake Intergrade',
            'ff16' => 'Final Fantasy XVI',
            'bg3' => 'Baldur’s Gate 3',
            'mk1' => 'Mortal Kombat 1',
        ];

        $videojuegos = Videojuegos::when($buscar !== '', function ($query) use ($buscar, $aliasJuegos) {
            $like = '%'.addcslashes($buscar, '%_\\').'%';
            $termino = strtolower($buscar);

            $query->where(function ($filtro) use ($like, $termino, $aliasJuegos) {
                $filtro->where('nombre', 'like', $like);

                if (isset($aliasJuegos[$termino])) {
                    $filtro->orWhere('nombre', 'like', $aliasJuegos[$termino].'%');
                }
            });
        })->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.videojuegos.index', compact('videojuegos'));
    }

    public function create()
    {
        $videojuego = new Videojuegos();
        $clasificaciones = DB::table('clasificaciones_esrb')->orderBy('codigo')->get();
        $plataformas = DB::table('plataformas')->where('activo', 1)->orderBy('nombre')->get();
        $generos = DB::table('generos')->orderBy('nombre')->get();
        $desarrolladores = DB::table('desarrolladores')->orderBy('nombre')->get();

        return view('admin.videojuegos.create', compact('videojuego', 'clasificaciones', 'plataformas', 'generos', 'desarrolladores'));
    }

    public function store(VideojuegoRequest $request)
    {
        $datos = $request->validated();

        $videojuego = new Videojuegos();
        $videojuego->nombre = $datos['nombre'];
        $videojuego->descripcion = $datos['descripcion'] ?? null;
        $videojuego->trailer = $datos['trailer'] ?? null;
        $videojuego->requisitos_tecnicos = $datos['requisitos_tecnicos'] ?? null;
        $videojuego->fecha_lanzamiento = $datos['fecha_lanzamiento'] ?? null;
        $videojuego->es_preventa = $datos['es_preventa'];
        $videojuego->clasificacion_esrb_id = $datos['clasificacion_esrb_id'];
        $videojuego->activo = $datos['activo'];
        $videojuego->portada = $request->file('portada_archivo')
            ? 'storage/'.$request->file('portada_archivo')->storeAs('juegos', Str::uuid().'.'.$request->file('portada_archivo')->extension(), 'public')
            : null;

        $galeria = [];
        foreach ($request->file('imagenes_archivo', []) as $imagen) {
            $galeria[] = 'storage/'.$imagen->storeAs('juegos', Str::uuid().'.'.$imagen->extension(), 'public');
        }
        $videojuego->imagenes = implode("\n", $galeria);
        DB::transaction(function () use ($videojuego, $datos) {
            $videojuego->save();
            $this->guardarRelaciones($videojuego->id, $datos);
            $this->guardarProductoVinculado($videojuego);
        });

        return redirect()->route('admin.videojuegos.edit', $videojuego->id)->with('success', 'Videojuego ingresado correctamente.');
    }

    public function edit(Videojuegos $videojuego)
    {
        $clasificaciones = DB::table('clasificaciones_esrb')->orderBy('codigo')->get();
        $plataformas = DB::table('plataformas')->orderBy('nombre')->get();
        $generos = DB::table('generos')->orderBy('nombre')->get();
        $desarrolladores = DB::table('desarrolladores')->orderBy('nombre')->get();
        $plataformasElegidas = DB::table('videojuego_plataforma')->where('videojuego_id', $videojuego->id)->pluck('plataforma_id')->all();
        $generosElegidos = DB::table('videojuego_genero')->where('videojuego_id', $videojuego->id)->pluck('genero_id')->all();
        $desarrolladoresElegidos = DB::table('videojuego_desarrollador')->where('videojuego_id', $videojuego->id)->pluck('desarrollador_id')->all();
        $imagenesGuardadas = preg_split('/\R+/', (string) $videojuego->imagenes, -1, PREG_SPLIT_NO_EMPTY);
        $productoVinculado = DB::table('productos')->where('videojuego_id', $videojuego->id)->first(['id', 'nombre']);
        $tieneVarianteActiva = $productoVinculado && DB::table('producto_variantes')
            ->where('producto_id', $productoVinculado->id)->where('activo', 1)->exists();

        return view('admin.videojuegos.edit', compact('videojuego', 'clasificaciones', 'plataformas', 'generos', 'desarrolladores', 'plataformasElegidas', 'generosElegidos', 'desarrolladoresElegidos', 'imagenesGuardadas', 'productoVinculado', 'tieneVarianteActiva'));
    }

    public function update(VideojuegoRequest $request, Videojuegos $videojuego)
    {
        $datos = $request->validated();

        $videojuego->nombre = $datos['nombre'];
        $videojuego->descripcion = $datos['descripcion'] ?? null;
        $videojuego->trailer = $datos['trailer'] ?? null;
        $videojuego->requisitos_tecnicos = $datos['requisitos_tecnicos'] ?? null;
        $videojuego->fecha_lanzamiento = $datos['fecha_lanzamiento'] ?? null;
        $videojuego->es_preventa = $datos['es_preventa'];
        $videojuego->clasificacion_esrb_id = $datos['clasificacion_esrb_id'];
        $videojuego->activo = $datos['activo'];
        if ($request->file('portada_archivo')) {
            $file = $request->file('portada_archivo');
            $videojuego->portada = 'storage/'.$file->storeAs('juegos', Str::uuid().'.'.$file->extension(), 'public');
        }
        $galeria = preg_split('/\R+/', (string) $videojuego->imagenes, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($request->file('imagenes_archivo', []) as $imagen) {
            $galeria[] = 'storage/'.$imagen->storeAs('juegos', Str::uuid().'.'.$imagen->extension(), 'public');
        }
        $videojuego->imagenes = implode("\n", array_unique($galeria));
        DB::transaction(function () use ($videojuego, $datos) {
            $videojuego->save();
            $this->guardarRelaciones($videojuego->id, $datos);
            $this->guardarProductoVinculado($videojuego);
        });

        return redirect()->route('admin.videojuegos.edit', $videojuego->id)->with('success', 'Videojuego actualizado correctamente.');
    }

    public function destroy(Videojuegos $videojuego)
    {
        $videojuego->update(['activo' => 0]);

        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego desactivado correctamente.');
    }

    private function guardarRelaciones(int $videojuegoId, array $datos): void
    {
        foreach ([
            'plataformas' => ['videojuego_plataforma', 'plataforma_id'],
            'generos' => ['videojuego_genero', 'genero_id'],
            'desarrolladores' => ['videojuego_desarrollador', 'desarrollador_id'],
        ] as $campo => [$tabla, $columna]) {
            DB::table($tabla)->where('videojuego_id', $videojuegoId)->delete();
            foreach ($datos[$campo] ?? [] as $id) {
                DB::table($tabla)->insertOrIgnore(['videojuego_id' => $videojuegoId, $columna => $id]);
            }
        }
    }

    private function guardarProductoVinculado(Videojuegos $videojuego): void
    {
        $categoriaId = DB::table('categorias')->where('nombre', 'Videojuegos')->value('id')
            ?? DB::table('categorias')->insertGetId([
                'nombre' => 'Videojuegos',
                'descripcion' => 'Juegos físicos y digitales para distintas plataformas.',
                'activo' => 1,
            ]);

        DB::table('productos')->updateOrInsert(
            ['videojuego_id' => $videojuego->id],
            [
                'categoria_id' => $categoriaId,
                'nombre' => $videojuego->nombre,
                'descripcion' => $videojuego->descripcion,
                'activo' => $videojuego->activo,
            ],
        );
    }
}
