<?php

namespace App\Http\Controllers;

use App\Models\Videojuegos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VideojuegosController extends Controller
{
    public function index()
    {
        $videojuegos = Videojuegos::orderByDesc('id')->paginate(10);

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

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:180|unique:videojuegos,nombre',
            'descripcion' => 'nullable|string',
            'portada_archivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagenes_archivo.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'trailer' => 'nullable|string|max:255',
            'requisitos_tecnicos' => 'nullable|string',
            'fecha_lanzamiento' => 'nullable|date',
            'es_preventa' => 'required|integer|in:0,1',
            'clasificacion_esrb_id' => 'required|exists:clasificaciones_esrb,id',
            'activo' => 'required|integer|in:0,1',
            'plataformas' => 'nullable|array',
            'plataformas.*' => 'integer|exists:plataformas,id',
            'generos' => 'nullable|array',
            'generos.*' => 'integer|exists:generos,id',
            'desarrolladores' => 'nullable|array',
            'desarrolladores.*' => 'integer|exists:desarrolladores,id',
        ]);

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
        $videojuego->save();
        $this->guardarRelaciones($videojuego->id, $datos);
        $this->guardarProductoVinculado($videojuego);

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

        return view('admin.videojuegos.edit', compact('videojuego', 'clasificaciones', 'plataformas', 'generos', 'desarrolladores', 'plataformasElegidas', 'generosElegidos', 'desarrolladoresElegidos', 'imagenesGuardadas'));
    }

    public function update(Request $request, Videojuegos $videojuego)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:180|unique:videojuegos,nombre,'.$videojuego->id,
            'descripcion' => 'nullable|string',
            'portada_archivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagenes_archivo.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'trailer' => 'nullable|string|max:255',
            'requisitos_tecnicos' => 'nullable|string',
            'fecha_lanzamiento' => 'nullable|date',
            'es_preventa' => 'required|integer|in:0,1',
            'clasificacion_esrb_id' => 'required|exists:clasificaciones_esrb,id',
            'activo' => 'required|integer|in:0,1',
            'plataformas' => 'nullable|array',
            'plataformas.*' => 'integer|exists:plataformas,id',
            'generos' => 'nullable|array',
            'generos.*' => 'integer|exists:generos,id',
            'desarrolladores' => 'nullable|array',
            'desarrolladores.*' => 'integer|exists:desarrolladores,id',
        ]);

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
        $videojuego->save();
        $this->guardarRelaciones($videojuego->id, $datos);
        $this->guardarProductoVinculado($videojuego);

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
        $categoriaId = DB::table('categorias')->where('nombre', 'Videojuegos')->value('id');
        if (! $categoriaId) {
            return;
        }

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
