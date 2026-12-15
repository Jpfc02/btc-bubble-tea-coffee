<?php
namespace App\Http\Controllers;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller {
    public function index(Request $r) {
        return view('inventario.index', [
            'insumos' => DB::table('insumos')->where('nombre', 'like', '%'.$r->q.'%')->orderBy('nombre')->get(),
            'alertas' => DB::table('insumos')->whereColumn('existencia', '<=', 'stock_minimo')->get(),
            'movimientos' => DB::table('movimientos_inventario as m')->join('insumos as i', 'i.id', '=', 'm.insumo_id')
                ->select('m.*', 'i.nombre')->orderByDesc('m.id')->paginate(20),
        ]);
    }
    public function store(Request $r) {
        DB::table('insumos')->insert($r->validate(['nombre' => 'required|unique:insumos', 'unidad' => 'required',
            'stock_minimo' => 'required|numeric|min:0']) + ['created_at' => now()]);
        return back()->with('ok', 'Insumo guardado.');
    }
    public function entrada(Request $r, InventarioService $s) {
        $d = $r->validate(['insumo_id' => 'required|exists:insumos,id', 'cantidad' => 'required|numeric|gt:0', 'caducidad' => 'nullable|date']);
        $s->mover($d['insumo_id'], $d['cantidad'], 'entrada', null, $d['caducidad'] ?? null);
        return back()->with('ok', 'Entrada registrada.');
    }
    public function ajuste(Request $r, InventarioService $s) {
        $d = $r->validate(['insumo_id' => 'required|exists:insumos,id', 'tipo' => 'required|in:merma,ajuste',
            'cantidad' => 'required|numeric|not_in:0', 'motivo' => 'required|max:255']);
        $q = $d['tipo'] === 'merma' ? -abs($d['cantidad']) : $d['cantidad'];
        $s->mover($d['insumo_id'], $q, $d['tipo'], $d['motivo']);
        return back()->with('ok', 'Movimiento registrado.');
    }
}
