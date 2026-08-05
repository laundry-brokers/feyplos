@php
    $cartItems = session('cart', []);
    $total = collect($cartItems)->sum(fn($item) => $item['price'] * $item['stock']);
@endphp

<div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar" aria-labelledby="cartSidebarLabel">
    <div class="offcanvas-header">
        <h5 id="cartSidebarLabel">Carrito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body" id="cart-sidebar-body">
        @forelse ($cartItems as $id => $item)
            <div class="d-flex justify-content-between align-items-center mb-2 cart-item"
                 data-id="{{ $id }}">
                <div class="d-flex align-items-center">
                    @php
                        $img = $item['product_image']
                            ? asset('storage/' . $item['product_image'])
                            : asset('img/no-image.png');
                    @endphp
                    <img src="{{ $img }}"
                         width="50"
                         alt="{{ $item['name'] }}"
                         onerror="this.src='{{ asset('img/no-image.png') }}'">
                    <div class="ms-2">
                        <div class="fw-bold">{{ $item['name'] }}</div>
                        <small>{{ $item['stock'] }} × ${{ number_format($item['price'], 2) }}</small>
                    </div>
                </div>

                <button class="btn btn-sm btn-outline-danger remove-from-cart" data-id="{{ $id }}">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        @empty
            <div class="text-center text-muted">No hay productos en el carrito.</div>
        @endforelse
    </div>

    @if ($cartItems)
        <div class="d-flex justify-content-center gap-3 mt-3">
            <a href="{{ route('cart') }}" class="btn btn-secondary" style="width:200px">Ver Carrito</a>
            <a href="{{ route('checkout') }}" class="btn btn-secondary"  style="width:160px">Finalizar compra</a>
        </div>

        <div class="p-3 border-top text-start">
            <strong>Total:</strong>
            <span id="cart-sidebar-total">${{ number_format($total, 2) }}</span>
        </div>
    @endif
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
document.addEventListener('DOMContentLoaded', () => {
  const token = document.querySelector('meta[name="csrf-token"]').content;

  document.body.addEventListener('click', async e => {
    const btn = e.target.closest('.remove-from-cart');
    if (!btn) return;

    e.preventDefault();
    const id = btn.dataset.id;

    try {
      const res = await fetch(`{{ route('cartRemove', ['id' => '__ID__']) }}`.replace('__ID__', encodeURIComponent(id)), {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json'
        }
      });
      if (!res.ok) throw new Error('Error al eliminar');
      const data = await res.json();

      // 1) Quitar del DOM
      document.querySelector(`.cart-item[data-id="${CSS.escape(id)}"]`)?.remove();

      // 2) Actualizar total
      document.getElementById('cart-sidebar-total').textContent = `$${data.total}`;

      // 3) Si ya no hay items, mostrar mensaje vacío
      if (!document.querySelector('.cart-item')) {
        document.getElementById('cart-sidebar-body').innerHTML =
          '<div class="text-center text-muted">No hay productos en el carrito.</div>';
      }

    } catch (err) {
      console.error(err);
    }
  });
});
</script>