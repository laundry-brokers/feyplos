@extends('layouts.app')

@section('title', 'Laundry Fix | Partes y refacciones')

@section('content')
    <style>
        .partes-y-refacciones {
            background-image: url('/img/fix/refacciones_banner_refacciones.webp');
            width: 100%;
            height: 50vh;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .socios {
            width: 100%;
            height: auto;
        }

        .marks {
            width: 100%;
            height: 100vh;
            background-color: #FFF;
        }

        .bg-red {
            background-color: #D5E5FF !important;
        }

        .btn-primary {
            background-color: #1C609F !important;
            border-color: #1C609F !important;
        }

        .bg-light-blue {
            background-color: #d9eaff;
        }

        .banner-contact-partes {
            background-image: url('/img/fix/refacciones_banner_formulario.webp');
            width: 100%;
            height: auto;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
    
    <section class="partes-y-refacciones">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="text-white"
                        style="font-size: 100px; font-weight: 700; margin-top: 60px; margin-left: 150px;">
                        Partes y <br>Refacciones
                    </h2>
                </div>

                <div class="col-md-6">
                    <div class="position-relative" style="width: 400px; margin-top: 200px; margin-left: 250px;">
                        <div class="input-group rounded-pill shadow-sm overflow-hidden">
                            <input type="search" id="searchInput" class="form-control border-0"
                                placeholder="Buscar pieza...">
                            <button id="clearSearch" class="btn btn-danger d-none">
                                <i class="fas fa-times"></i>
                            </button>
                            <span class="input-group-text bg-primary text-white">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                        </div>

                        <div id="searchResults" class="position-absolute bg-white rounded shadow mt-1 w-100 d-none"
                            style="z-index: 1000;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="socios">
        <div class="container p-4">
            <div class="row">
                <div class="col">
                    <div style="margin-top: 20px;">
                        <img src="/img/fix/logo_lg.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div>
                        <img src="/img/fix/logo_dexter.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 30px;">
                        <img src="/img/fix/logo_danube.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 25px;">
                        <img src="/img/fix/logo_fagor.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 20px;">
                        <img src="/img/fix/logo_cmf.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 10px;">
                        <img src="/img/fix/logo_sumtex.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 30px;">
                        <img src="/img/fix/logo_maytag.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col">
                    <div style="margin-top: 35px;">
                        <img src="/img/fix/logo_speedqueen.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="marks py-4" id="dexter-brand">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-3 d-flex flex-column justify-content-center align-items-center text-white">
                    <img src="/img/fix/carritos_marcas_dexter.webp" alt="Dexter Washer" class="img-fluid px-3">
                </div>

                <div class="col-md-9 px-3 bg-light-blue">
                    <div class="d-flex justify-content-end align-items-center py-2">
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="prev">
                            <i class="bi bi-chevron-left fs-4"></i>
                        </button>
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="next">
                            <i class="bi bi-chevron-right fs-4"></i>
                        </button>
                    </div>

                    <div id="dexterCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($getByProductsForBrandDexter->chunk(3) as $chunkIndex => $chunk)
                                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                                    <div class="row">
                                        @foreach ($chunk as $productsForBrandDexter)
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="position-relative">
                                                        <img src="{{ asset('storage/' . $productsForBrandDexter['product_image']) }}"
                                                            class="card-img-top p-3"
                                                            style="height: 180px; object-fit: contain;"
                                                            alt="{{ $productsForBrandDexter['name'] }}">
                                                    </div>

                                                    <div class="card-body text-left px-2">
                                                        <h6 class="fw-bold text-primary mb-1">
                                                            {{ $productsForBrandDexter->name }}</h6>
                                                        <p class="text-muted small mb-2">
                                                            {{ $productsForBrandDexter->description }}</p>

                                                        <div class="text-warning mb-2">
                                                            <i class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                                        </div>

                                                        <div class="fw-bold text-dark">Sale:
                                                            ${{ number_format($productsForBrandDexter->price, 2) }}
                                                        </div>

                                                        <button class="btn btn-primary btn-sm mt-2">
                                                            <i class="fa-solid fa-cart-shopping"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4" id="lg-brand" style="margin-top: -280px;">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-3 d-flex flex-column justify-content-center align-items-center text-white">
                    <img src="/img/fix/carritos_marcas_lg.webp" alt="Dexter Washer" class="img-fluid px-3">
                </div>

                <div class="col-md-9 px-3 bg-light-blue">
                    <div class="d-flex justify-content-end align-items-center py-2">
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="prev">
                            <i class="bi bi-chevron-left fs-4"></i>
                        </button>
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="next">
                            <i class="bi bi-chevron-right fs-4"></i>
                        </button>
                    </div>

                    <div id="dexterCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($getByProductsForBrandLG->chunk(3) as $chunkIndex => $chunk)
                                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                                    <div class="row">
                                        @foreach ($chunk as $productsForBrandLG)
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="position-relative">
                                                        <img src="{{ asset('storage/' . $productsForBrandLG['product_image']) }}"
                                                            class="card-img-top p-3"
                                                            style="height: 180px; object-fit: contain;"
                                                            alt="{{ $productsForBrandLG['name'] }}">
                                                    </div>

                                                    <div class="card-body text-left px-2">
                                                        <h6 class="fw-bold text-primary mb-1">
                                                            {{ $productsForBrandLG->name }}
                                                        </h6>
                                                        <p class="text-muted small mb-2">
                                                            {{ $productsForBrandLG->description }}
                                                        </p>

                                                        <div class="text-warning mb-2">
                                                            <i class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                                        </div>

                                                        <div class="fw-bold text-dark">Sale:
                                                            ${{ number_format($productsForBrandLG->price, 2) }}
                                                        </div>

                                                        <button class="btn btn-primary btn-sm mt-2">
                                                            <i class="fa-solid fa-cart-shopping"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-4" id="fagor-brand" style="margin-top: 100px;">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-3 d-flex flex-column justify-content-center align-items-center text-white">
                    <img src="/img/fix/carritos_marcas_fagor.webp" alt="Dexter Washer" class="img-fluid px-3">
                </div>

                <div class="col-md-9 px-3 bg-light-blue">
                    <div class="d-flex justify-content-end align-items-center py-2">
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="prev">
                            <i class="bi bi-chevron-left fs-4"></i>
                        </button>
                        <button class="btn btn-link" data-bs-target="#dexterCarousel" data-bs-slide="next">
                            <i class="bi bi-chevron-right fs-4"></i>
                        </button>
                    </div>

                    <div id="dexterCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($getByProductsForBrandFagor->chunk(3) as $chunkIndex => $chunk)
                                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                                    <div class="row">
                                        @foreach ($chunk as $productsForBrandFagor)
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="position-relative">
                                                        <img src="{{ asset('storage/' . $productsForBrandFagor['product_image']) }}"
                                                            class="card-img-top p-3"
                                                            style="height: 180px; object-fit: contain;"
                                                            alt="{{ $productsForBrandFagor['name'] }}">
                                                    </div>

                                                    <div class="card-body text-left px-2">
                                                        <h6 class="fw-bold text-primary mb-1">
                                                            {{ $productsForBrandFagor->name }}</h6>
                                                        <p class="text-muted small mb-2">
                                                            {{ $productsForBrandFagor->description }}</p>

                                                        <div class="text-warning mb-2">
                                                            <i class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i
                                                                class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                                        </div>

                                                        <div class="fw-bold text-dark">Sale:
                                                            ${{ number_format($productsForBrandFagor->price, 2) }}
                                                        </div>

                                                        <button class="btn btn-primary btn-sm mt-2">
                                                            <i class="fa-solid fa-cart-shopping"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="banner-contact-partes">
        <div class="container d-flex flex-wrap align-items-center">
            <!-- Imagen de la caja -->
            <div class="col-lg-6 col-md-12 p-0">

            </div>

            <!-- Formulario -->
            <div class="col-lg-6 col-md-12 p-3 mt-3">
                <h2 style="color: #D67103; font-weight: 700;">No sabes qué pieza necesitas</h2>

                <div class="d-flex align-content-center gap-4">
                    <p style="font-weight: 600; color: #EBA400;">¡Uno de
                        nuestros asesores se contactara contigo en menos de 24 horas!</p>
                    <img src="/img/fix/refacciones_icono_estrella.webp" alt="star" class="img-fluid"
                        width="50" style="margin-top: -10px;">
                </div>

                <form class="mt-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Nombre" name="name">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Estado" name="state">
                        </div>
                        <div class="col-md-6">
                            <input type="tel" class="form-control" placeholder="Teléfono" name="phone">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="¿Cuál es tu falla?"
                                name="service">
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" placeholder="Correo electrónico"
                                name="email">
                        </div>
                        <div class="col-md-6 text-end">
                            <button type="submit" class="btn"
                                style="background-color: #F7931E; color: white; font-weight: 600;">
                                Solicitar más información <i class="fa-regular fa-square-caret-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <br><br><br><br>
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


@include('partials.cartSidebar')
@endsection