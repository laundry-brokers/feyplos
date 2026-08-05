<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Feyplos">
    <meta name="author" content="feyplos">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Feyplos</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.min.css">
    <!-- Fonts -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <link href="{{ asset('img/logo_feyplos.png') }}" rel="icon" type="image/png">
    <style>
        .custom-bg-gradient {
            background-color: #758f9b !important;
        }
    </style>

    @stack('css')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav custom-bg-gradient sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}">
                <div class="sidebar-brand-icon">
                    <img src="/img/logo_feyplos.png" alt="logo" width="100" height="100" class="img-fluid">
                </div>

            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ Nav::isRoute('home') }}">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>{{ __('Panel de control') }}</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                {{ __('Menú') }}
            </div>

            @auth
                @role('administrador')
                    <li class="nav-item {{ Nav::isRoute('roles.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-roles">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>{{ __('Roles') }}</span>
                        </a>
                        <div id="submenu-roles" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('role.create') }}">
                                    <a class="nav-link" href="{{ route('admin.role.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Nuevo rol') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('role.index') }}">
                                    <a class="nav-link" href="{{ route('admin.role.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de roles') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('users.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-users">
                            <i class="fa-solid fa-users"></i>
                            <span>{{ __('Usuarios') }}</span>
                        </a>
                        <div id="submenu-users" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('user.create') }}">
                                    <a class="nav-link" href="{{ route('admin.user.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Nuevo usuario') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('user.index') }}">
                                    <a class="nav-link" href="{{ route('admin.user.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de usuarios') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('products_categories.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-categories">
                            <i class="fa-solid fa-tag"></i>
                            <span>{{ __('Categoría de productos') }}</span>
                        </a>
                        <div id="submenu-categories" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('product_category.create') }}">
                                    <a class="nav-link" href="{{ route('admin.product_category.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Nueva categoria') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('product_category.index') }}">
                                    <a class="nav-link" href="{{ route('admin.product_category.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de categorias') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('marks.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-marks">
                            <i class="fa-solid fa-bookmark"></i>
                            <span>{{ __('Marcas') }}</span>
                        </a>
                        <div id="submenu-marks" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('marks.create') }}">
                                    <a class="nav-link" href="{{ route('admin.mark.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Nueva marca') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('marks.index') }}">
                                    <a class="nav-link" href="{{ route('admin.mark.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de marcas') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('products.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-products">
                            <i class="fa-solid fa-box-open"></i>
                            <span>{{ __('Productos') }}</span>
                        </a>
                        <div id="submenu-products" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('produc.create') }}">
                                    <a class="nav-link" href="{{ route('admin.product.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Nuevo producto') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('product.index') }}">
                                    <a class="nav-link" href="{{ route('admin.product.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de productos') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('inventory.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-inventory">
                            <i class="fa-solid fa-warehouse"></i>
                            <span>{{ __('Inventario') }}</span>
                        </a>
                        <div id="submenu-inventory" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('inventory.create') }}">
                                    <a class="nav-link" href="{{ route('admin.inventory.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('Registrar movimiento') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item {{ Nav::isRoute('inventory.index') }}">
                                    <a class="nav-link" href="{{ route('admin.inventory.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de movimientos') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ Nav::isRoute('orders.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-orders">
                            <i class="fa-solid fa-money-check-dollar"></i>
                            <span>{{ __('Pedidos') }}</span>
                        </a>
                        <div id="submenu-orders" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('product.index') }}">
                                    <a class="nav-link" href="{{ route('admin.order.index') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de pedidos') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endrole
            @endauth

            @auth
                @role('cliente')
                    <li class="nav-item {{ Nav::isRoute('orders.*') }}">
                        <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false"
                            data-target="#submenu-orders">
                            <i class="fa-solid fa-wallet"></i>
                            <span>{{ __('Pedidos') }}</span>
                        </a>
                        <div id="submenu-orders" class="collapse">
                            <ul class="nav">
                                <li class="nav-item {{ Nav::isRoute('orders.index') }}">
                                    <a class="nav-link" href="{{ route('admin.order.customerIndex') }}">
                                        <i class="fa-solid fa-list"></i>
                                        <span>{{ __('Lista de pedidos') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endrole
            @endauth


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    @auth
                        @if (auth()->user()->role === 'cliente')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('tienda') ? 'active-link' : '' }}"
                                    href="{{ route('tienda') }}">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('partes') ? 'active-link' : '' }}"
                                    href="{{ route('partes') }}">Partes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('servicios') ? 'active-link' : '' }}"
                                    href="{{ route('servicios') }}">Servicios</a>
                            </li>
                        @endif

                        <li class="nav-item" style="list-style: none !important; font-size: 17px;">
                            <a style="color: #20262c;" class="nav-link {{ request()->is('/') ? 'active-link' : '' }}"
                                href="{{ route('welcome') }}">Inicio</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('login') ? 'active-link' : '' }}"
                                href="{{ url('/login') }}">Iniciar sesión</a>
                        </li>
                    @endauth


                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-warning" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>


                        <!-- Nav Item - Messages -->
                        <!--<li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-envelope fa-fw"></i>

                            <span class="badge badge-danger badge-counter">7</span>
                        </a>

                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header" style="background-color: #E2A814; border: #E2A814">
                                Message Center
                            </h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://i.ibb.co/DCgGvHv/profil-1.jpg" alt="">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div class="font-weight-bold">
                                    <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been having.</div>
                                    <div class="small text-gray-500">Emily Fowler · 58m</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://i.ibb.co/XFBsf2J/profil-2.jpg" alt="">
                                    <div class="status-indicator"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">I have the photos that you ordered last month, how would you like them sent to you?</div>
                                    <div class="small text-gray-500">Jae Chun · 1d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://i.ibb.co/j5fxbf5/profil-3.jpg" alt="">
                                    <div class="status-indicator bg-warning"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Last month's report looks great, I am very happy with the progress so far, keep up the good work!</div>
                                    <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://i.ibb.co/rsvktBX/profil-4.jpg" alt="">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Am I a good boy? The reason I ask is because someone told me that people say this to all dogs, even if they aren't good...</div>
                                    <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                </div>
                            </a>
                            <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                        </div>
                    </li>-->

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">{{ Auth::user()->full_name }}</span>
                                <figure class="img-profile rounded-circle avatar font-weight-bold"
                                    style="background-color: #E2A814"
                                    data-initial="{{ Auth::user()->first_name[0] }}"></figure>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    {{ __('Mi Perfil') }}
                                </a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    {{ __('Cerrar sesión') }}
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @stack('notif')
                    @yield('main-content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Feyplos 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">Está seguro de cerrar sesión.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Cerrar sesión') }}</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.min.js"></script>
    @stack('js')
</body>

</html>
