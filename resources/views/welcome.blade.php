@extends('layouts.app')

@section('title', 'Laundry Fix | Inicio')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .bg-icons {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .bg-cta {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .bg-vendido {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .bg-promotions {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .bg-dark-icons {
        background-color: #000000;
        width: 100%;
        height: auto;
    }

    .bg-urrea {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .bg-marks {
        background-color: #FFFFFF;
        width: 100%;
        height: auto;
    }

    .urrea-swiper .swiper-slide {
        height: auto;
    }

    .urrea-swiper .card {
        height: 100%;
    }

    .urrea-swiper .swiper-pagination-bullet {
        background: #c4c4c4;
        opacity: 1;
    }

    .urrea-swiper .swiper-pagination-bullet-active {
        background: #d63031;
    }

    .add-bar {
        height: 48px;
    }

    .qty-input {
        width: 64px;
        border-radius: 0;
        border-right: 0;
        text-align: center;
        box-shadow: none !important;
    }

    .add-btn {
        background: #E53935;
        border: 0;
        border-radius: 0;
        color: #fff;
        font-weight: 700;
        font-size: 15px;
    }

    .add-btn:hover {
        background: #D32F2F;
        color: white;
        font-size: 15px;
    }

    .card {
        display: flex;
        flex-direction: column;
    }

    .card-body {
        flex: 1 1 auto;
        border-color: white !important;
    }

    .mark-logo {
        aspect-ratio: 1 / 1;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform .2s, box-shadow .2s;
        cursor: pointer;
    }

    .mark-logo:hover,
    .mark-logo.active {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .urrea-card {
        border: 0;
        border-radius: .5rem;
        overflow: hidden;
    }

    .urrea-card .img-wrap {
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .urrea-card img {
        max-height: 160px;
        width: auto;
        object-fit: contain;
    }

    .urrea-card .title {
        font-weight: 600;
        margin-bottom: .25rem;
    }

    .urrea-card .meta {
        color: #6c757d;
        font-size: .9rem;
        line-height: 1.25;
        margin-bottom: .5rem;
    }

    .urrea-card .price {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: .75rem;
    }

    .urrea-card .cta {
        background: #e53935;
        color: #fff;
        width: 100%;
        border: 0;
        padding: .9rem 1rem;
        font-weight: 600;
        text-transform: none;
        border-radius: 0;
        /* barra roja plana como en la captura */
    }

    .urrea-card .cta:hover {
        filter: brightness(.95);
        color: #fff;
    }

    .urrea-swiper .swiper-slide {
        height: auto;
    }

    /* que la tarjeta crezca natural */


    @media (min-width: 992px) {
        .col-lg-2-4 {
            flex: 0 0 auto;
            width: 20%;
        }
    }

</style>


<div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="/img/banner_01.png" class="d-block w-100" alt="banner_1">
        </div>
        <div class="carousel-item">
            <img src="/img/banner_02.png" class="d-block w-100" alt="banner_2">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<section class="bg-icons">
    <div class="container">
        <div class="row p-4">

            <div class="col text-center">
                <img src="/img/iconos/icono_01.png" alt="Herramientas Manual" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Herramientas Manual</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_02.png" alt="Herramientas de Poder" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Herramientas de Poder</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_03.png" alt="Plomería" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Plomería</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_04.png" alt="Jardinería" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Jardinería</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_05.png" alt="Pinturas" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Pinturas</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_06.png" alt="Eléctrico" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Eléctrico</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_07.png" alt="Candados" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Candados</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_08.png" alt="Construcción" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Construcción</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_09.png" alt="Seguridad" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Seguridad</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_10.png" alt="Pegamentos" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Pegamentos</p>
            </div>

            <div class="col text-center">
                <img src="/img/iconos/icono_11.png" alt="Automotriz" class="img-fluid mx-auto">
                <p class="mt-2 mb-0 fw-bold">Automotriz</p>
            </div>

        </div>
    </div>
</section>


<section class="bg-cta mt-5" id="marks">
    <h3 class="text-uppercase fw-bold text-center mt-5">Marcas</h3>
    <div class="container">
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">
            @foreach ($marks as $mark)
            <div class="col text-center">
                <a href="{{ route('show', $mark->id) }}" class="d-block">
                    @php
                    $logoUrl = $mark->logo_path
                    ? asset('storage/' . $mark->logo_path)
                    : asset('img/cta/default.png');
                    @endphp

                    <img src="{{ $logoUrl }}" alt="{{ $mark->name }}" class="img-fluid mark-logo">
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


<section class="bg-vendido" id="lo-mas-vendido">
    <h3 class="text-uppercase fw-bold text-center mt-5">Lo más vendido</h3>

    <div class="container">
        <div class="row">
            <div class="col-6 col-sm-4 col-md-3 col-lg-2-4">
                <div class="card shadow border-0">
                    <div class="text-center p-3">
                        <img src="/img/REPN100_product_prueeba.jpg" alt="Producto" class="img-fluid" style="max-height: 160px; object-fit: contain;">
                    </div>

                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Producto</h6>
                        <p class="card-text text-muted small mb-2">Marca<br>Código</p>
                        <div class="fw-bold fs-6 mb-2">$10,000</div>
                    </div>

                    <div class="card-footer p-0 border-0">
                        <a href="#" class="btn btn-danger w-100 rounded-0">Añadir al Carrito</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3 col-lg-2-4">
                <div class="card shadow border-0">
                    <div class="text-center p-3">
                        <img src="/img/REPN100_product_prueeba.jpg" alt="Producto" class="img-fluid" style="max-height: 160px; object-fit: contain;">
                    </div>

                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Producto</h6>
                        <p class="card-text text-muted small mb-2">Marca<br>Código</p>
                        <div class="fw-bold fs-6 mb-2">$10,000</div>
                    </div>

                    <div class="card-footer p-0 border-0">
                        <a href="#" class="btn btn-danger w-100 rounded-0">Añadir al Carrito</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3 col-lg-2-4">
                <div class="card shadow border-0">
                    <div class="text-center p-3">
                        <img src="/img/REPN100_product_prueeba.jpg" alt="Producto" class="img-fluid" style="max-height: 160px; object-fit: contain;">
                    </div>

                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Producto</h6>
                        <p class="card-text text-muted small mb-2">Marca<br>Código</p>
                        <div class="fw-bold fs-6 mb-2">$10,000</div>
                    </div>

                    <div class="card-footer p-0 border-0">
                        <a href="#" class="btn btn-danger w-100 rounded-0">Añadir al Carrito</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3 col-lg-2-4">
                <div class="card shadow border-0">
                    <div class="text-center p-3">
                        <img src="/img/REPN100_product_prueeba.jpg" alt="Producto" class="img-fluid" style="max-height: 160px; object-fit: contain;">
                    </div>

                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Producto</h6>
                        <p class="card-text text-muted small mb-2">Marca<br>Código</p>
                        <div class="fw-bold fs-6 mb-2">$10,000</div>
                    </div>

                    <div class="card-footer p-0 border-0">
                        <a href="#" class="btn btn-danger w-100 rounded-0">Añadir al Carrito</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3 col-lg-2-4">
                <div class="card shadow border-0">
                    <div class="text-center p-3">
                        <img src="/img/REPN100_product_prueeba.jpg" alt="Producto" class="img-fluid" style="max-height: 160px; object-fit: contain;">
                    </div>

                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Producto</h6>
                        <p class="card-text text-muted small mb-2">Marca<br>Código</p>
                        <div class="fw-bold fs-6 mb-2">$10,000</div>
                    </div>

                    <div class="card-footer p-0 border-0">
                        <a href="#" class="btn btn-danger w-100 rounded-0">Añadir al Carrito</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-promotions" id="promociones">
    <h3 class="text-uppercase fw-bold text-center mt-5">Promociones</h3>

    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                <div>
                    <img src="/img/promociones/promocion_1.png" alt="promocion_1" class="img-fluid">
                </div>
            </div>

            <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                <div>
                    <img src="/img/promociones/promocion_2.png" alt="promocion_2" class="img-fluid">
                </div>
            </div>

            <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                <div>
                    <img src="/img/promociones/promocion_3.png" alt="promocion_3" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-dark-icons">
    <div class="container mt-5">
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-4 justify-content-center">

            <div class="col text-center p-4">
                <img src="/img/iconos_proceso_1.png" alt="" class="img-fluid mx-auto">
                <p class="text-white mt-2">1. Busca tus productos</p>
            </div>

            <div class="col text-center p-4">
                <img src="/img/iconos_proceso_2.png" alt="" class="img-fluid mx-auto">
                <p class="text-white mt-2">2. Agrégalos a tu carrito</p>
            </div>

            <div class="col text-center p-4">
                <img src="/img/iconos_proceso_3.png" alt="" class="img-fluid mx-auto">
                <p class="text-white mt-2">3. Crea tu cuenta</p>
            </div>

            <div class="col text-center p-4">
                <img src="/img/iconos_proceso_4.png" alt="" class="img-fluid mx-auto">
                <p class="text-white mt-2">4. Realiza tu pago</p>
            </div>

            <div class="col text-center p-4">
                <img src="/img/iconos_proceso_5.png" alt="" class="img-fluid mx-auto">
                <p class="text-white mt-2">5. Recíbelo en tu domicilio</p>
            </div>

        </div>
    </div>
</section>


<section class="bg-urrea">
    <h3 class="text-uppercase fw-bold text-center mt-5">Productos Urrea</h3>

    <div class="container">
        @if($latestProducts->isEmpty())
            <div class="text-center py-5">
                <p class="fs-5 text-muted">No hay productos aún.</p>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4 justify-content-center">
                @foreach ($latestProducts as $product)
                    <div class="col">
                        <div class="card shadow-lg urrea-card h-100">
                            <div class="img-wrap">
                                <img
                                    src="{{ asset('storage/' . $product->product_image) }}"
                                    alt="{{ $product->name }}"
                                    class="img-fluid"
                                >
                            </div>
                            <div class="card-body text-center p-3">
                                <div class="title">{{ $product->name }}</div>
                                <div class="meta">
                                    {{ $product->mark->name }}<br>
                                    {{ $product->sku }}
                                </div>
                                <div class="price">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </div>
                            <div class="card-footer p-0 border-0">
                                <form
                                    method="POST"
                                    action="{{ route('addToCartDetail') }}"
                                    class="add-to-cart-form"
                                    data-product-id="{{ $product->id }}"
                                >
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="stock"        value="1">
                                    <button
                                        type="submit"
                                        class="cta"
                                        data-success-text="Se agregó al Carrito"
                                    >
                                        Añadir al Carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>



<section class="bg-marks">
    <h3 class="text-uppercase fw-bold text-center mt-5">Nuestras marcas</h3>

    <div class="container">
        <div class="row">
            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_1.png" alt="marca_1" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_2.png" alt="marca_2" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_3.png" alt="marca_3" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_4.png" alt="marca_4" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_5.png" alt="marca_5" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_6.png" alt="marca_6" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_7.png" alt="marca_7" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_8.png" alt="marca_8" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_9.png" alt="marca_9" class="img-fluid">
                </div>
            </div>

            <div class="col">
                <div>
                    <img src="/img/marcas/marcas_10.png" alt="marca_10" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.body.addEventListener('submit', async e => {
    const form = e.target.closest('.add-to-cart-form');
    if (!form) return;
    e.preventDefault();

    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.textContent.trim();
    const successText  = 'Se agregó con éxito tu producto al carrito';

    btn.disabled    = true;
    btn.textContent = successText;

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        credentials: 'same-origin',
        redirect: 'manual',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN':    document.querySelector('meta[name="csrf-token"]').content,
          'Content-Type':     'application/json',
          'Accept':           'application/json'
        },
        body: JSON.stringify({
          product_id: form.product_id.value,
          stock:      parseInt(form.stock.value, 10)
        })
      });

      // consumimos la respuesta JSON para completar el flujo
      await res.json();
    } catch (err) {
      console.error(err);
    } finally {
      setTimeout(() => {
        btn.textContent = originalText;
        btn.disabled   = false;
      }, 1000);
    }
  }, true);
});

public function addToCartDetail(Request $request)
{
    // tu lógica de agregar al carrito…
    // por ejemplo:
    $productId = $request->input('product_id');
    $stock     = $request->input('stock', 1);
    Cart::add($productId, $stock);

    // Si es AJAX devolvemos JSON
    if ($request->ajax()) {
        return response()->json([
            'cart'  => session('cart', []),
            'total' => Cart::total(), 
        ]);
    }

    // Si no es AJAX, haces el redirect
    return redirect()->back()->with('success','Producto agregado');
}

</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const updateQuantity = (id, newQuantity) => {
            fetch("/update", {
                    method: "POST"
                    , headers: {
                        "Content-Type": "application/json"
                        , "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    }
                    , body: JSON.stringify({
                        id
                        , quantity: newQuantity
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
                    method: 'POST'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    }
                    , body: JSON.stringify({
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
                    method: 'POST'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    }
                    , body: JSON.stringify({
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
            url: `/remove/${id}`
            , type: 'DELETE'
            , success: function(response) {
                if (response.success) {
                    $('.cart-container').replaceWith(response.cartHtml);
                } else {
                    alert('No se pudo eliminar el producto.');
                }
            }
            , error: function() {
                alert('Error al eliminar el producto.');
            }
        });
    });

</script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    (() => {
        const count = {
            {
                $latestProducts - > count()
            }
        };
        new Swiper('.urrea-swiper', {
            slidesPerView: 1.2
            , spaceBetween: 16
            , loop: count > 5
            , pagination: {
                el: '.swiper-pagination'
                , clickable: true
            }
            , navigation: {
                nextEl: '.swiper-button-next'
                , prevEl: '.swiper-button-prev'
            }
            , breakpoints: {
                576: {
                    slidesPerView: 2.2
                }
                , 768: {
                    slidesPerView: 3
                }
                , 992: {
                    slidesPerView: 4
                }
                , 1200: {
                    slidesPerView: 5
                }
            }
        });
    })();

</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('subscribe-form');
        const fb = document.getElementById('subscribe-feedback');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = form.email.value.trim();
            const btn = form.querySelector('button');

            fb.style.display = 'none';
            btn.disabled = true;

            try {
                const res = await fetch(form.action, {
                    method: 'POST'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': csrf
                        , 'Accept': 'application/json'
                    }
                    , body: JSON.stringify({
                        email
                    })
                });

                const data = await res.json().catch(() => ({}));

                if (res.ok && data.ok) {
                    fb.textContent = data.message || '¡Gracias por suscribirte!';
                    fb.className = 'text-success small mt-2';
                    fb.style.display = 'block';
                    form.reset();

                    setTimeout(() => {
                        fb.style.display = 'none';
                        fb.textContent = '';
                    }, 5000);
                } else {
                    fb.textContent = data.message || 'No se pudo suscribir.';
                    fb.className = 'text-danger small mt-2';
                    fb.style.display = 'block';
                }
            } catch (err) {
                console.error(err);
                fb.textContent = 'Error de red.';
                fb.className = 'text-danger small mt-2';
                fb.style.display = 'block';
            } finally {
                btn.disabled = false;
            }
        });
    });

</script>

<script>
  var myCarousel = document.querySelector('#carouselExample')
  var carousel = new bootstrap.Carousel(myCarousel, {
    interval: 5000,
    ride: 'carousel'
  })
</script>

@include('partials.cartSidebar')
@endsection
