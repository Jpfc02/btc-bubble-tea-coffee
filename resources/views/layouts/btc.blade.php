<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">@vite('resources/css/app.css')
<style>main{max-width:60rem;margin:auto;padding:1rem}input,select,button{border:1px solid #6b5b73;border-radius:6px;padding:.5rem;margin:.2rem}button{background:#4a2c5a;color:#fff}table{width:100%}td,th{text-align:left;padding:.4rem;border-bottom:1px solid #ddd}h1,h2{font-weight:700;font-size:1.3rem;margin:1rem 0}.alerta{background:#fde2d0;padding:.6rem}.t{overflow-x:auto}</style></head>
<body><main><nav><a href="/inventario">Inventario</a> | <a href="/facturas">Facturas</a> | <a href="/cierre">Cierre diario</a></nav>
@if(session('ok'))<p>{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="alerta">{{ $e }}</p>@endforeach
@yield('c')</main></body></html>
