@component('mail::message')
# ¡Gracias por tu compra!

Tu pedido **#{{ $order->id }}** ha sido confirmado.

@component('mail::button', ['url' => route('orders.ticket', $order)])
Descargar ticket (PDF)
@endcomponent

Gracias por confiar en nosotros,<br>
{{ config('app.name') }}
@endcomponent