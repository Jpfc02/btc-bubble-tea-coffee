@extends('layouts.btc')
@section('c')
<h1>Comprobante {{ $f->consecutivo }} @if($f->anulada_at)(anulado)@endif</h1>
<p>{{ $f->created_at }}<br>{{ $f->cliente ?? 'Cliente invitado' }} {{ $f->correo }}</p>
<table>@foreach($lineas as $l)<tr><td>{{ $l->cantidad }} × {{ $l->nombre }}<td>₡{{ number_format($l->cantidad*$l->precio_unitario,2) }}</tr>@endforeach</table>
<p>Subtotal ₡{{ number_format($f->subtotal,2) }}<br>IVA ₡{{ number_format($f->impuesto,2) }}<br><b>Total ₡{{ number_format($f->total,2) }}</b><br>Pago: {{ $f->metodo_pago }}. Vuelto ₡{{ number_format($f->vuelto,2) }}</p>
<button onclick="print()">Imprimir</button>
@unless($f->anulada_at)<form method="post" action="/facturas/{{ $f->id }}/anular">@csrf<input name="motivo" placeholder="Motivo (solo dueño)" required><button>Anular</button></form>@endunless
@endsection
