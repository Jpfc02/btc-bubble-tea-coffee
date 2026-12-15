@extends('layouts.btc')
@section('c')
<h1>Cierre diario, {{ today()->format('d/m/Y') }}</h1>
<table><tr><th>Método<th>Facturas<th>Total</tr>@foreach($metodos as $m)<tr><td>{{ $m->metodo_pago }}<td>{{ $m->n }}<td>₡{{ number_format($m->t,2) }}</tr>@endforeach</table>
<p><b>Total del día: ₡{{ number_format($metodos->sum('t'),2) }}</b></p>
@if($cerrado)<p>Día cerrado con ₡{{ number_format($cerrado->total,2) }}.</p>
@else<form method="post">@csrf<button>Cerrar el día</button></form>@endif
@endsection
