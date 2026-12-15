@extends('layouts.btc')
@section('c')
<h1>Insumos</h1>
@foreach($alertas as $a)<p class="alerta">Stock bajo: {{ $a->nombre }} ({{ $a->existencia }} {{ $a->unidad }})</p>@endforeach
<form><input name="q" value="{{ request('q') }}" placeholder="Nombre"><button>Buscar</button></form>
<div class="t"><table><tr><th>Nombre<th>Unidad<th>Existencia<th>Mínimo</tr>
@forelse($insumos as $i)<tr><td>{{ $i->nombre }}<td>{{ $i->unidad }}<td>{{ $i->existencia }}<td>{{ $i->stock_minimo }}</tr>
@empty<tr><td colspan="4">No se encontraron resultados</tr>@endforelse</table></div>
<h2>Nuevo insumo</h2>
<form method="post" action="/inventario/insumos">@csrf<input name="nombre" placeholder="Nombre" required><input name="unidad" placeholder="Unidad" required><input name="stock_minimo" type="number" step="0.01" min="0" placeholder="Stock mínimo" required><button>Guardar insumo</button></form>
@foreach(['entradas'=>'Registrar entrada','ajustes'=>'Registrar ajuste o merma'] as $ruta=>$titulo)
<h2>{{ $titulo }}</h2><form method="post" action="/inventario/{{ $ruta }}">@csrf
<select name="insumo_id">@foreach($insumos as $i)<option value="{{ $i->id }}">{{ $i->nombre }}</option>@endforeach</select>
<input name="cantidad" type="number" step="0.01" placeholder="Cantidad" required>
@if($ruta=='entradas')<label>Caducidad <input name="caducidad" type="date"></label>
@else<select name="tipo"><option>merma</option><option>ajuste</option></select><input name="motivo" placeholder="Motivo" required>@endif
<button>{{ $titulo }}</button></form>
@endforeach
<h2>Historial de movimientos</h2><div class="t"><table>
@foreach($movimientos as $m)<tr><td>{{ $m->created_at }}<td>{{ $m->nombre }}<td>{{ $m->tipo }}<td>{{ $m->cantidad }}<td>{{ $m->motivo }}</tr>@endforeach
</table></div>{{ $movimientos->links() }}
@endsection
