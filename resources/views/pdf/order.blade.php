<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    .header { text-align: center; margin-bottom: 20px; }
    .logo { max-height: 80px; }
    .company-info { margin-top: 10px; }
    table { width:100%; border-collapse: collapse; margin-top:20px }
    th, td { border:1px solid #ccc; padding:8px; text-align:left }
    th { background: #f2f2f2 }
    .total { text-align: right; margin-top:20px }
  </style>
</head>
<body>
  <div class="header">
    <img src="{{ public_path('img/logo.png') }}" class="logo">
    <div class="company-info">
      <strong>Mi Empresa S.A. de C.V.</strong><br>
      Calle Falsa 123, Ciudad, País<br>
      Tel: (55) 1234-5678 · contacto@miempresa.com
    </div>
  </div>

  <h2>Ticket #{{ $order->id }}</h2>
  <p>
    <strong>Cliente:</strong> {{ $order->first_name }} {{ $order->last_name }}<br>
    <strong>Email:</strong> {{ $order->email }}<br>
    <strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}
  </p>

  <table>
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio u.</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $item)
      <tr>
        <td>{{ $item->product_name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>${{ number_format($item->price,2) }}</td>
        <td>${{ number_format($item->price * $item->quantity,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="total">
    <strong>Total:</strong> ${{ number_format($order->total,2) }}
  </div>
</body>
</html>