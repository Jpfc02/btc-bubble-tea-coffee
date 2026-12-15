@extends('layouts.btc')
@section('c')
<h1>Historial de facturas</h1>
<form>@foreach(['desde'=>'date','hasta'=>'date','cliente'=>'text','min'=>'number','max'=>'number'] as $n=>$t)<label>{{ ucfirst($n) }} <input name="{{ $n }}" type="{{ $t }}" value="{{ request($n) }}"></label>@endforeach<button>Filtrar</button></form>
<div class="t"><table>@forelse($facturas as $f)<tr><td><a href="/facturas/{{ $f->id }}">{{ $f->consecutivo }}</a><td>{{ $f->created_at }}<td>{{ $f->cliente ?? 'Invitado' }}<td>₡{{ number_format($f->total,2) }}<td>{{ $f->anulada_at ? 'Anulada' : '' }}</tr>
@empty<tr><td>Factura no encontrada</tr>@endforelse</table></div>{{ $facturas->links() }}
@endsection
