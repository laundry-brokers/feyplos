@php
    $cartItems = session('cart', []);
@endphp

<div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Carrito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        @forelse ($cartItems as $item)
            <div class="d-flex justify-content-between align-items-center mb-3">
                @php
                    // Ruta al storage o fallback a no-image
                    $imgPath = $item['product_image']
                        ? asset('storage/' . $item['product_image'])
                        : asset('img/no-image.png');
                @endphp

                <img src="{{ $imgPath }}"
                     width="50"
                     alt="{{ $item['name'] }}"
                     onerror="this.src='{{ asset('img/no-image.png') }}'">

                <div class="ms-2">
                    <div class="fw-bold">{{ $item['name'] }}</div>
                    <small>{{ $item['stock'] }} × ${{ number_format($item['price'], 2) }}</small>
                </div>
            </div>
        @empty
            <div class="text-center text-muted">Tu carrito está vacío.</div>
        @endforelse
    </div>

    @if (count($cartItems))
        <div class="p-3 border-top">
            <div class="d-flex justify-content-between fw-bold">
                <span>Total:</span>
                <span id="cart-total">
                    ${{ number_format(
                        collect($cartItems)->sum(fn($i) => $i['price'] * $i['stock']),
                        2
                    ) }}
                </span>
            </div>
        </div>

        <div class="p-3 d-grid gap-2">
            <a href="{{ route('cart') }}" class="btn btn-outline-primary">Ver Carrito</a>
            <a href="{{ route('checkout') }}" class="btn btn-primary">Finalizar compra</a>
        </div>
    @endif
</div>