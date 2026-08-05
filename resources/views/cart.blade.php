

@extends('layouts.app')

@section('title', 'Laundry Fix | Carrito')

@section('content')
    <style>
        .cart-title {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .cart-total-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .btn-finalizar {
            background-color: #0074e8;
            color: #fff;
            font-weight: bold;
        }

        .btn-finalizar:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .product-img {
            max-width: 450px;
        }

        .icon-radio {
            width: 20px;
            height: 20px;
        }
    </style>


    <div class="container py-5">
        <h2 class="cart-title mb-4">Carrito</h2>
        <div class="row">
            <div class="col-md-8">
                <div class="cart-container">
                    @forelse (session('cart', []) as $id => $item)
                        @php
                            $product = \App\Models\Product::find($id);
                        @endphp

                        @if ($product)
                            <div class="d-flex align-items-start border-bottom pb-3 mb-3 cart-item"
                                data-id="{{ $id }}">
                                <a href="{{ route('product_detail', $product->id) }}">
                                    <img src="{{ asset('storage/' . $product->product_image) }}"
                                        class="img-fluid product-img" alt="{{ $product->name }}">
                                </a>
                                <div class="flex-grow-1" style="margin-left: 20px;">
                                    <a href="{{ route('product_detail', $product->id) }}"
                                        class="text-primary fw-semibold">{{ $product->name }}</a>
                                    <p class="mb-0">${{ number_format($item['price'], 2) }}</p>
                                    <small class="text-muted">{{ $product->name }}</small>

                                    <div class="d-flex align-items-center my-2" style="max-width: 120px;">
                                        <button class="btn btn-outline-secondary btn-sm btn-decrease"
                                            data-id="{{ $id }}">-</button>
                                        <input type="text" class="form-control text-center mx-1 quantity-input"
                                            data-id="{{ $id }}" value="{{ $item['stock'] }}">
                                        <button class="btn btn-outline-secondary btn-sm btn-increase"
                                            data-id="{{ $id }}">+</button>
                                    </div>

                                    <a href="#"
                                        class="text-decoration-underline small text-danger btn-remove-item"
                                        data-id="{{ $id }}">Eliminar artículo</a>
                                </div>
                                <div class="ms-auto fw-bold item-total" id="total-{{ $id }}">
                                    ${{ number_format($item['price'] * $item['stock'], 2) }}
                                </div>
                            </div>
                        @endif
                    @empty
                        <p>No hay productos en el carrito.</p>
                    @endforelse

                </div>
            </div>


            <div class="col-md-4">
                <div class="cart-total-box">
                    <h6 class="fw-bold">TOTAL DEL CARRITO</h6>

                    <div class="my-3">
                        <label for="cupon" class="form-label">Añade un cupón</label>
                        <select id="cupon" class="form-select">
                            <option selected>Selecciona...</option>
                            <option value="No hay cupón activo">No hay cupón activo</option>
                        </select>
                    </div>

                    <!-- Resumen de carrito -->
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span id="subtotal">
                            ${{ number_format(
                                collect(session('cart', []))->reduce(fn($carry, $item) => $carry + $item['price'] * $item['stock'], 0),
                                2,
                            ) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Entrega</span>
                        <span class="fw-bold text-success">GRATIS</span>
                    </div>

                    <div class="form-check d-flex align-items-center mb-3">
                        <input class="form-check-input me-2" type="radio" name="envio" checked>
                        <label class="form-check-label">
                            <span class="fw-bold">Envío gratis</span><br>
                            <span class="text-muted small">GRATIS</span>
                        </label>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-3 mb-3">
                        <strong>Total</strong>
                        <strong id="total-general">
                            ${{ number_format(
                                collect(session('cart', []))->reduce(fn($carry, $item) => $carry + $item['price'] * $item['stock'], 0),
                                2,
                            ) }}
                        </strong>
                    </div>

                    <a href="{{ url('/checkout') }}" class="btn btn-finalizar w-100 mb-3"
                        style="background-color: #2775AB !important;">Finalizar compra</a>

                    <div class="text-center">
                        <img src="https://img.icons8.com/color/48/visa.png" width="40" alt="visa">
                        <img src="https://img.icons8.com/color/48/mastercard.png" width="40" alt="mastercard">
                        <img src="https://img.icons8.com/color/48/amex.png" width="40" alt="amex">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const productId = form.dataset.productId;
            const quantity = form.querySelector('.quantity-input').value;
            const submitBtn = form.querySelector('.submit-btn');
            const icon = submitBtn.querySelector('i');

            form.querySelectorAll('.stock-error').forEach(el => el.remove());

            try {
                const response = await fetch("{{ route('addCart') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: productId,
                        quantity: parseInt(quantity)
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    icon.classList.remove('fa-cart-plus');
                    icon.classList.add('fa-check', 'text-success');

                    setTimeout(() => {
                        icon.classList.remove('fa-check', 'text-success');
                        icon.classList.add('fa-cart-plus');
                    }, 2000);

                    updateCartSidebar(data.cart, data.total);
                } else {
                    if (data.error) {
                        const errorEl = document.createElement('small');
                        errorEl.classList.add('text-danger', 'stock-error', 'd-block',
                            'text-center', 'mt-2');
                        errorEl.innerText = 'No hay disponibilidad de este producto.';
                        form.appendChild(errorEl);
                    }
                }
            } catch (err) {
                console.error('Error:', err);
            }
        });


        function updateCartSidebar(cart, total) {
            const container = document.querySelector('#cart-sidebar-body');
            container.innerHTML = '';

            Object.entries(cart).forEach(([id, item]) => {
                container.innerHTML += `
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <img src="/storage/${item.product_image}" width="50" alt="${item.name}">
                            <div class="ms-2">
                                <div>${item.name}</div>
                                <small>${item.stock} × $${parseFloat(item.price).toFixed(2)}</small>
                            </div>
                        </div>
                    `;
            });

            document.querySelector('#cart-sidebar-total').innerText = `$${total.toFixed(2)}`;
            document.querySelector('#cart-badge').innerText = Object.keys(cart).length;

            const offcanvas = new bootstrap.Offcanvas(document.getElementById('cartSidebar'));
            offcanvas.show();
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const updateQuantity = (id, newQuantity) => {
            fetch("/update", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        id,
                        quantity: newQuantity
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector(`#total-${id}`).textContent = `$${data.itemTotal}`;
                        document.querySelector("#checkout-subtotal").textContent = `$${data.subtotal}`;
                        document.querySelector("#checkout-total").textContent = `$${data.subtotal}`;
                    }
                });
        };

        document.querySelectorAll(".btn-increase").forEach(btn => {
            btn.addEventListener("click", function() {
                const id = this.dataset.id;
                const input = document.querySelector(`.quantity-input[data-id='${id}']`);
                let qty = parseInt(input.value) || 1;
                qty++;
                input.value = qty;
                updateQuantity(id, qty);
            });
        });

        document.querySelectorAll(".btn-decrease").forEach(btn => {
            btn.addEventListener("click", function() {
                const id = this.dataset.id;
                const input = document.querySelector(`.quantity-input[data-id='${id}']`);
                let qty = parseInt(input.value) || 1;
                if (qty > 1) qty--;
                input.value = qty;
                updateQuantity(id, qty);
            });
        });
    });
