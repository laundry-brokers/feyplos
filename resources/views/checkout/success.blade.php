@extends('layouts.app')
@section('content')
<div class="container text-center py-5">
  <h2 class="text-success">¡Gracias por tu compra!</h2>
  <p>Tu pedido #{{ $order->id }} fue procesado correctamente. Revisa tu correo <strong>{{ $order->email }}</strong>.</p>
  <a href="{{ route('orders.ticket', $order) }}" class="btn btn-secondary">Descargar ticket (PDF)</a>
</div>
@endsection
