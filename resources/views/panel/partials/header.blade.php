<header id="page-topbar">
    <div class="d-flex">
        <div class="navbar-brand-box text-center">
            <a href="{{ route('panel') }}" class="logo logo-light">
                <span class="logo-sm">
                    <img src="{{ asset('admin/assets/images/otras/logo.png') }}" alt="" height="32">
                </span>
                <span class="logo-lg">
                    <img src="{{ asset('admin/assets/images/otras/logo.png') }}" alt="" height="50">
                </span>
            </a>

            <a href="{{ route('panel') }}" class="logo logo-dark">
                <span class="logo-sm">
                    <img src="{{ asset('admin/assets/images/escudo.png') }}" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="{{ asset('admin/assets/images/escudo.png') }}" alt="" height="32">
                </span>
            </a>
        </div>

        <div class="navbar-header">
            <button type="button" class="button-menu-mobile waves-effect" id="vertical-menu-btn">
                <i class="mdi mdi-menu"></i>
            </button>

            <div class="d-flex ms-auto">
                <div class="search-wrap" id="search-wrap">
                    <div class="search-bar">
                        <input class="search-input form-control" placeholder="Search">
                        <a href="#" class="close-search toggle-search" data-target="#search-wrap">
                            <i class="mdi mdi-close-circle"></i>
                        </a>
                    </div>
                </div>

                <div class="dropdown d-inline-block">
                    <button type="button"
                            class="btn header-item waves-effect"
                            id="page-header-user-dropdown"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <img class="rounded-circle header-profile-user me-2"
                             src="{{ asset('admin/assets/images/users/avatar-1.jpg') }}"
                             alt="Header Avatar">
                        <span class="d-none d-md-inline-block ms-1">
                            {{ auth()->user()->name }}
                            <i class="mdi mdi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="dripicons-power-off font-size-16 align-middle me-1 text-danger"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                        <i class="mdi mdi-spin mdi-cog"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Control de Ventas</li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="dripicons-card"></i>
                        <span>Ventas</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                                <a href="{{ route('panel.ventas.index') }}">
                                    Lista de ventas
                                </a>
                        </li>
                         <li>
                                <a href="{{ route('panel.ventas.reportes.index') }}">
                                    Reporte de ventas
                                </a>
                        </li>
                    </ul>
                </li>

                <li class="menu-title">Administración de productos</li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="dripicons-shopping-bag"></i>
                        <span>Productos</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                    <li>
                        <a href="{{ route('panel.productos.create') }}">
                           Crear productos
                         </a>
                    </li>
                     <li>
                        <a href="{{ route('panel.productos.index') }}">
                            Lista de productos
                        </a>
                    </li>
                    </ul>
                </li>

                <li class="menu-title">Administración de los Blogs</li>

               <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="dripicons-blog"></i>
                        <span>Blogs</span>
                    </a>

                    <ul class="sub-menu" aria-expanded="false">

                        <li>
                            <a href="{{ route('panel.blogs.crear') }}">
                                Crear Blog
                            </a>
                        </li>
                        <li>
                             <a href="{{ route('panel.blogs.lista') }}">
                                Lista de Blogs</a>
                        </li>

                    </ul>
             </li>

            </ul>
        </div>
    </div>
</div>