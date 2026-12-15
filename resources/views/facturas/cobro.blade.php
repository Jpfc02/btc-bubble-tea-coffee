@extends('layouts.btc')
@section('c')
<h1>Cobrar pedido {{ $pedido }}</h1>
<form method="post">@csrf<select name="metodo_pago"><option value="efectivo">Efectivo</option><option value="tarjeta">Tarjeta</option><option value="sinpe">SINPE Móvil</option></select>
<input name="recibido" type="number" step="0.01" placeholder="Monto recibido"><input name="referencia" placeholder="Referencia"><button>Generar comprobante</button></form>
@endsection
