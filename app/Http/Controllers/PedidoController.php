<?php

namespace App\Http\Controllers;

use App\Http\Requests\PedidoRequest;
use App\Models\Base;
use App\Models\EstadoPedido;
use App\Models\NivelAzucar;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Tamano;
use App\Models\Topping;
use App\Services\PedidoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Módulo RF1: pedidos y personalización (capa 2 del DN01: recibe, valida y delega en el servicio). */
class PedidoController extends Controller
{
    public function __construct(private PedidoService $pedidos)
    {
    }

    /** Cola de pedidos. Por defecto muestra los pendientes, del más antiguo al más reciente. */
    public function index(Request $request): View
    {
        $filtro = (string) $request->query('estado', 'pendientes');

        $consulta = Pedido::with(['estado', 'usuario', 'lineas.producto', 'lineas.tamano']);

        if ($filtro === 'pendientes') {
            $consulta->whereIn('estado_pedido_id', [
                EstadoPedido::RECIBIDO, EstadoPedido::EN_PREPARACION, EstadoPedido::LISTO,
            ])->orderBy('numero_orden');
        } else {
            $consulta->when(ctype_digit($filtro), fn ($q) => $q->where('estado_pedido_id', (int) $filtro))
                ->orderByDesc('numero_orden');
        }

        return view('pedidos.index', [
            'pedidos' => $consulta->paginate(15)->withQueryString(),
            'filtro' => $filtro,
            'estados' => EstadoPedido::orderBy('id')->pluck('nombre', 'id'),
        ]);
    }

    public function create(): View
    {
        return view('pedidos.create', [
            'catalogo' => $this->catalogo(),
            'lineas' => old('lineas', [$this->lineaVacia()]),
        ]);
    }

    public function store(PedidoRequest $request): RedirectResponse
    {
        $pedido = $this->pedidos->crear($request->validated(), $request->user());

        return redirect()->route('pedidos.show', $pedido)
            ->with('exito', "Pedido N.º {$pedido->numero_orden} registrado.");
    }

    public function show(Pedido $pedido): View
    {
        $pedido->load(['estado', 'usuario', 'lineas.producto', 'lineas.tamano', 'lineas.base', 'lineas.nivelAzucar', 'lineas.toppings']);

        return view('pedidos.show', [
            'pedido' => $pedido,
            'estados' => EstadoPedido::whereIn('id', EstadoPedido::FLUJO)->orderBy('id')->get(),
            'siguiente' => $pedido->siguienteEstadoId() ? EstadoPedido::find($pedido->siguienteEstadoId()) : null,
        ]);
    }

    public function edit(Pedido $pedido): View|RedirectResponse
    {
        if (! $pedido->esEditable()) {
            return redirect()->route('pedidos.show', $pedido)
                ->with('error', 'Solo se puede modificar un pedido antes de que empiece su preparación.');
        }

        $pedido->load('lineas.toppings');

        $lineas = old('lineas', $pedido->lineas->map(fn ($linea) => [
            'producto_id' => $linea->producto_id,
            'tamano_id' => $linea->tamano_id,
            'base_id' => $linea->base_id,
            'nivel_azucar_id' => $linea->nivel_azucar_id,
            'cantidad' => $linea->cantidad,
            'toppings' => $linea->toppings->pluck('id')->all(),
        ])->all());

        return view('pedidos.edit', [
            'pedido' => $pedido,
            'catalogo' => $this->catalogo(),
            'lineas' => $lineas,
        ]);
    }

    public function update(PedidoRequest $request, Pedido $pedido): RedirectResponse
    {
        $this->pedidos->actualizar($pedido, $request->validated());

        return redirect()->route('pedidos.show', $pedido)
            ->with('exito', "Pedido N.º {$pedido->numero_orden} modificado.");
    }

    public function cancelar(Pedido $pedido): RedirectResponse
    {
        $this->pedidos->cancelar($pedido);

        return redirect()->route('pedidos.show', $pedido)
            ->with('exito', "Pedido N.º {$pedido->numero_orden} cancelado.");
    }

    public function avanzar(Pedido $pedido): RedirectResponse
    {
        $pedido = $this->pedidos->avanzar($pedido);

        return redirect()->back()
            ->with('exito', "Pedido N.º {$pedido->numero_orden}: ahora está «{$pedido->estado()->first()->nombre}».");
    }

    /** Opciones activas del catálogo para armar el pedido. */
    private function catalogo(): array
    {
        return [
            'productos' => Producto::where('activo', true)->orderBy('categoria_id')->orderBy('nombre')->get(),
            'tamanos' => Tamano::where('activo', true)->orderBy('id')->get(),
            'bases' => Base::where('activo', true)->orderBy('nombre')->get(),
            'niveles' => NivelAzucar::orderBy('porcentaje')->get(),
            'toppings' => Topping::where('activo', true)->orderBy('nombre')->get(),
        ];
    }

    private function lineaVacia(): array
    {
        return [
            'producto_id' => null,
            'tamano_id' => null,
            'base_id' => null,
            'nivel_azucar_id' => null,
            'cantidad' => 1,
            'toppings' => [],
        ];
    }
}
