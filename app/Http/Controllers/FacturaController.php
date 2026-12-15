<?php
namespace App\Http\Controllers;
use App\Services\FacturaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturaController extends Controller {
    private function base() {
        return DB::table('facturas as f')->join('pedidos as p', 'p.id', '=', 'f.pedido_id')
            ->leftJoin('clientes as c', 'c.id', '=', 'p.cliente_id')->select('f.*', 'c.nombre as cliente', 'c.correo');
    }
    public function index(Request $r) {
        $r->validate(['desde' => 'nullable|date', 'hasta' => 'nullable|date|after_or_equal:desde',
            'min' => 'nullable|numeric', 'max' => 'nullable|numeric']);
        $facturas = $this->base()
            ->when($r->desde, fn ($q, $v) => $q->whereDate('f.created_at', '>=', $v))
            ->when($r->hasta, fn ($q, $v) => $q->whereDate('f.created_at', '<=', $v))
            ->when($r->cliente, fn ($q, $v) => $q->where('c.nombre', 'like', "%$v%"))
            ->when($r->filled('min'), fn ($q) => $q->where('f.total', '>=', $r->min))
            ->when($r->filled('max'), fn ($q) => $q->where('f.total', '<=', $r->max))
            ->orderByDesc('f.id')->paginate(20)->withQueryString();
        return view('facturas.index', compact('facturas'));
    }
    public function create(int $pedido) { return view('facturas.cobro', compact('pedido')); }
    public function store(Request $r, int $pedido, FacturaService $s) {
        $d = $r->validate(['metodo_pago' => 'required|in:efectivo,tarjeta,sinpe', 'recibido' => 'nullable|numeric',
            'referencia' => 'nullable|required_unless:metodo_pago,efectivo']);
        return redirect()->route('facturas.show', $s->facturar($pedido, $d));
    }
    public function show(int $id) {
        $f = $this->base()->where('f.id', $id)->first();
        abort_unless($f, 404);
        $lineas = DB::table('detalle_pedido as d')->join('productos as x', 'x.id', '=', 'd.producto_id')
            ->where('d.pedido_id', $f->pedido_id)->select('d.*', 'x.nombre')->get();
        return view('facturas.show', compact('f', 'lineas'));
    }
    public function anular(Request $r, int $id) {
        $d = $r->validate(['motivo' => 'required|max:255']);
        DB::table('facturas')->where('id', $id)->whereNull('anulada_at')
            ->update(['motivo_anulacion' => $d['motivo'], 'anulada_por' => auth()->id(), 'anulada_at' => now()]);
        return back();
    }
    private function delDia() { return DB::table('facturas')->whereDate('created_at', today())->whereNull('anulada_at'); }
    public function cierre() {
        return view('facturas.cierre', [
            'metodos' => $this->delDia()->selectRaw('metodo_pago, COUNT(*) as n, SUM(total) as t')->groupBy('metodo_pago')->get(),
            'cerrado' => DB::table('cierres_ventas')->whereDate('fecha', today())->first(),
        ]);
    }
    public function cerrar() {
        DB::table('cierres_ventas')->insertOrIgnore(['fecha' => today()->toDateString(), 'cantidad' => $this->delDia()->count(),
            'total' => $this->delDia()->sum('total'), 'usuario_id' => auth()->id(), 'created_at' => now()]);
        return back();
    }
}
