<?php

namespace App\Http\Controllers;

use App\Models\Envios;
use App\Models\EmpresasEnvio;
use App\Models\Venta;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class EnviosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Envios::with([
            'empresaEnvio',
            'sucursal',
            'venta',
        ]);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $query->where(function ($q) use ($buscar) {
                $q->where('numero_seguimiento', 'like', "%{$buscar}%");
            });
        }
        if ($request->filled('empresa_envio_id')) {
            $query->where(
                'empresa_envio_id',
                $request->empresa_envio_id
            );
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('sucursal_id')) {
            $query->where('sucursal_id', $request->sucursal_id);
        }
        if ($request->filled('desde')) {
            $query->whereDate('fecha_despacho', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_despacho', '<=', $request->hasta);
        }

        $envios = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalEnvios = Envios::count();
        $enviosPendientes = Envios::where('estado', 0)->count();
        $enviosEnTransito = Envios::where('estado', 1)->count();
        $enviosEntregados = Envios::where('estado', 2)->count();
        $enviosConIncidencia = Envios::where('estado', 3)->count();

        $empresas = EmpresasEnvio::orderBy('nombre')->get();

        $sucursales = Sucursal::orderBy('nombre')->get();

        $ventasDisponibles = Venta::whereNotIn(
            'id',
            DB::table('envios')->select('venta_id')
        )
            ->orderByDesc('fecha')
            ->get();

        return view('admin.envios.index', compact('envios','empresas','sucursales','ventasDisponibles','totalEnvios','enviosPendientes','enviosEnTransito','enviosEntregados','enviosConIncidencia'));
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
        $datos = $request->validate([
            'venta_id' => ['required','exists:ventas,id',
                Rule::unique('envios', 'venta_id'),],
            'empresa_envio_id' => ['required','exists:empresas_envio,id',],
            'sucursal_id' => ['nullable','exists:sucursales,id',],
            'numero_seguimiento' => ['nullable','string','max:100','unique:envios,numero_seguimiento',
            ],'fecha_despacho' => ['nullable','date',],
            'fecha_entrega_estimada' => ['nullable','date',],
            'observaciones' => ['nullable','string','max:2000',],
        ]);

        $empresa = EmpresasEnvio::findOrFail(
            $datos['empresa_envio_id']
        );

        if (!$empresa->activo) {
            return back()
                ->withInput()
                ->withErrors([
                    'empresa_envio_id' =>
                        'No puedes asignar una empresa inactiva.',
                ]);
        }

        $datos['estado'] = 0;

        Envios::create($datos);

        return redirect()
            ->route('admin.envios.index')
            ->with('success', 'El envío fue registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
    {
        $envio = Envios::with(['empresaEnvio','sucursal.direccion','venta.usuario','venta.sucursal.direccion','venta.direccion',])->findOrFail($id);

        return view('admin.envios.show', compact('envio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Envios $envios)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Envios $envio)
    {
        $datos = $request->validate([
            'empresa_envio_id' => [ 'required', 'exists:empresas_envio,id', ],
            'sucursal_id' => [ 'nullable', 'exists:sucursales,id', ],
            'numero_seguimiento' => [ 'nullable', 'string', 'max:100',
                Rule::unique('envios', 'numero_seguimiento')
                    ->ignore($envio->id), ],
            'estado' => [ 'required', 'integer',
                Rule::in([0, 1, 2, 3]), ],
            'fecha_despacho' => [ 'nullable', 'date', ],
            'fecha_entrega_estimada' => [ 'nullable', 'date', ],
            'fecha_entrega' => [ 'nullable', 'date', ],
            'observaciones' => [ 'nullable', 'string', 'max:2000', ],
        ]);

        if ((int) $datos['estado'] === 2 && empty($datos['fecha_entrega'])) {
            $datos['fecha_entrega'] = now();
        }

        $envio->update($datos);

        return redirect()
            ->route('admin.envios.index')
            ->with('success', 'El seguimiento fue actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Envios $envios)
    {
        //
    }


    // funciones para la gestion de empresasss de envios
    public function storeEmpresa(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [ 'required', 'string', 'max:150', 'unique:empresas_envio,nombre', ],
            'telefono' => [ 'nullable', 'string', 'max:20', ],
            'correo' => [ 'nullable', 'email', 'max:254', ],
            'sitio_web' => [ 'nullable', 'url', 'max:255', ],
        ]);

        $datos['activo'] = 1;

        EmpresasEnvio::create($datos);

        return redirect()
            ->route('admin.envios.index')
            ->with('success', 'Empresa de envío registrada correctamente.');
    }

    public function updateEmpresa(Request $request, EmpresasEnvio $empresa)
    {
        $datos = $request->validate([
            'nombre' => [ 'required', 'string', 'max:150',
                Rule::unique('empresas_envio', 'nombre')
                    ->ignore($empresa->id), ],
            'telefono' => [ 'nullable', 'string', 'max:20', ],
            'correo' => [ 'nullable', 'email', 'max:254', ],
            'sitio_web' => [ 'nullable', 'url', 'max:255', ],
        ]);

        $empresa->update($datos);

        return redirect()
            ->route('admin.envios.index')
            ->with('success', 'Empresa actualizada correctamente.');
    }

    public function toggleEmpresa(EmpresasEnvio $empresa)
    {
        $empresa->update([
            'activo' => $empresa->activo ? 0 : 1,
        ]);

        return redirect()
            ->route('admin.envios.index')
            ->with('success', 'Estado de la empresa actualizado.');
    }


    /**
     * envios clientes
     * @return \Illuminate\Contracts\View\View
     */
    public function clienteEnvios()
    {
        $envios = Envios::with([
            'empresaEnvio',
            'sucursal',
            'venta'
        ])
        ->whereHas('venta', function ($query) {
            $query->where('usuario_id', auth()->id());
        })
        ->orderByDesc('created_at')
        ->paginate(10);

        return view('cliente.envios.index', compact('envios'));
    }

    public function verClienteEnvio($id)
    {
        $envio = Envios::with([
            'empresaEnvio',
            'sucursal.direccion',
            'venta.sucursal.direccion',
            'venta.direccion'
        ])
        ->whereHas('venta', function ($query) {
            $query->where('usuario_id', auth()->id());
        })
        ->findOrFail($id);

        return view('cliente.envios.show', compact('envio'));
    }

}
