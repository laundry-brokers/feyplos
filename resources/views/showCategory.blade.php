@extends('layouts.app')

@section('title', 'Categoría: ' . $category->name)

@section('content')
    <style>
        .btn-primary {
            background-color: #2775AB !important;
            border-color: #2775AB !important;
        }
    </style>
    
    <div class="container py-4">
        <h1 class="mb-4">{{ $category->name }}</h1>

        @if ($category->description)
            <p class="text-muted mb-4">{{ $category->description }}</p>
        @endif

        @if ($products->count())
            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                        <a href="{{ route('product_detail', $product->id) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-lg">
                                <img src="{{ asset('storage/' . $product->product_image) }}" class="card-img-top"
                                    alt="{{ $product->name }}" style="height:200px; object-fit:contain;">
                                <div class="card-body">
                                    <h6 class="mb-1 text-dark">{{ $product->name }}</h6>
                                    <small class="text-muted d-block">{{ $product->sku ?? '' }}</small>
                                    <div class="fw-bold mt-2">${{ number_format($product->price, 2) }}</div>
                                </div>
                                <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                                    @csrf
                                    <div class="input-group mt-2" style="margin-left: 15px">
                                        <input type="number" name="stock" value="1" min="1"
                                            class="form-control quantity-input" style="max-width: 50px;">
                                        <button type="submit" class="btn btn-primary submit-btn">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </form>
                                <br>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @else
            <div class="alert alert-info">No hay productos en esta categoría.</div>
        @endif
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

    @include('partials.cartSidebar')
@endsection
