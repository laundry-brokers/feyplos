@extends('layouts.app')

@section('title', 'Laundry Fix | Tienda')

@section('content')
    <style>
        .product_detail .card-img {
            object-fit: contain;
            max-height: 520px;
        }

        .product_detail .quantity-input {
            max-width: 60px;
            text-align: center;
        }

        .btn-primary {
            background-color: #2775AB !important;
            border-color: #2775AB !important;
        }

        .cart-image {
            width: 80px;
            height: auto;
            object-fit: contain;
        }
    </style>
    <section class="product_detail">
        <div class="container p-4">
            <div class="row">
                <div class="col-md-7">
                    <div>
                        <img src="{{ asset('storage/' . $product->product_image) }}" class="card-img img-fluid"
                            alt="{{ $product->name }}">
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="mb-3" style="margin-left: 30px;">
                        <img src="/img/feyplos_logo.svg" alt="Logo" class="img-fluid" width="280">
                    </div>

                    <p style="color: #2974AB; font-size: 18px; font-weight: 500; margin-left: 50px; margin-top: 20px;">
                        {{ $product->name }}
                    </p>

                    <p style="color: #2974AB; font-size: 15px; font-weight: 400; margin-left: 50px;">
                        Categoría: {{ $product->category->name }}
                    </p>

                    <p style="color: #152E58; font-size: 19px; margin-left: 50px; font-weight: 500;">
                        {{ $product->description }}
                    </p>

                    <small style="margin-left: 50px; font-size: 20px; color: #12204D;">
                        {{ number_format($product->price, 2) }}
                    </small>
                    
                    <div style="margin-left: -310px;" class="mt-4">
                        <form method="POST" action="{{ route('addToCartDetail') }}" class="add-to-cart-form"
                            data-product-id="{{ $product->id }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group mt-2 d-flex justify-content-center">
                                <input type="number" name="stock" value="1" min="1"
                                    class="form-control quantity-input" />
                                <button type="submit" class="btn btn-primary submit-btn">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="related-products mt-5">
        <div class="container">
            <h5 class="mb-4 text-center" style="color: #12204D; font-size: 35px; font-weight: 600;">
                Productos Relacionados
            </h5>

            <div class="row">
                @foreach ($relatedProducts as $related)
                    <div class="col-md-3 mb-4 text-center" style="margin-top: 100px;">
                        <img src="{{ asset('storage/' . $related->product_image) }}" class="img-fluid"
                            alt="{{ $related->name }}">
                        <p class="mt-2">{{ $related->name }}</p>
                        <p class="text-primary">${{ number_format($related->price, 2) }}</p>

                        <form method="POST" action="{{ route('addToCartDetail') }}" class="add-to-cart-form text-center"
                            data-product-id="{{ $related->id }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $related->id }}">

                            <div class="input-group mt-2 d-inline-flex">
                                <input type="number" name="stock" value="1" min="1"
                                    class="form-control text-center"
                                    style="border-top-left-radius: 0.375rem; border-bottom-left-radius: 0.375rem; width: 100px !important;" />
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cartSidebar')
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const productId = form.dataset.productId;
                const quantityEl = form.querySelector('.quantity-input');
                const quantity = quantityEl ? quantityEl.value : 1;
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
        });

        function updateCartSidebar(cart, total) {
            const container = document.querySelector('#cart-sidebar-body');
            container.innerHTML = '';

            Object.entries(cart).forEach(([id, item]) => {
                container.innerHTML += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <img src="/storage/${item.product_image}" 
                        alt="${item.name}" 
                        class="cart-image">
                    <div class="ms-2">
                        <div>${item.name}</div>
                        <small>${item.stock} × $${parseFloat(item.price).toFixed(2)}</small>
                    </div>
                </div>
            `;
            });

            const totalEl = document.querySelector('#cart-sidebar-total');
            if (totalEl) totalEl.innerText = `$${total.toFixed(2)}`;

            const badge = document.querySelector('#cart-badge');
            if (badge) badge.innerText = Object.keys(cart).length;

            if (window.bootstrap) {
                const offcanvasEl = document.getElementById('cartSidebar');
                if (offcanvasEl) {
                    const offcanvas = new bootstrap.Offcanvas(offcanvasEl);
                    offcanvas.show();
                }
            }
        }
    </script>
@endpush
