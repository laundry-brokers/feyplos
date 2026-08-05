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
    }

    .product-img {
        max-width: 80px;
    }

    .icon-radio {
        width: 20px;
        height: 20px;
    }

    .nav-link {
        position: relative;
        color: #162D59;
        transition: color 0.3s ease;
        font-weight: 600;
        font-size: 19px;
    }

    .nav-link:hover,
    .nav-link.active-link {
        color: #DE8B30;
    }

    .nav-link.active-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 25%;
        width: 50%;
        height: 3px;
        background-color: #DE8B30;
        border-radius: 2px;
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

</style>
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=MXN"></script>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">Proceso de pago</h2>
            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->has('stripeToken'))
            <div class="alert alert-danger">{{ $errors->first('stripeToken') }}</div>
            @endif
            <form id="checkout-form" action="{{ route('checkout.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="stripeToken" id="stripeTokenInput">
                <div class="mb-4">
                    @guest
                    <h5 class="fw-semibold">Información de contacto</h5>
                    <p class="text-muted">Usaremos este correo electrónico para enviarte detalles y actualizaciones relacionadas con tu pedido.</p>
                    @endguest
                    @if(Auth::check())
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                    @else
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Correo electrónico">
                    @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @endif
                    @guest
                    <small class="text-muted">En este momento estás realizando la compra como invitado.</small>
                    @endguest
                </div>

                <div class="mb-4">
                    <h5 class="fw-semibold">Dirección de envío</h5>
                    <p class="text-muted">Introduce la dirección a donde quieres que se entregue tu pedido.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            @if(Auth::check())
                            <input type="hidden" name="first_name" value="{{ Auth::user()->first_name }}">
                            @else
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" placeholder="Nombre">
                            @error('first_name')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if(Auth::check())
                            <input type="hidden" name="last_name" value="{{ Auth::user()->last_name }}">
                            @else
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" placeholder="Apellidos">
                            @error('last_name')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            @endif
                        </div>
                        <div class="col-md-12">
                            <select name="country" class="form-select @error('country') is-invalid @enderror">
                                <option value="" selected>País / Región</option>
                                <option value="México">México</option>
                            </select>
                            @error('country')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control @error('street_address') is-invalid @enderror" name="street_address" placeholder="Dirección de la calle">
                            @error('street_address')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <a href="#" class="text-decoration-none">+ Añadir apartamento, habitación, escalera, etc.</a>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control @error('city') is-invalid @enderror" name="city" placeholder="Población">
                            @error('city')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control @error('state') is-invalid @enderror" name="state" placeholder="Región / Provincia">
                            @error('state')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control @error('postal_code') is-invalid @enderror" name="postal_code" placeholder="Código postal / ZIP">
                            @error('postal_code')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <input type="tel" class="form-control" name="phone" placeholder="Teléfono (opcional)">
                        </div>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" checked>
                        <label class="form-check-label">Usar la misma dirección para facturación</label>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-semibold">Opciones de envío</h5>
                    <div class="form-check border rounded p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <input class="form-check-input me-2" type="radio" name="envio" checked>
                            <label class="form-check-label">Envío gratis</label>
                        </div>
                        <span class="fw-semibold">GRATIS</span>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-semibold">Opciones de pago</h5>
                    <label class="form-label">Tarjeta de crédito (Stripe)</label>
                    <div id="card-element" class="form-control py-3 px-2"></div>
                    <small class="text-danger mt-2" id="card-errors" role="alert"></small>
                    <div class="mt-2">
                        <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" width="40">
                        <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="MasterCard" width="40">
                        <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" width="40">
                    </div>
                </div>

                <div>
                    <label class="form-label">Paga con PayPal</label>
                    <div id="paypal-button-container"></div>
                </div>

                <hr>

                <p>Al proceder con tu compra aceptas nuestros Términos y condiciones y Política de privacidad</p>

                <div class="d-flex gap-5 mt-5 justify-content-between">
                    <a href="{{ route('cart') }}" class="text-secondary">
                        <i class="fa-solid fa-arrow-left"></i>
                        Volver al carrito
                    </a>
                    <button type="submit" class="btn btn-primary p-2" style="width: 400px !important;">Realizar el pedido</button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="border rounded p-4 shadow-lg">
                <h5 class="fw-semibold mb-3">Resumen del pedido</h5>

                @php
                $cartItems = session('cart', []);
                $subtotal = collect($cartItems)->sum(fn($item) => $item['price'] * $item['stock']);
                @endphp

                @forelse($cartItems as $item)
                @php
                $img = $item['product_image']
                ? asset('storage/' . $item['product_image'])
                : asset('img/no-image.png');
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <img src="{{ $img }}" class="me-3" alt="{{ $item['name'] }}" width="60" onerror="this.src='{{ asset('img/no-image.png') }}'">
                        <div>
                            <p class="m-0 fw-bold">{{ $item['name'] }}</p>
                            <small class="text-muted">Cantidad: {{ $item['stock'] }}</small>
                        </div>
                    </div>
                    <span class="fw-semibold">${{ number_format($item['price'] * $item['stock'], 2) }}</span>
                </div>
                @empty
                <p>No hay productos en el carrito.</p>
                @endforelse

                <hr>

                <div class="mb-3">
                    <a href="#" class="text-decoration-none">+ Añade un cupón</a>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span class="fw-semibold">${{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Entrega</span>
                    <span class="fw-semibold">GRATIS</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>${{ number_format($subtotal, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const stripe = Stripe("{{ config('services.stripe.key') }}");
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        paypal.Buttons({
            createOrder: async () => {
                await fetch("{{ route('checkout.draft') }}", {
                    method: 'POST'
                    , credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                    , body: new FormData(document.getElementById('checkout-form'))
                });

                let resp = await fetch("{{ route('checkout.paypalCreate') }}", {
                    method: 'POST'
                    , credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        , 'Content-Type': 'application/json'
                    }
                    , body: JSON.stringify({})
                });

                let {
                    orderID
                } = await resp.json();
                return orderID;
            },

            onApprove: data => {
                window.location = "{{ route('checkout.capture') }}?token=" + data.orderID;
            },

        }).render('#paypal-button-container');

    });

</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const stripe = Stripe("{{ config('services.stripe.key') }}");
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.getElementById('checkout-form');
        const stripeInput = document.getElementById('stripeTokenInput');
        const cardErrors = document.getElementById('card-errors');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const {
                token
                , error
            } = await stripe.createToken(cardElement);

            if (error) {
                cardErrors.textContent = error.message;
            } else {
                cardErrors.textContent = "";
                stripeInput.value = token.id;
                form.submit();
            }
        });
    });

</script>

@include('partials.cartSidebar')
@endsection
