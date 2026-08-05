@extends('layouts.app')

@section('title', 'Laundry Fix | Servicios')

@section('content')
    <style>
        .contact-bg {
            background-image: url('/img/fix/fondo_contacto.webp');
            background-size: cover;
            background-position: center;
            min-height: 100%;
            height: 100%;
        }

        .btn-primary {
            background-color: #DD892A !important;
            border-color: #DD892A !important;
        }

        .footer {
            background-image: url('/img/fix/fondo_datos-50.webp');
            max-width: 100%;
            height: 45vh;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        .my-float {
            margin-top: 16px;
        }

        .bg-blue-900 {
            background-color: #12204D;
            width: 100%;
            height: 100px;
        }

        .banner-services {
            background-image: url('/img/fix/banner_servicios.webp');
            width: 100%;
            height: 50vh;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .shadow-blue {
            background-image: url('/img/fix/fondo_marcha.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .shadow-blue-200 {
            background-image: url('/img/fix/fondo_correctivo.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .shadow-blue-300 {
            background-image: url('/img/fix/fondo_diagnostico.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .shadow-blue-100 {
            background-image: url('/img/fix/fondo_correctivo_new.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .shadow-blue-400 {
            background-image: url('/img/fix/fondo_tecnico.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .shadow-blue-500 {
            background-image: url('/img/fix/fondo_contacto-23.webp');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
        }
    
    </style>
    <section class="banner-services">

    </section>

    <section class="puesta-en-marcha">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue">
                        <div class="row">
                            <div class="col-md-5 col-sm-12 col-lg-5 col-xl-5 col-xxl-5">
                                <div style="margin-left: 100px; margin-top: 200px;">
                                    <img src="/img/fix/icono_marcha.webp" alt="" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-7 col-sm-12 col-lg-7 col-xl-7 col-xxl-7">
                                <div style="margin-left: -100px; margin-top: 100px;">
                                    <img src="/img/fix/texto_marcha.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_marcha.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mantenimiento">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_preventivo.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue-200">
                        <div class="row">
                            <div class="col-md-7 col-sm-12 col-lg-7 col-xl-7 col-xxl-7">
                                <div style="margin-top: 100px; margin-left: 50px;">
                                    <img src="/img/fix/texto_preventivo.webp" alt="" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-5 col-sm-12 col-lg-5 col-xl-5 col-xxl-5">
                                <div style="margin-left: 100px; margin-top: 180px;">
                                    <img src="/img/fix/icono_preventivo.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="diagnostico">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue-300">
                        <div class="row">
                            <div class="col-md-7 col-sm-12 col-lg-7 col-xl-7 col-xxl-7">
                                <div style="margin-top: 200px; margin-left: 50px;">
                                    <img src="/img/fix/icono_diagnostico.webp" alt="" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-5 col-sm-12 col-lg-5 col-xl-5 col-xxl-5">
                                <div style="margin-top: 150px; margin-left: -300px;">
                                    <img src="/img/fix/texto_diagnostico.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_diagnostico.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="correctivo">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_correctivo.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue-100">
                        <div class="row">
                            <div class="col-md-7 col-sm-12 col-lg-7 col-xl-7 col-xxl-7">
                                <div style="margin-top: 130px; margin-left: 50px;">
                                    <img src="/img/fix/texto_correctivo.webp" alt="" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-5 col-sm-12 col-lg-5 col-xl-5 col-xxl-5">
                                <div style="margin-top: 200px; margin-left: 90px;">
                                    <img src="/img/fix/icono_correctivo.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tecnico">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue-400">
                        <div class="row">
                            <div class="col-md-5 col-sm-12 col-lg-5 col-xl-5 col-xxl-5">
                                <div style="margin-top: 220px; margin-left: 50px;">
                                    <img src="/img/fix/icono_tecnico.webp" alt="" class="img-fluid">
                                </div>
                            </div>

                            <div class="col-md-7 col-sm-12 col-lg-7 col-xl-7 col-xxl-7">
                                <div style="margin-top: 150px; margin-left: -120px;">
                                    <img src="/img/fix/texto_tecnico.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_tecnico.webp" alt="" class="img-fluid">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="contacto">
        <div class="container-fluid">
            <div class="row p-0">
                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div>
                        <img src="/img/fix/foto_contacto.webp" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xx-6 p-0">
                    <div class="shadow-blue-500">
                        <br><br><br>
                        <h2
                            style="color: #06598B; font-size: 40px; font-weight: 700; text-transform: uppercase; margin-left: 52px;">
                            Contácto</h2>
                        <p style="color: #9CC9FF; font-size: 20px; font-weight: 500; margin-left: 52px;">DEJANOS TUS
                            DATOS</p>

                        <div class="d-flex align-content-center gap-4">
                            <p style="color: #C67408; font-size: 16px; font-weight: 500; margin-left: 52px;">¡Uno de
                                nuestros asesores se contactara contigo en menos de 24 horas!</p>
                            <img src="/img/fix/icono_estrella.webp" alt="star" class="img-fluid" width="50"
                                style="margin-top: -10px;">
                        </div>


                        <div class="container" style="max-width: 90%">
                            <form action="">
                                <div class="row">
                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Nombre"
                                                name="name">
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Estado"
                                                name="state">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="form-group">
                                            <input type="tel" class="form-control" placeholder="Teléfono"
                                                name="phone">
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control"
                                                placeholder="¿Que servicio necesitas?" name="service">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="form-group">
                                            <input type="email" class="form-control"
                                                placeholder="Correo electrónico" name="email">
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 mt-3">
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">
                                                Solicitar más información
                                                <i class="fa-regular fa-square-caret-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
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


@include('partials.cartSidebar')
@endsection