</script>

<script>
    function updateTotal(id, newTotal) {
        document.getElementById(`total-${id}`).innerText = `$${newTotal.toFixed(2)}`;
        updateCartSummary();
    }

    function updateCartSummary() {
        let total = 0;
        document.querySelectorAll('.item-total').forEach(function(el) {
            const amount = parseFloat(el.innerText.replace('$', '').replace(',', ''));
            total += isNaN(amount) ? 0 : amount;
        });

        document.getElementById('total-general').innerText = `$${total.toFixed(2)}`;
        document.getElementById('subtotal').innerText = `$${total.toFixed(2)}`;
    }

    document.querySelectorAll('.btn-increase').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            fetch('/increase', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    },
                    body: JSON.stringify({
                        id
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector(`.quantity-input[data-id="${id}"]`).value = data
                            .newQty;
                        updateTotal(id, data.newTotal);
                    }
                });
        });
    });

    document.querySelectorAll('.btn-decrease').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            fetch('/decrease', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    },
                    body: JSON.stringify({
                        id
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector(`.quantity-input[data-id="${id}"]`).value = data
                            .newQty;
                        updateTotal(id, data.newTotal);
                    }
                });
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    $(document).on('click', '.btn-remove-item', function(e) {
        e.preventDefault();

        const id = $(this).data('id');

        $.ajax({
            url: `/remove/${id}`,
            type: 'DELETE',
            success: function(response) {
                if (response.success) {
                    $('.cart-container').replaceWith(response.cartHtml);
                } else {
                    alert('No se pudo eliminar el producto.');
                }
            },
            error: function() {
                alert('Error al eliminar el producto.');
            }
        });
    });
</script>

@include('partials.cartSidebar')
@endsection