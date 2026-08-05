<style>
    .navbar-top {
        background-color: #fff;
        border-bottom: 2px solid #000;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .navbar-top .navbar-brand img {
        width: 220px;
    }

    .navbar-top form {
        flex-grow: 1;
        max-width: 500px;
    }

    .navbar-top .form-control {
        border-radius: 0;
        font-size: 0.95rem;
    }

    .navbar-top .btn-dark {
        border-radius: 0;
    }

    .navbar-top .btn-action {
        text-align: center;
        font-size: 0.8rem;
        line-height: 1.2;
        margin-left: 1rem;
        color: #424549;
        font-weight: 600;
    }

    /* ---------- Navbar Secondary ---------- */
    .navbar-secondary {
        background-color: #000;
    }

    .navbar-secondary .navbar-nav {
        width: 100%;
    }

    .navbar-secondary .nav-link {
        display: block;
        height: 100%;
        line-height: 3rem;
        color: #fff;
        padding: 0 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .navbar-secondary .nav-link.active,
    .navbar-secondary .nav-link:hover {
        background-color: #D32020;
        color: #fff;
    }

    .navbar-secondary .dropdown-toggle::after {
        content: "\f078";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        margin-left: 0.5rem;
        color: #fff;
    }

</style>

<nav class="navbar navbar-expand-lg navbar-top py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="/img/feyplos_logo.svg" alt="Logo FEYPLOS" class="img-fluid">
        </a>

        <form class="d-flex mx-auto w-100 justify-content-center px-4" action="{{ route('searchProducts') }}" method="GET" id="search-form" style="position: relative;">
            <input class="form-control me-2" type="search" name="q" id="search-input" autocomplete="off" placeholder="Busca tu Producto Aquí (SKU, Código, Nombre, etc)">
            <button class="btn btn-dark" type="submit" id="search-button" disabled>
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <div id="search-results" style="position: absolute;
                  background: white;
                  width: 100%;
                  max-width: 400px;
                  z-index: 1000;
                  border-radius: 15px;
                  box-shadow: 0 0 10px rgba(0,0,0,0.2);
                  display: none;
                  top: 100%;
                  left: 0;
                  margin-top: 4px;">
                {{-- Aquí van los resultados --}}
            </div>
        </form>

        <div class="d-flex align-items-start text-center">
            <a href="#" class="btn btn-link btn-action text-decoration-none">
                <i class="fa-brands fa-whatsapp fs-5"></i><br>Contactanos<br>en WhatsApp
            </a>

            @auth
            @role('cliente')
            <a class="btn btn-link btn-action text-decoration-none {{ request()->is('home') ? 'active-link' : '' }}" href="{{ route('home') }}">
                <i class="fa-solid fa-user fs-5"></i><br>Dashboard
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link btn-action text-decoration-none">
                    <i class="fa-solid fa-right-from-bracket fs-5"></i><br>Cerrar<br>sesión
                </button>
            </form>
            @endrole
            @else
            <a href="{{ url('/login') }}" class="btn btn-link btn-action text-decoration-none {{ request()->is('login') ? 'active-link' : '' }}">
                <i class="fa-solid fa-user fs-5"></i><br>Ingresar<br>ó Registrarme
            </a>
            @endauth

            <a class="btn btn-link btn-action text-decoration-none position-relative" href="#" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar">
                <i class="fa-solid fa-cart-shopping fs-5"></i><br>Ver mi<br>carrito
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge">
                    {{ count(session('cart', [])) }}
                </span>
            </a>
        </div>
    </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-secondary p-0">
    <div class="container">
        <ul class="navbar-nav d-flex justify-content-evenly w-100">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Inicio</a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request()->is('categorias*') ? 'active' : '' }}" href="#" id="categoriasDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categorías</a>
                <ul class="dropdown-menu" aria-labelledby="categoriasDropdown">
                    @foreach($products_categories as $category)
                    <li>
                        <a class="dropdown-item" href="{{ route('categories.show', $category->id) }}">{{ $category->name }}</a>
                    </li>
                    @endforeach
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('marcas') ? 'active' : '' }}" href="{{ route('welcome') }}#marks">Marcas</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('mas-vendidos') ? 'active' : '' }}" href="{{ route('welcome') }}#lo-mas-vendido">Los Más Vendidos</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('promociones') ? 'active' : '' }}" href="{{ route('welcome') }}#promociones">Promociones</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="{{ route('welcome') }}#contact">Contáctanos</a>
            </li>

        </ul>
    </div>
</nav>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const detailTpl = @json(route('product_detail', ['id' => '__ID__']));

    $(function() {
        const $input = $('#search-input');
        const $button = $('#search-button');
        const $results = $('#search-results');

        function toggleButton() {
            $button.prop('disabled', $input.val().trim().length < 2);
        }

        toggleButton();

        $input.on('input', function() {
            toggleButton();
            let q = this.value.trim();
            if (q.length < 2) return $results.hide();

            $.getJSON("{{ route('searchProducts') }}", {
                q
            }, function(items) {
                if (!items.length) {
                    return $results.html('<p class="p-2">No hay resultados</p>').show();
                }
                const html = items.map(i => {
                    const url = detailTpl.replace('__ID__', i.id);
                    return `
            <a href="${url}"
               class="d-flex align-items-center p-2 border-bottom text-decoration-none"
               style="color:black;">
              <img src="${i.product_image}"
                   style="width:40px;height:40px;object-fit:contain;margin-right:8px">
              <div>
                <strong>${i.name}</strong><br>
                <small>$${parseFloat(i.price).toFixed(2)}</small>
              </div>
            </a>
          `;
                }).join('');
                $results.html(html).show();
            });
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#search-form, #search-results').length) {
                $results.hide();
            }
        });
    });

</script>
