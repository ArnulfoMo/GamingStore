<?php

namespace App\Http\Controllers;

use App\Services\ClaveDigitalService;
use DomainException;
use Illuminate\Contracts\Encryption\DecryptException;

class LicenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClaveDigitalService $servicio)
    {
        $licencias = $servicio->licenciasDeUsuario(auth()->id());

        $instrucciones = $licencias->mapWithKeys(fn ($licencia) => [
            $licencia->id => $this->instrucciones($licencia->productoVariante->plataforma->nombre ?? null),
        ]);
        $fisicos = $servicio->juegosFisicosDeUsuario(auth()->id());

        return view('cliente.licencias.index', compact('licencias', 'instrucciones', 'fisicos'));
    }

    public function revelar(int $clave, ClaveDigitalService $servicio)
    {
        try {
            $codigo = $servicio->revelar(auth()->id(), $clave);
        } catch (DomainException) {
            // 404 tanto si no existe como si es de otro usuario: no se filtra información.
            return response()->json(['message' => 'No se encontró la licencia.'], 404);
        } catch (DecryptException) {
            return response()->json(['message' => 'No se pudo recuperar la clave. Contacta a soporte.'], 500);
        }

        return response()
            ->json(['codigo' => $codigo])
            ->header('Cache-Control', 'no-store, private');
    }

    /** Instrucciones generales de canje según la plataforma. */
    private function instrucciones(?string $plataforma): array
    {
        $nombre = mb_strtolower($plataforma ?? '');

        return match (true) {
            str_contains($nombre, 'playstation'), (bool) preg_match('/\bps[345]\b/', $nombre) => [
                'titulo' => 'Canje en PlayStation',
                'pasos' => [
                    'Abre PlayStation Store en tu consola o en la web e inicia sesión.',
                    'Entra a «Canjear códigos».',
                    'Escribe la clave tal como aparece aquí y confirma.',
                    'Descarga el juego desde tu biblioteca.',
                ],
            ],
            str_contains($nombre, 'xbox') => [
                'titulo' => 'Canje en Xbox',
                'pasos' => [
                    'Inicia sesión en tu consola Xbox o en la app de Xbox.',
                    'Abre Microsoft Store y busca la opción «Canjear código».',
                    'Escribe la clave y confirma.',
                    'Instala el juego desde tu biblioteca.',
                ],
            ],
            str_contains($nombre, 'nintendo'), str_contains($nombre, 'switch') => [
                'titulo' => 'Canje en Nintendo eShop',
                'pasos' => [
                    'Abre Nintendo eShop en tu consola.',
                    'Selecciona tu cuenta y entra a «Canjear código».',
                    'Escribe la clave y confirma.',
                    'Descarga el juego.',
                ],
            ],
            (bool) preg_match('/\bpc\b|steam|windows/', $nombre) => [
                'titulo' => 'Canje en PC (Steam u otro launcher)',
                'pasos' => [
                    'Abre Steam (o el launcher indicado en la ficha del juego) e inicia sesión.',
                    'Ve a «Juegos» y elige «Activar un producto en Steam».',
                    'Escribe la clave y sigue los pasos.',
                    'Instala el juego desde tu biblioteca.',
                ],
            ],
            default => [
                'titulo' => 'Cómo canjear tu clave',
                'pasos' => [
                    'Abre la tienda o el launcher de la plataforma del juego e inicia sesión.',
                    'Busca la opción «Canjear código» o «Activar producto».',
                    'Escribe la clave tal como aparece aquí y confirma.',
                    'Descarga el juego desde tu biblioteca.',
                ],
            ],
        };
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
