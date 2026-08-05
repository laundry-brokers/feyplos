@extends('layouts.app')

@section('title', 'Laundry Fix | Tienda')

@section('content')
    <style>
        .bg-blue-900 {
            background-color: #12204D;
            width: 100%;
            height: 100px;
        }

        .bg-product {
            background-color: #FFFFFF;
            width: 100%;
            height: 60vh;
        }

        .btn-primary {
            background-color: #2775AB !important;
            border-color: #2775AB !important;
        }
    </style>
    
    <section class="bg-products">
        <div class="container py-4">
            <h5>Mostrando {{ $products->firstItem() }}–{{ $products->lastItem() }} de {{ $products->total() }}
                resultados</h5>

            <div class="row">
                @foreach ($products as $product)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 text-center">
                        <div class="p-2">
                            <a href="{{ route('product_detail', $product->id) }}">
                                <img src="{{ asset('storage/' . $product->product_image) }}" class="card-img img-fluid"
                                    alt="{{ $product->name }}" width="120" height="120">
                            </a>

                            <div>
                                <small class="text-muted d-block mb-1">{{ $product->mark->name }}</small>

                                <a href="{{ route('product_detail', $product->id) }}"
                                    class="fw-bold text-primary d-block mb-1" style="text-decoration: none;">
                                    {{ $product->name }}
                                </a>

                                <div class="mb-1 text-warning">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>

                                @if ($product->stock)
                                    <span class="badge rounded-pill text-bg-success">
                                        En stock: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill text-bg-danger">Sin stock</span>
                                @endif

                                <div class="text-primary fw-semibold">
                                    ${{ number_format($product->price, 2) }}
                                </div>

                                <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                                    @csrf
                                    <div class="input-group mt-2 d-flex justify-content-center">
                                        <input type="number" name="stock" value="1" min="1"
                                            class="form-control quantity-input" style="max-width: 50px;">
                                        <button type="submit" class="btn btn-primary submit-btn">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </section>
    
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
<script>
        $(document).ready(function() {
            $('#search-input').on('input', function() {
                let query = $(this).val();

                if (query.length < 2) {
                    $('#search-results').hide();
                    return;
                }

                $.ajax({
                    url: '{{ route('searchProducts') }}',
                    method: 'GET',
                    data: {
                        q: query
                    },
                    success: function(data) {
                        let html = '';
                        if (data.length === 0) {
                            html = '<p class="p-2 mx-auto">No se encontraron productos.</p>';
                        } else {
                            data.forEach(function(product) {
                                html += `
                            <a href="/products/${product.id}" class="d-flex align-items-center p-2 text-decoration-none border-bottom" style="color: black;">
                                <img src="${product.product_image}" alt="${product.name}" style="width: 40px; height: 40px; object-fit: contain; margin-right: 10px;">
                                <div>
                                    <strong style="font-size: 14px;">${product.name}</strong><br>
                                    <small>$${parseFloat(product.price).toFixed(2)}</small>
                                </div>
                            </a>
                        `;
                            });
                        }
                        $('#search-results').html(html).show();
                    }
                });
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#search-form, #search-results').length) {
                    $('#search-results').hide();
                }
            });
        });
    </script>



@include('partials.cartSidebar')
@endsection