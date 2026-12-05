<?php

namespace App\Http\Controllers;

use App\Http\Requests\TiendaRequest;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $tiendas = Tienda::orderBy('id', 'desc')->paginate(10);

        // El modal recarga solo la tabla (sin layout)
        if ($request->ajax()) {
            return view('admin.tiendas.partials.tabla', compact('tiendas'));
        }

        return view('admin.tiendas.index', compact('tiendas'));
    }

    public function create()
    {
        $tienda = new Tienda;

        return view('admin.tiendas.create', compact('tienda'));
    }

    public function store(TiendaRequest $request)
    {
        Tienda::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tienda registrada correctamente.'], 201);
        }

        return redirect()->route('admin.tiendas.index')
            ->with('success', 'Tienda registrada correctamente.');
    }

    public function show(Tienda $tienda)
    {
        $tienda->loadCount('sucursales');

        return view('admin.tiendas.show', compact('tienda'));
    }

    public function edit(Tienda $tienda)
    {
        return view('admin.tiendas.edit', compact('tienda'));
    }

    public function update(TiendaRequest $request, Tienda $tienda)
    {
        $tienda->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tienda actualizada correctamente.']);
        }

        return redirect()->route('admin.tiendas.index')
            ->with('success', 'Tienda actualizada correctamente.');
    }

    public function destroy(Request $request, Tienda $tienda)
    {
        if ($tienda->sucursales()->exists()) {
            throw ValidationException::withMessages([
                'tienda' => 'No se puede eliminar una tienda que tiene sucursales.',
            ]);
        }

        if (DB::table('rangos_facturacion')->where('tienda_id', $tienda->id)->exists()) {
            throw ValidationException::withMessages([
                'tienda' => 'No se puede eliminar una tienda que tiene rangos de facturación.',
            ]);
        }

        $tienda->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tienda eliminada correctamente.']);
        }

        return redirect()->route('admin.tiendas.index')
            ->with('success', 'Tienda eliminada correctamente.');
    }
}